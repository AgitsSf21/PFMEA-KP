<?php

declare(strict_types=1);

namespace App\Services\Pica;

use App\DTO\Pica\PicaApprovalActionDto;
use App\Mail\PicaApprovalNotificationAuth;
use App\Mail\PicaApprovedNotification;
use App\Mail\SupportTeamUpdatedMail;
use App\Models\Pica;
use App\Models\PicaApproval;
use App\Models\PicaApprovalMaster;
use App\Models\PicaDetail;
use App\Models\User;
use App\Traits\ExceptionHandlerTrait;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;

class PicaApprovalService
{
    use ExceptionHandlerTrait;

    /**
     * Memproses aksi approval berjenjang PICA (Approve, Reject, Revise).
     *
     * @param int $picaId
     * @param PicaApprovalActionDto $dto
     * @param User $user
     * @return array{success: bool, message: string}
     */
    public function processApprovalAction(int $picaId, PicaApprovalActionDto $dto, User $user): array
    {
        $pica = Pica::with('claimApprovals.master')->findOrFail($picaId);

        if (!$pica->canUserApproveNow($user)) {
            return [
                'success' => false,
                'message' => 'Tidak punya akses approval.',
            ];
        }

        // Cek prasyarat approval HANYA untuk action 'approve'
        if ($dto->action === 'approve' && !$pica->hasMetApprovalPrerequisites()) {
            return [
                'success' => false,
                'message' => 'Approval claim tidak dapat dilakukan. Prasyarat belum terpenuhi:<br><br>' . $pica->getApprovalPrerequisitesError(),
            ];
        }

        $step = $pica->currentApprovalStep();

        if (!$step) {
            return [
                'success' => false,
                'message' => 'Langkah approval aktif tidak ditemukan.',
            ];
        }

        $this->executeInTransaction(function () use ($pica, $step, $dto): void {
            if ($dto->action === 'approve') {
                $step->update([
                    'status'   => 'approved',
                    'notes'    => $dto->notes,
                    'acted_at' => now(),
                ]);

                $pica->load('claimApprovals');
                $nextStep = $pica->currentApprovalStep();

                if (!$nextStep) {
                    $pica->update(['approval_status' => 'approved']);

                    // Notifikasi email final jika melibatkan update dokumen terkait (PFMEA, DFMEA, QCPC)
                    $docs = json_decode((string) $pica->document_type, true);
                    if (is_array($docs) && !empty($docs)) {
                        $this->executeSafely(function () use ($pica, $docs): void {
                            $pdf = null;

                            // 1. Jika melibatkan PFMEA
                            if (in_array('PFMEA', $docs)) {
                                $pfmeaPic = $pica->pfmeaPic ?? User::role('request_pfmea')->first();
                                if ($pfmeaPic && $pfmeaPic->email) {
                                    $pdf ??= Pdf::loadView('claim.pica.pdf', compact('pica'))->output();
                                    Mail::to($pfmeaPic->email)->send(new PicaApprovedNotification($pica, 'PFMEA', $pdf));
                                }
                            }

                            // 2. Jika melibatkan DFMEA
                            if (in_array('DFMEA', $docs)) {
                                $dfmeaPic = $pica->dfmeaPic ?? User::role('request_dfmea')->first();
                                if ($dfmeaPic && $dfmeaPic->email) {
                                    $pdf ??= Pdf::loadView('claim.pica.pdf', compact('pica'))->output();
                                    Mail::to($dfmeaPic->email)->send(new PicaApprovedNotification($pica, 'DFMEA', $pdf));
                                }
                            }

                            // 3. Jika melibatkan QCPC
                            if (in_array('QCPC', $docs)) {
                                $qcpcPic = $pica->qcpcPic ?? User::role('request_qcpc')->first() ?? User::where('username', 'ghradika.a')->first();
                                if ($qcpcPic && $qcpcPic->email) {
                                    $pdf ??= Pdf::loadView('claim.pica.pdf', compact('pica'))->output();
                                    Mail::to($qcpcPic->email)->send(new PicaApprovedNotification($pica, 'QCPC', $pdf));
                                }
                            }
                        }, 'PICA Final Approved Notification');
                    }
                } else {
                    $pica->update(['approval_status' => 'in_progress']);
                    $this->notifyNextApprover($pica);
                }
            } elseif ($dto->action === 'reject') {
                $step->update([
                    'status'   => 'rejected',
                    'notes'    => $dto->notes,
                    'acted_at' => now(),
                ]);

                $pica->update(['approval_status' => 'rejected']);
            } elseif ($dto->action === 'revise') {
                $step->update([
                    'status'   => 'revised',
                    'notes'    => $dto->notes,
                    'acted_at' => now(),
                ]);

                $pica->claimApprovals()->update([
                    'status'   => 'pending',
                    'notes'    => null,
                    'acted_at' => null,
                ]);

                $pica->update(['approval_status' => 'need_revision']);
            }
        }, 'PICA Approval Action');

        return [
            'success' => true,
            'message' => 'Approval berhasil diproses',
        ];
    }

