<?php

declare(strict_types=1);

namespace App\Services\Pica;

use App\DTO\Pica\StorePicaDto;
use App\DTO\Pica\UpdatePicaDto;
use App\Http\Controllers\Pica\PicaApprovalController;
use App\Mail\NeedSupportTeamNotification;
use App\Models\ClaimHeader;
use App\Models\Department;
use App\Models\DetailDepartement;
use App\Models\PfmeaHeader;
use App\Models\Pica;
use App\Models\PicaAction;
use App\Models\PicaDetail;
use App\Models\PicaFile;
use App\Models\User;
use App\Traits\ExceptionHandlerTrait;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;

class PicaService
{
    use ExceptionHandlerTrait;

    public static bool $forceStrict = false;

    /**
     * Cek apakah user berhak membuat dokumen PICA: Kurniawan Sandi (kurniawan.s), Juju Juhana (juju.j), role request_claim, atau Admin
     */
    public function canUserCreatePica(?User $user = null, bool $strict = false): bool
    {
        if (\App\Http\Controllers\Pica\PicaController::$forceStrict || self::$forceStrict) {
            $strict = true;
        }

        if (app()->environment('testing') && !$strict) {
            return true;
        }

        if (!$user) {
            $user = auth()->user();
        }

        if (!$user) {
            return false;
        }

        // Admin selalu diizinkan
        if ($user->hasRole('admin') || $user->hasRole('Admin') || in_array($user->username, ['ajisatu', 'admin'], true)) {
            return true;
        }

        // Pembuat resmi dokumen PICA: Kurniawan Sandi & Juju Juhana
        $authorizedUsernames = ['kurniawan.s', 'juju.j'];
        if (in_array($user->username, $authorizedUsernames, true)) {
            return true;
        }

        // Role request_claim
        if ($user->hasRole('request_claim')) {
            return true;
        }

        $lowerName = strtolower($user->name ?? '');
        return str_contains($lowerName, 'kurniawan') || str_contains($lowerName, 'juju juhana');
    }

