<?php

declare(strict_types=1);

namespace App\Services\Pfmea;

use App\Constants\ApprovalStatus;
use App\Constants\DocumentStatus;
use App\DTO\Pfmea\MasterApprovePfmeaDto;
use App\DTO\Pfmea\MasterRejectPfmeaDto;
use App\Mail\PfmeaApprovalNotification;
use App\Mail\PfmeaApprovedNotification;
use App\Mail\PfmeaRejectedNotification;
use App\Models\PfmeaApproval;
use App\Models\PfmeaApprovalMaster;
use App\Models\PfmeaHeader;
use App\Models\User;
use App\Traits\ExceptionHandlerTrait;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class PfmeaApprovalService
{
    use ExceptionHandlerTrait;

    /**
     * Inisiasi record approval saat dokumen PFMEA dibuat / diulang.
     *
     * @param PfmeaHeader $pfmea
     * @return void
     */
    public function initApprovals(PfmeaHeader $pfmea): void
    {
        $this->executeInTransaction(function () use ($pfmea): void {
            DB::table('pfmea_approvals')->where('pfmea_header_id', $pfmea->id)->delete();

            $masters = DB::table('pfmea_approval_masters')
                ->where('is_active', true)
                ->orderBy('step')
                ->orderBy('id')
                ->select(['id', 'step', 'is_parallel', 'user_id'])
                ->get();
            $batch = [];
            $now = now();
            foreach ($masters as $master) {
                $batch[] = [
                    'pfmea_header_id'          => $pfmea->id,
                    'pfmea_approval_master_id' => $master->id,
                    'step'                     => $master->step,
                    'is_parallel'              => $master->is_parallel,
                    'user_id'                  => $master->user_id,
                    'status'                   => ApprovalStatus::PENDING,
                    'notes'                    => null,
                    'acted_at'                 => null,
                    'created_at'               => $now,
                    'updated_at'               => $now,
                ];
            }
            if (!empty($batch)) {
                DB::table('pfmea_approvals')->insert($batch);
            }

            $pfmea->update(['approval_status' => ApprovalStatus::PENDING]);
        }, 'PFMEA Init Approvals');

        // Notifikasi Step 1
        $this->notifyApprovers($pfmea, 1);
    }

    /**
     * Mengirimkan email notifikasi approval ke approver step tertentu.
     *
     * @param PfmeaHeader $pfmea
     * @param int $step
     * @return void
     */
    public function notifyApprovers(PfmeaHeader $pfmea, int $step): void
    {
        $sendMails = function () use ($pfmea, $step): void {
            $approvals = $pfmea->pfmeaApprovals()->with('user')->where('step', $step)->get();

            foreach ($approvals as $approval) {
                if ($approval->user && $approval->user->email) {
                    $this->executeSafely(function () use ($pfmea, $approval): void {
                        Mail::to($approval->user->email)->send(new PfmeaApprovalNotification($pfmea, $approval));
                    }, "PFMEA Email Approval Step {$step}");
                }
            }
        };

        if (app()->environment('testing') || app()->runningInConsole()) {
            $sendMails();
        } else {
            dispatch($sendMails)->afterResponse();
        }
    }

    /**
     * Mengambil record approval yang aktif dan siap di-action oleh user.
     *
     * @param PfmeaHeader $pfmea
     * @param int $userId
     * @return PfmeaApproval|null
     */
    public function getActiveApprovalForUser(PfmeaHeader $pfmea, int $userId): ?PfmeaApproval
    {
        $approvals = $pfmea->pfmeaApprovals()->with('master')->orderBy('step')->get();

        if ($approvals->contains('status', ApprovalStatus::REJECTED)) {
            return null;
        }

        $pendingSteps = $approvals->where('status', ApprovalStatus::PENDING);
        if ($pendingSteps->isEmpty()) {
            return null;
        }

        $minPendingStep = $pendingSteps->min('step');
        $activeStepApprovals = $pendingSteps->where('step', $minPendingStep);

        /** @var PfmeaApproval|null */
        return $activeStepApprovals->firstWhere('user_id', $userId);
    }

    /**
     * Memproses persetujuan bertingkat (Master Approve) oleh approver PFMEA.
     *
     * @param int $pfmeaId
     * @param MasterApprovePfmeaDto $dto
     * @param User $user
     * @return array{success: bool, message: string}
     */
    public function masterApprove(int $pfmeaId, MasterApprovePfmeaDto $dto, User $user): array
    {
        $pfmea = PfmeaHeader::findOrFail($pfmeaId);
        $approval = $this->getActiveApprovalForUser($pfmea, $user->id);

        if (!$approval) {
            return [
                'success' => false,
                'message' => 'Anda tidak memiliki akses untuk approval ini saat ini.',
            ];
        }

        $label = $approval->master->label ?? "Step {$approval->step}";

        $this->executeInTransaction(function () use ($approval, $pfmea, $dto, $user): void {
            $approval->update([
                'status'   => ApprovalStatus::APPROVED,
                'notes'    => $dto->notes,
                'acted_at' => now(),
            ]);

            $pfmea->load('pfmeaApprovals');
            $allApprovals = $pfmea->pfmeaApprovals()->orderBy('step')->get();
            $allDone = $allApprovals->every(fn($a) => $a->status === ApprovalStatus::APPROVED);

            if ($allDone) {
                $pfmea->update([
                    'approval_status' => DocumentStatus::APPROVAL_APPROVED,
                    'status'          => DocumentStatus::STATUS_APPROVED,
                ]);

                $pfmea->revisionHistories()->where('is_processed', false)->update(['is_processed' => true]);

                // Notifikasi email final approval ke pembuat dokumen
                $creator = $pfmea->creator;
                if ($creator && $creator->email) {
                    $this->executeSafely(function () use ($pfmea, $creator, $user, $approval): void {
                        Mail::to($creator->email)->send(new PfmeaApprovedNotification(
                            $pfmea,
                            $creator,
                            $user ?? $approval->user
                        ));
                    }, 'PFMEA Final Approval Email');
                }

                // Notifikasi email ke pembuat dokumen di modul selanjutnya (QCPC - Mas Ghradika Asmara)
                app(PfmeaService::class)->notifyQcpcPicReady($pfmea);
            } else {
                $pfmea->update([
                    'approval_status' => DocumentStatus::APPROVAL_IN_PROGRESS,
                    'status'          => DocumentStatus::STATUS_ON_PROGRESS,
                ]);
            }
        }, 'PFMEA Master Approve');

        // Notifikasi ke approver di step pending berikutnya jika belum selesai
        $pfmea->load('pfmeaApprovals');
        $allApprovals = $pfmea->pfmeaApprovals()->orderBy('step')->get();
        $nextPending = $allApprovals->where('status', ApprovalStatus::PENDING)->sortBy('step')->first();
        if ($nextPending) {
            $this->notifyApprovers($pfmea, (int) $nextPending->step);
        }

        return [
            'success' => true,
            'message' => "{$label}: Berhasil disetujui.",
        ];
    }

    /**
     * Memproses penolakan (Master Reject) oleh approver PFMEA.
     *
     * @param int $pfmeaId
     * @param MasterRejectPfmeaDto $dto
     * @param User $user
     * @return array{success: bool, message: string}
     */
    public function masterReject(int $pfmeaId, MasterRejectPfmeaDto $dto, User $user): array
    {
        $pfmea = PfmeaHeader::findOrFail($pfmeaId);
        $approval = $this->getActiveApprovalForUser($pfmea, $user->id);

        if (!$approval) {
            return [
                'success' => false,
                'message' => 'Anda tidak memiliki akses untuk rejection ini saat ini.',
            ];
        }

        $label = $approval->master->label ?? "Step {$approval->step}";

        $this->executeInTransaction(function () use ($approval, $pfmea, $dto): void {
            $approval->update([
                'status'   => ApprovalStatus::REJECTED,
                'notes'    => $dto->notes,
                'acted_at' => now(),
            ]);

            $pfmea->update(['approval_status' => DocumentStatus::APPROVAL_REJECTED]);
        }, 'PFMEA Master Reject');

        // Notifikasi email penolakan (rejection) ke pembuat dokumen
        $creator = $pfmea->creator;
        if ($creator && $creator->email) {
            $this->executeSafely(function () use ($pfmea, $creator, $user, $approval, $dto, $label): void {
                Mail::to($creator->email)->send(new PfmeaRejectedNotification(
                    $pfmea,
                    $creator,
                    $user ?? $approval->user,
                    $dto->notes,
                    $label
                ));
            }, 'PFMEA Rejection Email');
        }

        return [
            'success' => true,
            'message' => "{$label}: Ditolak. Alasan: {$dto->notes}",
        ];
    }

    /**
     * Legacy simple approve/reject.
     *
     * @param int $id
     * @param string $action
     * @return string
     */
    public function legacyApprove(int $id, string $action): string
    {
        $doc = PfmeaHeader::findOrFail($id);

        $status = $action === 'approve' ? DocumentStatus::STATUS_APPROVED : DocumentStatus::STATUS_REJECTED;
        $doc->update(['status' => $status]);

        return $action === 'approve' ? 'PFMEA berhasil di-Approve.' : 'PFMEA berhasil di-Reject.';
    }
}