    /**
     * Kirim email notifikasi ke approver langkah berikutnya.
     *
     * @param Pica $pica
     * @return void
     */
    public function notifyNextApprover(Pica $pica): void
    {
        $step = $pica->currentApprovalStep();

        if ($step && $step->user && $step->user->email) {
            $this->executeSafely(function () use ($pica, $step): void {
                Mail::to($step->user->email)->send(new PicaApprovalNotificationAuth($pica, $step));
            }, 'PICA Next Approver Email');
        }
    }

    /**
     * Inisiasi approval berjenjang saat PICA dibuat.
     *
     * @param Pica $pica
     * @return void
     */
    public function initApprovals(Pica $pica): void
    {
        $this->executeInTransaction(function () use ($pica): void {
            $masters = PicaApprovalMaster::active()->orderBy('order', 'asc')->get();

            if ($masters->isEmpty()) {
                $maulana = User::where('username', 'maulana.a')->orWhere('name', 'like', '%Maulana Ahve%')->first();
                $teguh   = User::where('username', 'teguh.n')->orWhere('name', 'like', '%Teguh Nur Tolib%')->first();
                $agung   = User::where('username', 'agung.b')->orWhere('name', 'like', '%Agung Budiyanto%')->first();

                $defaults = [
                    ['order' => 1, 'user' => $maulana ?? User::first()],
                    ['order' => 2, 'user' => $teguh ?? User::skip(1)->first() ?? User::first()],
                    ['order' => 3, 'user' => $agung ?? User::skip(2)->first() ?? User::first()],
                ];

                foreach ($defaults as $d) {
                    if ($d['user']) {
                        PicaApproval::create([
                            'pica_id'                 => $pica->id,
                            'pica_approval_master_id' => null,
                            'order'                   => $d['order'],
                            'user_id'                 => $d['user']->id,
                            'status'                  => 'pending',
                        ]);
                    }
                }
            } else {
                foreach ($masters as $master) {
                    PicaApproval::create([
                        'pica_id'                 => $pica->id,
                        'pica_approval_master_id' => $master->id,
                        'order'                   => $master->order,
                        'user_id'                 => $master->user_id,
                        'status'                  => 'pending',
                    ]);
                }
            }

            $pica->update(['approval_status' => 'pending']);
        }, 'PICA Init Approvals');

        $this->notifyNextApprover($pica);
    }