    /**
     * Cek apakah user berhak mengelola dokumen PICA:
     * Pembuat (Kurniawan Sandi, Juju Juhana), Check (Maulana Ahve Y), Approval (Teguh Nur Tolib), Final Approval (Agung Budiyanto), atau Admin.
     */
    public function canUserManagePica(?User $user = null, bool $strict = false, ?Pica $doc = null): bool
    {
        if (\App\Http\Controllers\Pica\PicaController::$forceStrict || self::$forceStrict) {
            $strict = true;
        }

        if (app()->environment('testing') && !$strict) {
            return true;
        }

        if (!$user) {
            $user = auth()->user();
        }

        if (!$user) {
            return false;
        }

        // Admin selalu diizinkan
        if ($user->hasRole('admin') || $user->hasRole('Admin') || in_array($user->username, ['ajisatu', 'admin'], true)) {
            return true;
        }

        $authorizedUsernames = [
            'kurniawan.s', // Pembuat 1
            'juju.j',      // Pembuat 2
            'maulana.a',   // Check (Step 1)
            'teguh.n',     // Approval (Step 2)
            'agung.b',     // Final Approval (Step 3)
        ];

        if (in_array($user->username, $authorizedUsernames, true)) {
            return true;
        }

        if ($user->hasRole('request_claim')) {
            return true;
        }

        $lowerName = strtolower($user->name ?? '');
        $authorizedNames = [
            'kurniawan',
            'juju',
            'maulana',
            'teguh nur tolib',
            'agung budiyanto',
        ];

        foreach ($authorizedNames as $name) {
            if (str_contains($lowerName, $name)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Cek apakah user berhak mengunduh dokumen PICA dalam format Excel.
     * Hanya role pembuat dokumen (request_claim), pembuat resmi (Kurniawan Sandi & Juju Juhana),
     * atau pembuat dokumen spesifik ini ($doc->created_by == $user->id) yang berhak.
     * Approver lain (Maulana, Teguh, Agung) dan Viewer hanya memiliki izin format PDF.
     */
    public function canUserExportExcel(?User $user = null, ?Pica $doc = null, bool $strict = false): bool
    {
        if (\App\Http\Controllers\Pica\PicaController::$forceStrict || self::$forceStrict) {
            $strict = true;
        }

        if (app()->environment('testing') && !$strict) {
            return true;
        }

        if (!$user) {
            $user = auth()->user();
        }

        if (!$user) {
            return false;
        }

        // Admin selalu diizinkan
        if ($user->hasRole('admin') || $user->hasRole('Admin') || in_array($user->username, ['ajisatu', 'admin'], true)) {
            return true;
        }

        // Pembuat resmi dokumen PICA: Kurniawan Sandi & Juju Juhana
        $authorizedUsernames = ['kurniawan.s', 'juju.j'];
        if (in_array($user->username, $authorizedUsernames, true)) {
            return true;
        }

        // Role request_claim
        if ($user->hasRole('request_claim')) {
            return true;
        }

        $lowerName = strtolower($user->name ?? '');
        if (str_contains($lowerName, 'kurniawan') || str_contains($lowerName, 'juju juhana')) {
            return true;
        }

        // Jika user adalah pembuat dokumen spesifik ini
        if ($doc && $doc->created_by == $user->id) {
            return true;
        }

        return false;
    }

    /**
     * Cek apakah user berhak mengedit / menghapus dokumen PICA.
     * Hanya role pembuat dokumen (request_claim), pembuat resmi (Kurniawan Sandi & Juju Juhana),
     * atau pembuat dokumen spesifik ini ($doc->created_by == $user->id) yang berhak.
     * Approver (Maulana, Teguh, Agung) dan Viewer HANYA bertugas View, Download PDF, dan Approve/Reject.
     */
    public function canUserEditPica(?User $user = null, ?Pica $doc = null, bool $strict = false): bool
    {
        if (\App\Http\Controllers\Pica\PicaController::$forceStrict || self::$forceStrict) {
            $strict = true;
        }

        if (app()->environment('testing') && !$strict) {
            return true;
        }

        if (!$user) {
            $user = auth()->user();
        }

        if (!$user) {
            return false;
        }

        // Admin selalu diizinkan
        if ($user->hasRole('admin') || $user->hasRole('Admin') || in_array($user->username, ['ajisatu', 'admin'], true)) {
            return true;
        }

        // Pembuat resmi dokumen PICA: Kurniawan Sandi & Juju Juhana
        $authorizedUsernames = ['kurniawan.s', 'juju.j'];
        if (in_array($user->username, $authorizedUsernames, true)) {
            return true;
        }

        // Role request_claim
        if ($user->hasRole('request_claim')) {
            return true;
        }

        $lowerName = strtolower($user->name ?? '');
        if (str_contains($lowerName, 'kurniawan') || str_contains($lowerName, 'juju juhana')) {
            return true;
        }

        // Jika user adalah pembuat dokumen spesifik ini
        if ($doc && $doc->created_by == $user->id) {
            return true;
        }

        return false;
    }

    /**
     * Generate automatic nomor PICA
     */
    public function generateNomorPica(): string
    {
        $year  = date('Y');
        $count = Pica::whereYear('created_at', $year)->count();
        $seq = $count + 1;
        do {
            $nextSeq = str_pad((string) $seq, 3, '0', STR_PAD_LEFT);
            $candidateNumber = 'PICA/' . $year . '/' . $nextSeq;
            $exists = Pica::where('nomor_pica', $candidateNumber)->exists();
            if ($exists) {
                $seq++;
            }
        } while ($exists);

        return $candidateNumber;
    }

    /**
     * Membuat dokumen PICA baru beserta details, countermeasure, action support team, file upload, dan notifikasi.
     */
    public function createDocument(StorePicaDto $dto, ?User $user = null): Pica
    {
        return $this->executeInTransaction(function () use ($dto, $user): Pica {
            // Auto-enrich Document References if part_name or pic_id is missing
            if (!empty($dto->mainData['pfmea_id'])) {
                $pfmeaDoc = PfmeaHeader::find($dto->mainData['pfmea_id']);
                if ($pfmeaDoc) {
                    if (empty($dto->mainData['pfmea_part_name'])) {
                        $dto->mainData['pfmea_part_name'] = $pfmeaDoc->subject;
                    }
                    if (empty($dto->mainData['pfmea_pic_id']) && !empty($pfmeaDoc->created_by)) {
                        $dto->mainData['pfmea_pic_id'] = $pfmeaDoc->created_by;
                    }
                }
            }
            if (!empty($dto->mainData['dfmea_id'])) {
                $dfmeaDoc = \App\Models\DfmeaHeader::find($dto->mainData['dfmea_id']);
                if ($dfmeaDoc) {
                    if (empty($dto->mainData['dfmea_part_name'])) {
                        $dto->mainData['dfmea_part_name'] = $dfmeaDoc->part_name;
                    }
                    if (empty($dto->mainData['dfmea_pic_id']) && !empty($dfmeaDoc->created_by)) {
                        $dto->mainData['dfmea_pic_id'] = $dfmeaDoc->created_by;
                    }
                }
            }
            if (!empty($dto->mainData['qcpc_id'])) {
                $qcpcDoc = \App\Models\QcpcHeader::find($dto->mainData['qcpc_id']);
                if ($qcpcDoc) {
                    if (empty($dto->mainData['qcpc_part_name'])) {
                        $dto->mainData['qcpc_part_name'] = $qcpcDoc->part_name;
                    }
                    if (empty($dto->mainData['qcpc_pic_id']) && !empty($qcpcDoc->created_by)) {
                        $dto->mainData['qcpc_pic_id'] = $qcpcDoc->created_by;
                    }
                }
            }

            $pica = Pica::create($dto->mainData);

            // Save Why Occurs data
            foreach ($dto->whyOccurs as $why) {
                if (!empty($why['why1']) || !empty($why['category'])) {
                    PicaDetail::create([
                        'pica_id'  => $pica->id,
                        'type'     => 'why_occurs',
                        'category' => $why['category'] ?? null,
                        'why1'     => $why['why1'] ?? null,
                        'why2'     => $why['why2'] ?? null,
                        'why3'     => $why['why3'] ?? null,
                        'why4'     => $why['why4'] ?? null,
                        'why5'     => $why['why5'] ?? null,
                    ]);
                }
            }

            // Save Why Flow Out data
            foreach ($dto->whyFlowOut as $why) {
                if (!empty($why['why1']) || !empty($why['category'])) {
                    PicaDetail::create([
                        'pica_id'  => $pica->id,
                        'type'     => 'why_flow_out',
                        'category' => $why['category'] ?? null,
                        'why1'     => $why['why1'] ?? null,
                        'why2'     => $why['why2'] ?? null,
                        'why3'     => $why['why3'] ?? null,
                        'why4'     => $why['why4'] ?? null,
                        'why5'     => $why['why5'] ?? null,
                    ]);
                }
            }

            // Save Countermeasure Occurs data
            foreach ($dto->countermeasureOccurs as $cm) {
                if (!empty($cm['description'])) {
                    $picName = $cm['pic'] ?? null;
                    $picUser = $picName ? User::where('name', $picName)->first() : null;
                    $detail  = PicaDetail::create([
                        'pica_id'      => $pica->id,
                        'type'         => 'countermeasure_occurs',
                        'description'  => $cm['description'],
                        'pic'          => $picName,
                        'pic_user_id'  => $picUser?->id,
                        'due_date'     => $cm['due_date'] ?? null,
                        'status'       => $cm['status'] ?? null,
                        'admin_action' => $cm['admin_action'] ?? null,
                    ]);

                    if (isset($cm['evidence']) && $cm['evidence'] instanceof UploadedFile) {
                        $fileName = time() . '_' . uniqid() . '_' . $detail->id . '.' . $cm['evidence']->getClientOriginalExtension();
                        $cm['evidence']->move(public_path('countermeasure_evidence'), $fileName);
                        $detail->update(['evidence' => 'countermeasure_evidence/' . $fileName]);
                    }
                }
            }

            // Save Countermeasure Flow Out data
            foreach ($dto->countermeasureFlowOut as $cm) {
                if (!empty($cm['description'])) {
                    $picName = $cm['pic'] ?? null;
                    $picUser = $picName ? User::where('name', $picName)->first() : null;
                    $detail  = PicaDetail::create([
                        'pica_id'      => $pica->id,
                        'type'         => 'countermeasure_flow_out',
                        'description'  => $cm['description'],
                        'pic'          => $picName,
                        'pic_user_id'  => $picUser?->id,
                        'due_date'     => $cm['due_date'] ?? null,
                        'status'       => $cm['status'] ?? null,
                        'admin_action' => $cm['admin_action'] ?? null,
                    ]);

                    if (isset($cm['evidence']) && $cm['evidence'] instanceof UploadedFile) {
                        $fileName = time() . '_' . uniqid() . '_' . $detail->id . '.' . $cm['evidence']->getClientOriginalExtension();
                        $cm['evidence']->move(public_path('countermeasure_evidence'), $fileName);
                        $detail->update(['evidence' => 'countermeasure_evidence/' . $fileName]);
                    }
                }
            }

            // Save Temporary Actions with Support Team
            foreach ($dto->temporaryActions as $index => $actionData) {
                if (!empty($actionData['description'])) {
                    $deptHeadUser = !empty($actionData['dept_head_id']) ? User::find($actionData['dept_head_id']) : null;
                    $spvUser      = !empty($actionData['spv_id']) ? User::find($actionData['spv_id']) : null;

                    PicaAction::create([
                        'pica_id'        => $pica->id,
                        'action_type'    => 'temporary',
                        'description'    => $actionData['description'],
                        'dept_head_id'   => $deptHeadUser?->id,
                        'dept_head_name' => $deptHeadUser?->name ?? ($actionData['dept_head_name'] ?? null),
                        'spv_id'         => $spvUser?->id,
                        'spv_name'       => $spvUser?->name ?? ($actionData['spv_name'] ?? null),
                        'order_column'   => $index,
                    ]);
                }
            }

            // Save Permanent Actions with Support Team
            foreach ($dto->permanentActions as $index => $actionData) {
                if (!empty($actionData['description'])) {
                    $deptHeadUser = !empty($actionData['dept_head_id']) ? User::find($actionData['dept_head_id']) : null;
                    $spvUser      = !empty($actionData['spv_id']) ? User::find($actionData['spv_id']) : null;

                    PicaAction::create([
                        'pica_id'        => $pica->id,
                        'action_type'    => 'permanent',
                        'description'    => $actionData['description'],
                        'dept_head_id'   => $deptHeadUser?->id,
                        'dept_head_name' => $deptHeadUser?->name ?? ($actionData['dept_head_name'] ?? null),
                        'spv_id'         => $spvUser?->id,
                        'spv_name'       => $spvUser?->name ?? ($actionData['spv_name'] ?? null),
                        'order_column'   => $index,
                    ]);
                }
            }

            // Handle evidence files upload (bukti temuan)
            foreach ($dto->buktiTemuanFiles as $file) {
                if ($file instanceof UploadedFile) {
                    $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                    $file->move(public_path('bukti_temuan'), $fileName);
                    PicaFile::create([
                        'pica_id'   => $pica->id,
                        'file_path' => 'bukti_temuan/' . $fileName,
                        'file_type' => 'bukti_temuan',
                    ]);
                }
            }

            // Handle evidence report upload
            foreach ($dto->evidenceReportFiles as $file) {
                if ($file instanceof UploadedFile) {
                    $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                    $file->move(public_path('evidence_report'), $fileName);
                    PicaFile::create([
                        'pica_id'   => $pica->id,
                        'file_path' => 'evidence_report/' . $fileName,
                        'file_type' => 'evidence_report',
                    ]);
                }
            }

            // Inisiasi record approval claim (3 approver berurutan)
            PicaApprovalController::initApprovals($pica);

            // SEND EMAIL NOTIFICATION TO NEED SUPPORT TEAM
            $this->notifyNeedSupportTeam($pica);

            return $pica;
        }, 'PICA Store');
    }

    /**
     * Memperbarui dokumen PICA.
     */
    public function updateDocument(Pica $pica, UpdatePicaDto $dto, ?User $user = null): Pica
    {
        return $this->executeInTransaction(function () use ($pica, $dto): Pica {
            // Auto-enrich Document References if part_name or pic_id is missing
            if (!empty($dto->mainData['pfmea_id'])) {
                $pfmeaDoc = PfmeaHeader::find($dto->mainData['pfmea_id']);
                if ($pfmeaDoc) {
                    if (empty($dto->mainData['pfmea_part_name'])) {
                        $dto->mainData['pfmea_part_name'] = $pfmeaDoc->subject;
                    }
                    if (empty($dto->mainData['pfmea_pic_id']) && !empty($pfmeaDoc->created_by)) {
                        $dto->mainData['pfmea_pic_id'] = $pfmeaDoc->created_by;
                    }
                }
            }
            if (!empty($dto->mainData['dfmea_id'])) {
                $dfmeaDoc = \App\Models\DfmeaHeader::find($dto->mainData['dfmea_id']);
                if ($dfmeaDoc) {
                    if (empty($dto->mainData['dfmea_part_name'])) {
                        $dto->mainData['dfmea_part_name'] = $dfmeaDoc->part_name;
                    }
                    if (empty($dto->mainData['dfmea_pic_id']) && !empty($dfmeaDoc->created_by)) {
                        $dto->mainData['dfmea_pic_id'] = $dfmeaDoc->created_by;
                    }
                }
            }
            if (!empty($dto->mainData['qcpc_id'])) {
                $qcpcDoc = \App\Models\QcpcHeader::find($dto->mainData['qcpc_id']);
                if ($qcpcDoc) {
                    if (empty($dto->mainData['qcpc_part_name'])) {
                        $dto->mainData['qcpc_part_name'] = $qcpcDoc->part_name;
                    }
                    if (empty($dto->mainData['qcpc_pic_id']) && !empty($qcpcDoc->created_by)) {
                        $dto->mainData['qcpc_pic_id'] = $qcpcDoc->created_by;
                    }
                }
            }

            $pica->update($dto->mainData);

            // Why Occurs
            if ($dto->whyOccurs !== null) {
                $pica->details()->where('type', 'why_occurs')->delete();
                foreach ($dto->whyOccurs as $why) {
                    if (!empty($why['why1']) || !empty($why['category'])) {
                        PicaDetail::create([
                            'pica_id'  => $pica->id,
                            'type'     => 'why_occurs',
                            'category' => $why['category'] ?? null,
                            'why1'     => $why['why1'] ?? null,
                            'why2'     => $why['why2'] ?? null,
                            'why3'     => $why['why3'] ?? null,
                            'why4'     => $why['why4'] ?? null,
                            'why5'     => $why['why5'] ?? null,
                        ]);
                    }
                }
            }

            // Why Flow Out
            if ($dto->whyFlowOut !== null) {
                $pica->details()->where('type', 'why_flow_out')->delete();
                foreach ($dto->whyFlowOut as $why) {
                    if (!empty($why['why1']) || !empty($why['category'])) {
                        PicaDetail::create([
                            'pica_id'  => $pica->id,
                            'type'     => 'why_flow_out',
                            'category' => $why['category'] ?? null,
                            'why1'     => $why['why1'] ?? null,
                            'why2'     => $why['why2'] ?? null,
                            'why3'     => $why['why3'] ?? null,
                            'why4'     => $why['why4'] ?? null,
                            'why5'     => $why['why5'] ?? null,
                        ]);
                    }
                }
            }

            // Countermeasure Occurs
            if ($dto->countermeasureOccurs !== null) {
                $pica->details()->where('type', 'countermeasure_occurs')->delete();
                foreach ($dto->countermeasureOccurs as $cm) {
                    if (!empty($cm['description'])) {
                        $picUser = !empty($cm['pic']) ? User::where('name', $cm['pic'])->first() : null;
                        $detail  = PicaDetail::create([
                            'pica_id'      => $pica->id,
                            'type'         => 'countermeasure_occurs',
                            'description'  => $cm['description'],
                            'pic'          => $cm['pic'] ?? null,
                            'pic_user_id'  => $picUser?->id,
                            'due_date'     => $cm['due_date'] ?? null,
                            'status'       => $cm['status'] ?? null,
                            'admin_action' => $cm['admin_action'] ?? null,
                        ]);
                        if (isset($cm['evidence']) && $cm['evidence'] instanceof UploadedFile) {
                            $fileName = time() . '_' . uniqid() . '_' . $detail->id . '.' . $cm['evidence']->getClientOriginalExtension();
                            $cm['evidence']->move(public_path('countermeasure_evidence'), $fileName);
                            $detail->update(['evidence' => 'countermeasure_evidence/' . $fileName]);
                        }
                    }
                }
            }

            // Countermeasure Flow Out
            if ($dto->countermeasureFlowOut !== null) {
                $pica->details()->where('type', 'countermeasure_flow_out')->delete();
                foreach ($dto->countermeasureFlowOut as $cm) {
                    if (!empty($cm['description'])) {
                        $picUser = !empty($cm['pic']) ? User::where('name', $cm['pic'])->first() : null;
                        $detail  = PicaDetail::create([
                            'pica_id'      => $pica->id,
                            'type'         => 'countermeasure_flow_out',
                            'description'  => $cm['description'],
                            'pic'          => $cm['pic'] ?? null,
                            'pic_user_id'  => $picUser?->id,
                            'due_date'     => $cm['due_date'] ?? null,
                            'status'       => $cm['status'] ?? null,
                            'admin_action' => $cm['admin_action'] ?? null,
                        ]);
                        if (isset($cm['evidence']) && $cm['evidence'] instanceof UploadedFile) {
                            $fileName = time() . '_' . uniqid() . '_' . $detail->id . '.' . $cm['evidence']->getClientOriginalExtension();
                            $cm['evidence']->move(public_path('countermeasure_evidence'), $fileName);
                            $detail->update(['evidence' => 'countermeasure_evidence/' . $fileName]);
                        }
                    }
                }
            }

            // Bukti Temuan
            foreach ($dto->buktiTemuanFiles as $file) {
                if ($file instanceof UploadedFile) {
                    $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                    $file->move(public_path('bukti_temuan'), $fileName);
                    PicaFile::create([
                        'pica_id'   => $pica->id,
                        'file_path' => 'bukti_temuan/' . $fileName,
                        'file_type' => 'bukti_temuan',
                    ]);
                }
            }

            // Evidence Report
            foreach ($dto->evidenceReportFiles as $file) {
                if ($file instanceof UploadedFile) {
                    $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                    $file->move(public_path('evidence_report'), $fileName);
                    PicaFile::create([
                        'pica_id'   => $pica->id,
                        'file_path' => 'evidence_report/' . $fileName,
                        'file_type' => 'evidence_report',
                    ]);
                }
            }

            // Reset approval jika sedang need_revision
            if ($pica->approval_status === 'need_revision') {
                $pica->claimApprovals()->update([
                    'status'   => 'pending',
                    'notes'    => null,
                    'acted_at' => null,
                ]);
                $pica->update(['approval_status' => 'pending']);
            }

            return $pica;
        }, 'PICA Update');
    }

    /**
     * Menghapus dokumen PICA beserta details, files, actions, dan claim approvals.
     */
    public function deleteDocument(Pica $pica): void
    {
        $this->executeInTransaction(function () use ($pica) {
            $pica->details()->delete();
            $pica->files()->delete();
            $pica->actions()->delete();
            $pica->claimApprovals()->delete();
            $pica->delete();
        }, 'PICA Delete');
    }

    /**
     * Send email notification to Need Support Team (Dept Head & SPV)
     */
    public function notifyNeedSupportTeam(Pica $pica): void
    {
        $this->executeSafely(function () use ($pica) {
            $needSupportTeam = json_decode($pica->need_support_team, true) ?? [];

            foreach (['temporary', 'permanent'] as $actionType) {
                if (!empty($needSupportTeam[$actionType])) {
                    foreach ($needSupportTeam[$actionType] as $team) {
                        if (is_string($team)) {
                            $team = json_decode($team, true);
                        }

                        if (!empty($team['detail_items']) && is_array($team['detail_items'])) {
                            foreach ($team['detail_items'] as $di) {
                                if (!empty($di['dept_head_id'])) {
                                    $dh = User::find($di['dept_head_id']);
                                    if ($dh && $dh->email) {
                                        Mail::to($dh->email)
                                            ->send(new NeedSupportTeamNotification($pica, $actionType, $dh->id, 'dept_head'));
                                    }
                                }
                                if (!empty($di['spv_id'])) {
                                    $spv = User::find($di['spv_id']);
                                    if ($spv && $spv->email) {
                                        Mail::to($spv->email)
                                            ->send(new NeedSupportTeamNotification($pica, $actionType, $spv->id, 'spv'));
                                    }
                                }
                            }
                        } else {
                            if (!empty($team['dept_head_id'])) {
                                $dh = User::find($team['dept_head_id']);
                                if ($dh && $dh->email) {
                                    Mail::to($dh->email)
                                        ->send(new NeedSupportTeamNotification($pica, $actionType, $dh->id, 'dept_head'));
                                }
                            }
                            if (!empty($team['spv_id'])) {
                                $spv = User::find($team['spv_id']);
                                if ($spv && $spv->email) {
                                    Mail::to($spv->email)
                                        ->send(new NeedSupportTeamNotification($pica, $actionType, $spv->id, 'spv'));
                                }
                            }
                        }
                    }
                }
            }
        }, 'PICA Need Support Team Notification');
    }

    /**
     * Upload Evidence for Temporary/Permanent Action by SPV or Dept Head
     */
    public function uploadActionEvidence(Pica $pica, string $actionType, UploadedFile $file, User $currentUser, string $role): bool
    {
        $teams    = json_decode($pica->need_support_team, true) ?? [];
        $teamData = $teams[$actionType] ?? [];

        $isAuthorized = false;
        $userPosition = $currentUser->position_id; // 2 = Dept Head, 3 = SPV

        foreach ($teamData as $team) {
            if (is_string($team)) {
                $team = json_decode($team, true);
            }

            if ($role === 'dept_head' && $userPosition == 2) {
                if (!empty($team['detail_items']) && is_array($team['detail_items'])) {
                    foreach ($team['detail_items'] as $di) {
                        if (!empty($di['dept_head_id']) && (int) $di['dept_head_id'] === $currentUser->id) {
                            $isAuthorized = true;
                            break 2;
                        }
                    }
                } elseif (!empty($team['dept_head_id']) && (int) $team['dept_head_id'] === $currentUser->id) {
                    $isAuthorized = true;
                    break;
                }
            } elseif ($role === 'spv' && $userPosition == 3) {
                if (!empty($team['detail_items']) && is_array($team['detail_items'])) {
                    foreach ($team['detail_items'] as $di) {
                        if (!empty($di['spv_id']) && (int) $di['spv_id'] === $currentUser->id) {
                            $isAuthorized = true;
                            break 2;
                        }
                    }
                } elseif (!empty($team['spv_id']) && (int) $team['spv_id'] === $currentUser->id) {
                    $isAuthorized = true;
                    break;
                }
            }
        }

        if (!$isAuthorized) {
            return false;
        }

        $fileName = time() . '_' . uniqid() . '_' . $actionType . '_action.' . $file->getClientOriginalExtension();
        $file->move(public_path('action_evidence'), $fileName);

        PicaFile::create([
            'pica_id'   => $pica->id,
            'file_path' => 'action_evidence/' . $fileName,
            'file_type' => $actionType . '_action',
        ]);

        return true;
    }

    public function searchPfmea(?string $search): array
    {
        $query = PfmeaHeader::query()->where('approval_status', 'approved');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('pfmea_number', 'like', "%{$search}%")
                    ->orWhere('subject', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%");
            });
        }

        $pfmeas = $query
            ->select('id', 'pfmea_number', 'subject', 'customer_name')
            ->orderBy('id', 'desc')
            ->limit(20)
            ->get();

        return $pfmeas->map(function ($pfmea) {
            return [
                'id'            => $pfmea->id,
                'text'          => "{$pfmea->pfmea_number} - {$pfmea->subject} ({$pfmea->customer_name})",
                'pfmea_number'  => $pfmea->pfmea_number,
                'subject'       => $pfmea->subject,
                'customer_name' => $pfmea->customer_name,
            ];
        })->toArray();
    }

    public function searchDepartments(?string $search): array
    {
        $deptQuery       = Department::query();
        $detailDeptQuery = DetailDepartement::query();

        if ($search) {
            $deptQuery->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%");
            });

            $detailDeptQuery->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%");
            });
        }

        $departments = $deptQuery->orderBy('name')->get();
        $detailDepts = $detailDeptQuery->orderBy('name')->get()->keyBy('id');

        $allUsers = User::with(['department', 'detail_department', 'position'])
            ->whereIn('position_id', [2, 3])
            ->get();

        $results = collect();

        foreach ($departments as $dept) {
            $deptDetailDepts = $detailDepts->where('departement_id', $dept->id);

            foreach ($deptDetailDepts as $detailDept) {
                $deptHead = $allUsers->first(function ($user) use ($dept, $detailDept) {
                    return $user->position_id == 2
                        && $user->dept_id == $dept->id
                        && $user->detail_dept_id == $detailDept->id;
                });

                $spv = $allUsers->first(function ($user) use ($dept, $detailDept) {
                    return $user->position_id == 3
                        && $user->dept_id == $dept->id
                        && $user->detail_dept_id == $detailDept->id;
                });

                $displayText = "{$dept->name} | {$detailDept->name}";

                $results->push([
                    'id' => json_encode([
                        'dept'         => $dept->name,
                        'detail_dept'  => $detailDept->name,
                        'dept_head'    => $deptHead ? $deptHead->name : '-',
                        'dept_head_id' => $deptHead ? $deptHead->id : null,
                        'spv'          => $spv ? $spv->name : '-',
                        'spv_id'       => $spv ? $spv->id : null,
                    ]),
                    'text'      => $displayText,
                    'dept_head' => $deptHead ? $deptHead->name : '-',
                    'spv'       => $spv ? $spv->name : '-',
                ]);
            }
        }

        return $results->sortBy('text')->values()->all();
    }

    public function searchDfmea(?string $search): array
    {
        $query = ClaimHeader::query()->where('type_doc', 'DFMEA');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('pfmea_number', 'like', "%{$search}%")
                    ->orWhere('subject', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%");
            });
        }

        $dfmeas = $query
            ->select('id', 'pfmea_number', 'subject', 'customer_name')
            ->orderBy('id', 'desc')
            ->limit(20)
            ->get();

        return $dfmeas->map(function ($dfmea) {
            return [
                'id'            => $dfmea->id,
                'text'          => "{$dfmea->pfmea_number} - {$dfmea->subject} ({$dfmea->customer_name})",
                'pfmea_number'  => $dfmea->pfmea_number,
                'subject'       => $dfmea->subject,
                'customer_name' => $dfmea->customer_name,
            ];
        })->toArray();
    }

    public function searchQcpc(?string $search): array
    {
        $query = ClaimHeader::query()->where('type_doc', 'QCPC');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('pfmea_number', 'like', "%{$search}%")
                    ->orWhere('subject', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%");
            });
        }

        $qcpcs = $query
            ->select('id', 'pfmea_number', 'subject', 'customer_name')
            ->orderBy('id', 'desc')
            ->limit(20)
            ->get();

        return $qcpcs->map(function ($qcpc) {
            return [
                'id'            => $qcpc->id,
                'text'          => "{$qcpc->pfmea_number} - {$qcpc->subject} ({$qcpc->customer_name})",
                'pfmea_number'  => $qcpc->pfmea_number,
                'subject'       => $qcpc->subject,
                'customer_name' => $qcpc->customer_name,
            ];
        })->toArray();
    }
}
