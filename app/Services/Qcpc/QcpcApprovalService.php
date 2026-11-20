<?php

declare(strict_types=1);

namespace App\Services\Qcpc;

use App\Constants\ApprovalStatus;
use App\Constants\DocumentStatus;
use App\DTO\Qcpc\RejectQcpcDto;
use App\Http\Controllers\Qcpc\QcpcController;
use App\Mail\QcpcApprovedNotification;
use App\Mail\QcpcRejectedNotification;
use App\Models\QcpcApproval;
use App\Models\QcpcHeader;
use App\Models\User;
use App\Traits\ExceptionHandlerTrait;
use Illuminate\Support\Facades\Mail;

class QcpcApprovalService
{
    use ExceptionHandlerTrait;

    /**
     * Memproses persetujuan dokumen QCPC oleh approver (Step 1 Checker / Step 2 Approver).
     *
     * @param int $qcpcId
     * @param User $user
     * @return array{success: bool, message: string}
     */
    public function approveDocument(int $qcpcId, User $user): array
    {
        $qcpc = QcpcHeader::findOrFail($qcpcId);

        return $this->executeInTransaction(function () use ($qcpc, $user): array {
            /** @var QcpcApproval|null $approval */
            $approval = QcpcApproval::where('qcpc_header_id', $qcpc->id)
                ->where('user_id', $user->id)
                ->where('status', ApprovalStatus::PENDING)
                ->first();

            if (!$approval) {
                return [
                    'success' => false,
                    'message' => 'Anda tidak memiliki hak akses atau sudah melakukan approval.',
                ];
            }

            $approval->update([
                'status'   => ApprovalStatus::APPROVED,
                'acted_at' => now(),
            ]);

            if ((int) $approval->step === 1) {
                $qcpc->update([
                    'status'          => DocumentStatus::STATUS_ON_PROGRESS,
                    'approval_status' => DocumentStatus::APPROVAL_IN_PROGRESS,
                    'current_step'    => 2,
                ]);

                $nextApprover = QcpcApproval::where('qcpc_header_id', $qcpc->id)->where('step', 2)->first();
                if ($nextApprover && $nextApprover->user) {
                    QcpcController::notifyApprover($qcpc, $nextApprover->user);
                }
            } elseif ((int) $approval->step === 2) {
                $qcpc->update([
                    'status'          => DocumentStatus::STATUS_APPROVED,
                    'approval_status' => DocumentStatus::APPROVAL_APPROVED,
                    'is_completed'    => true,
                ]);

                $qcpc->revisionHistories()->where('is_processed', false)->update(['is_processed' => true]);

                // Notifikasi email final approval ke pembuat dokumen
                $creator = $qcpc->creator;
                if ($creator && $creator->email) {
                    $this->executeSafely(function () use ($qcpc, $creator, $user): void {
                        Mail::to($creator->email)->send(new QcpcApprovedNotification($qcpc, $creator, $user));
                    }, 'QCPC Final Approved Email');
                }
            }

            return [
                'success' => true,
                'message' => 'Dokumen QCPC berhasil di-approve!',
            ];
        }, 'QCPC Approval');
    }

    /**
     * Memproses penolakan dokumen QCPC beserta catatan revisi.
     *
     * @param int $qcpcId
     * @param RejectQcpcDto $dto
     * @param User $user
     * @return array{success: bool, message: string}
     */
    public function rejectDocument(int $qcpcId, RejectQcpcDto $dto, User $user): array
    {
        $qcpc = QcpcHeader::findOrFail($qcpcId);

        return $this->executeInTransaction(function () use ($qcpc, $dto, $user): array {
            /** @var QcpcApproval|null $approval */
            $approval = QcpcApproval::where('qcpc_header_id', $qcpc->id)
                ->where('user_id', $user->id)
                ->where('status', ApprovalStatus::PENDING)
                ->first();

            if (!$approval) {
                return [
                    'success' => false,
                    'message' => 'Akses ditolak.',
                ];
            }

            $approval->update([
                'status'   => ApprovalStatus::REJECTED,
                'notes'    => $dto->notes,
                'acted_at' => now(),
            ]);

            $qcpc->update([
                'status'          => DocumentStatus::STATUS_REJECTED,
                'approval_status' => DocumentStatus::APPROVAL_REJECTED,
            ]);

            // Notifikasi email penolakan (rejection) ke pembuat dokumen
            $creator = $qcpc->creator;
            if ($creator && $creator->email) {
                $this->executeSafely(function () use ($qcpc, $creator, $user, $dto): void {
                    Mail::to($creator->email)->send(new QcpcRejectedNotification(
                        $qcpc,
                        $creator,
                        $user,
                        $dto->notes
                    ));
                }, 'QCPC Rejection Email');
            }

            return [
                'success' => true,
                'message' => 'Dokumen QCPC telah di-reject.',
            ];
        }, 'QCPC Rejection');
    }
}