    /**
     * Memproses approval support team (Dept Head atau SPV).
     *
     * @param int $picaId
     * @param array $payload
     * @param UploadedFile|null $evidenceFile
     * @param User $user
     * @return array{success: bool, message: string}
     */
    public function approveSupportTeam(int $picaId, array $payload, ?UploadedFile $evidenceFile, User $user): array
    {
        $pica = Pica::findOrFail($picaId);
        $currentUser = $user->name ?? '';
        $currentUserId = $user->id;

        $teams = json_decode((string) $pica->need_support_team, true) ?? [];
        $index = (int) $payload['dept_index'];

        if (!isset($teams[$index])) {
            return [
                'success' => false,
                'message' => 'Department tidak ditemukan.',
            ];
        }

        $item = is_string($teams[$index]) ? json_decode($teams[$index], true) : $teams[$index];
        $role = (string) $payload['role'];

        $roleIdKey   = $role === 'dept_head' ? 'dept_head_id' : 'spv_id';
        $roleNameKey = $role;
        $storedId    = $item[$roleIdKey] ?? null;
        $storedName  = $item[$roleNameKey] ?? '';

        $authorized = $storedId
            ? ((int) $storedId === $currentUserId)
            : ($storedName === $currentUser);

        if (!$authorized) {
            return [
                'success' => false,
                'message' => 'Anda tidak memiliki akses untuk approval ini.',
            ];
        }

        // Handle Upload Evidence
        $evidencePath = null;
        if ($evidenceFile) {
            $fileName = time() . '_' . uniqid() . '_support.' . $evidenceFile->getClientOriginalExtension();
            $evidenceFile->move(public_path('support_evidence'), $fileName);
            $evidencePath = 'support_evidence/' . $fileName;
            $item[$role . '_evidence'] = $evidencePath;
        }

        $action = (string) $payload['action'];
        $item[$role . '_approval']        = $action;
        $item[$role . '_approval_by']     = $currentUser;
        $item[$role . '_approval_at']     = now()->toDateTimeString();
        $item[$role . '_approval_reason'] = $payload['reason'] ?? null;

        $teams[$index] = $item;

        $this->executeInTransaction(function () use ($pica, $teams, $action, $evidencePath, $item, $role, $storedId): void {
            $pica->update(['need_support_team' => json_encode($teams)]);

            if (($action === 'complete' || $action === 'approved') && $evidencePath) {
                $matchUserIds = [];

                if (!empty($item['detail_items']) && is_array($item['detail_items'])) {
                    foreach ($item['detail_items'] as $di) {
                        $checkKey = $role === 'dept_head' ? 'dept_head_id' : 'spv_id';
                        if (!empty($di[$checkKey])) {
                            $matchUserIds[] = (int) $di[$checkKey];
                        }
                    }
                }

                if ($storedId) {
                    $matchUserIds[] = (int) $storedId;
                }

                $matchUserIds = array_unique(array_filter($matchUserIds));

                if (!empty($matchUserIds)) {
                    PicaDetail::where('pica_id', $pica->id)
                        ->whereIn('type', ['countermeasure_occurs', 'countermeasure_flow_out'])
                        ->whereIn('pic_user_id', $matchUserIds)
                        ->where('status', '!=', 'Complete')
                        ->update(['status' => 'Complete']);
                }
            }
        }, 'PICA Support Team Approval');

        // Email Notifikasi ke creator dan admin
        if ($action === 'complete' || $action === 'approved') {
            $departmentName = $item['dept'] ?? '-';
            if (!empty($item['detail_dept'])) {
                $departmentName .= ' | ' . $item['detail_dept'];
            }

            $creator = User::find($pica->created_by);
            if ($creator && $creator->email) {
                $this->executeSafely(function () use ($pica, $departmentName, $role, $evidencePath, $creator): void {
                    Mail::to($creator->email)->send(new SupportTeamUpdatedMail($pica, $departmentName, $role, $evidencePath));
                }, 'Support Team Update Email Creator');
            }

            $admins = User::role('admin')->get();
            foreach ($admins as $admin) {
                if ($admin->email) {
                    $this->executeSafely(function () use ($pica, $departmentName, $role, $evidencePath, $admin): void {
                        Mail::to($admin->email)->send(new SupportTeamUpdatedMail($pica, $departmentName, $role, $evidencePath));
                    }, 'Support Team Update Email Admin');
                }
            }
        }

        $msg = ($action === 'complete' || $action === 'approved') ? 'Evidence Uploaded & Completed' : 'Rejected';

        return [
            'success' => true,
            'message' => "Support Team ({$role}): {$msg}",
        ];
    }

    /**
     * Memproses approval countermeasure PIC detail (Why Occurs / Why Flow Out).
     *
     * @param int $detailId
     * @param string $action
     * @param string|null $reason
     * @param User $user
     * @return array{success: bool, message: string}
     */
    public function approvePicDetail(int $detailId, string $action, ?string $reason, User $user): array
    {
        $detail = PicaDetail::findOrFail($detailId);

        if ((int) $detail->pic_user_id !== (int) $user->id) {
            return [
                'success' => false,
                'message' => 'Anda tidak memiliki akses untuk approval ini.',
            ];
        }

        $detail->update([
            'admin_action'  => $action,
            'reject_reason' => $reason,
        ]);

        return [
            'success' => true,
            'message' => "Countermeasure PIC: {$action}",
        ];
    }
}
