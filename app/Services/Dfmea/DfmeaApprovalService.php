<?php

declare(strict_types=1);

namespace App\Services\Dfmea;

use App\Constants\ApprovalStatus;
use App\Constants\DocumentStatus;
use App\DTO\Dfmea\RejectDocumentDto;
use App\Http\Controllers\Dfmea\DfmeaController;
use App\Mail\DfmeaApprovedNotification;
use App\Mail\DfmeaReadyForPfmeaNotification;
use App\Mail\DfmeaRejectedNotification;
use App\Models\DfmeaApproval;
use App\Models\DfmeaHeader;
use App\Models\User;
use App\Traits\ExceptionHandlerTrait;
use Illuminate\Support\Facades\Mail;

class DfmeaApprovalService
{
    use ExceptionHandlerTrait;

    /**
     * Memproses persetujuan dokumen DFMEA oleh approver berwenang.
     *
     * @param int $headerId
     * @param User $user
     * @return array{success: bool, message: string}
     */
    public function approveDocument(int $headerId, User $user): array
    {
        $dfmea = DfmeaHeader::findOrFail($headerId);

        return $this->executeInTransaction(function () use ($dfmea, $user): array {
            /** @var DfmeaApproval|null $approval */
            $approval = DfmeaApproval::where('dfmea_header_id', $dfmea->id)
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

            /** @var DfmeaApproval|null $nextApprover */
            $nextApprover = DfmeaApproval::where('dfmea_header_id', $dfmea->id)
                ->where('step', '>', $approval->step)
                ->where('status', ApprovalStatus::PENDING)
                ->orderBy('step', 'asc')
                ->first();

            if ($nextApprover) {
                $dfmea->update([
                    'status'          => DocumentStatus::STATUS_ON_PROGRESS,
                    'approval_status' => DocumentStatus::APPROVAL_IN_PROGRESS,
                    'current_step'    => $nextApprover->step,
                ]);

                if ($nextApprover->user) {
                    DfmeaController::notifyApprover($dfmea, $nextApprover->user);
                }
            } else {
                $dfmea->update([
                    'status'          => DocumentStatus::STATUS_APPROVED,
                    'approval_status' => DocumentStatus::APPROVAL_APPROVED,
                    'is_completed'    => true,
                ]);

                $dfmea->revisionHistories()->where('is_processed', false)->update(['is_processed' => true]);

                // Notifikasi email final approval ke pembuat dokumen DFMEA
                $creator = $dfmea->creator;
                if ($creator && $creator->email) {
                    $this->executeSafely(function () use ($dfmea, $creator, $user): void {
                        Mail::to($creator->email)->send(new DfmeaApprovedNotification(
                            $dfmea,
                            $creator,
                            $user
                        ));
                    }, 'DFMEA Final Approval Email');
                }

                // Notifikasi email ke pembuat dokumen di portal selanjutnya (PFMEA)
                // Di production/dev: dikirimkan khusus ke Mas Hadiid Putra Lokananta (hadiid.p)
                if (app()->environment('testing')) {
                    $pfmeaRecipient = User::role('request_pfmea')->latest('id')->first()
                        ?? User::where('username', 'hadiid.p')->first();
                } else {
                    $pfmeaRecipient = User::where('username', 'hadiid.p')
                        ->orWhere('email', 'hadiid.lokananta@astra-juoku.com')
                        ->first()
                        ?? User::role('request_pfmea')->where('email', 'not like', '%@example.%')->first();
                }

                if ($pfmeaRecipient && $pfmeaRecipient->email) {
                    $this->executeSafely(function () use ($dfmea, $pfmeaRecipient): void {
                        Mail::to($pfmeaRecipient->email)->send(new DfmeaReadyForPfmeaNotification(
                            $dfmea,
                            $pfmeaRecipient
                        ));
                    }, 'DFMEA Ready for PFMEA Email');
                }
            }

            return [
                'success' => true,
                'message' => 'Dokumen DFMEA berhasil di-approve!',
            ];
        }, 'DFMEA Approval');
    }

    /**
     * Memproses penolakan (rejection) dokumen DFMEA beserta catatan revisi.
     *
     * @param int $headerId
     * @param RejectDocumentDto $dto
     * @param User $user
     * @return array{success: bool, message: string}
     */
    public function rejectDocument(int $headerId, RejectDocumentDto $dto, User $user): array
    {
        $dfmea = DfmeaHeader::findOrFail($headerId);

        return $this->executeInTransaction(function () use ($dfmea, $dto, $user): array {
            /** @var DfmeaApproval|null $approval */
            $approval = DfmeaApproval::where('dfmea_header_id', $dfmea->id)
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

            $dfmea->update([
                'status'          => DocumentStatus::STATUS_REJECTED,
                'approval_status' => DocumentStatus::APPROVAL_REJECTED,
            ]);

            // Notifikasi email penolakan (rejection) ke pembuat dokumen DFMEA
            $creator = $dfmea->creator;
            if ($creator && $creator->email) {
                $this->executeSafely(function () use ($dfmea, $creator, $user, $dto): void {
                    Mail::to($creator->email)->send(new DfmeaRejectedNotification(
                        $dfmea,
                        $creator,
                        $user,
                        $dto->notes
                    ));
                }, 'DFMEA Rejection Email');
            }

            return [
                'success' => true,
                'message' => 'Dokumen DFMEA telah di-reject.',
            ];
        }, 'DFMEA Rejection');
    }
}
