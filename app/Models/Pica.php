<?php

namespace App\Models;

use App\Models\PicaDetail;
use App\Models\PicaEvidence;
use App\Models\PicaFile;
use App\Models\PicaApproval;
use App\Models\PicaApprovalMaster;
use App\Models\ClaimHeader;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Pica extends Model
{
    use HasFactory;

    protected $table = 'picas';

    /**
     * Runtime cache for approval requirements check (not database columns)
     */
    public array $approvalRequirementsMet = [];
    public array $missingApprovalRequirements = [];

    protected $fillable = [
        'nomor_pica',
        'judul_pica',
        'sheet',
        'customer',
        'load_number',
        'group',
        'status_part',
        'status_claim',
        'part_number',
        'part_name',
        'model',
        'qty_defect',
        'class_problem',
        'location',
        'problem_definition',
        'temporary_action',
        'permanent_action',
        'notes_entity',
        'corrective_action',
        'notes_reviewer',
        'document_type',
        'pfmea_id',
        'dfmea_id',
        'qcpc_id',
        'pfmea_pic_id',
        'dfmea_pic_id',
        'qcpc_pic_id',
        'pfmea_updated_at',
        'dfmea_updated_at',
        'qcpc_updated_at',
        'pfmea_part_name',
        'dfmea_part_name',
        'qcpc_part_name',
        'sop_number',
        'sop_part_name',
        'sop_pic_id',
        'ik_number',
        'ik_part_name',
        'ik_pic_id',
        'contingency_number',
        'contingency_part_name',
        'contingency_pic_id',
        'sps_number',
        'sps_part_name',
        'sps_pic_id',
        'need_support_team',
        'equipment_to_improve',
        'root_cause',
        'approval_status',  // pending | in_progress | approved | rejected | need_revision
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIPS
    |--------------------------------------------------------------------------
    */

    public function details()
    {
        return $this->hasMany(PicaDetail::class);
    }

    public function files()
    {
        return $this->hasMany(PicaFile::class);
    }

    public function evidences()
    {
        return $this->hasMany(PicaFile::class);
    }

    public function temporaryEvidences()
    {
        return $this->hasMany(PicaFile::class)->where('file_type', 'temporary_action');
    }

    public function permanentEvidences()
    {
        return $this->hasMany(PicaFile::class)->where('file_type', 'permanent_action');
    }

    public function actions()
    {
        return $this->hasMany(PicaAction::class);
    }

    public function temporaryActions()
    {
        return $this->hasMany(PicaAction::class)->where('action_type', 'temporary');
    }

    public function permanentActions()
    {
        return $this->hasMany(PicaAction::class)->where('action_type', 'permanent');
    }

    public function pfmea()
    {
        return $this->belongsTo(PfmeaHeader::class, 'pfmea_id');
    }

    public function pfmeaPic()
    {
        return $this->belongsTo(\App\Models\User::class, 'pfmea_pic_id');
    }

    public function dfmeaPic()
    {
        return $this->belongsTo(\App\Models\User::class, 'dfmea_pic_id');
    }

    public function qcpcPic()
    {
        return $this->belongsTo(\App\Models\User::class, 'qcpc_pic_id');
    }

    public function sopPic()
    {
        return $this->belongsTo(\App\Models\User::class, 'sop_pic_id');
    }

    public function ikPic()
    {
        return $this->belongsTo(\App\Models\User::class, 'ik_pic_id');
    }

    public function contingencyPic()
    {
        return $this->belongsTo(\App\Models\User::class, 'contingency_pic_id');
    }

    public function spsPic()
    {
        return $this->belongsTo(\App\Models\User::class, 'sps_pic_id');
    }

    public function dfmea()
    {
        return $this->belongsTo(DfmeaHeader::class, 'dfmea_id');
    }

    public function qcpc()
    {
        return $this->belongsTo(QcpcHeader::class, 'qcpc_id');
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPES (Optional tapi bagus untuk clean code)
    |--------------------------------------------------------------------------
    */

    public function whyOccurs()
    {
        return $this->details()->where('type', 'why_occurs');
    }

    public function whyFlowOut()
    {
        return $this->details()->where('type', 'why_flow_out');
    }

    public function countermeasureOccurs()
    {
        return $this->details()->where('type', 'countermeasure_occurs');
    }

    public function countermeasureFlowOut()
    {
        return $this->details()->where('type', 'countermeasure_flow_out');
    }

    /*
    |--------------------------------------------------------------------------
    | CLAIM APPROVAL RELATIONSHIPS & HELPERS
    |--------------------------------------------------------------------------
    */

    public function claimApprovals()
    {
        return $this->hasMany(PicaApproval::class)->orderBy('order');
    }

    /**
     * Mengembalikan step approval yang sedang aktif (pending & gilirannya).
     * Gilirannya = semua order sebelumnya sudah approved.
     */
    public function currentApprovalStep(): ?PicaApproval
    {
        $approvals = $this->claimApprovals()->get();

        foreach ($approvals as $approval) {
            if ($approval->status === 'rejected') {
                return null; // Flow berhenti
            }
            if ($approval->status === 'pending') {
                return $approval; // Ini giliran berikutnya
            }
            // status === 'approved' → lanjut ke order berikutnya
        }

        return null; // Semua sudah approved
    }

    /**
     * Cek apakah user tertentu boleh approve saat ini.
     */
    public function canUserApproveNow(?\App\Models\User $user = null): bool
    {
        if (!$user) return false;

        $step = $this->currentApprovalStep();
        return $step && $step->user_id === $user->id;
    }

    /**
     * Cek apakah PICA sudah fully approved oleh semua 3 approver.
     */
    public function isFullyApproved(): bool
    {
        return $this->approval_status === 'approved';
    }

    /**
     * Cek apakah PICA membutuhkan revisi dari requester.
     */
    public function isNeedRevision(): bool
    {
        return $this->approval_status === 'need_revision';
    }

    /**
     * Cek apakah semua prasyarat untuk approval claim sudah terpenuhi:
     * 1. Evidence untuk temporary action sudah diupload oleh need support team
     * 2. Evidence untuk permanent action sudah diupload oleh need support team
     * 3. Dokumen sudah diupdate oleh PIC (pfmea_updated_at, dfmea_updated_at, qcpc_updated_at)
     */
    public function hasMetApprovalPrerequisites(): bool
    {
        $requirementsMet = [];
        $missingRequirements = [];

        // Check 1: Evidence for temporary action
        $hasTempEvidence = $this->temporaryEvidences()->exists();
        $requirementsMet['temp_evidence'] = $hasTempEvidence;
        if (!$hasTempEvidence) {
            $missingRequirements[] = 'Evidence untuk Temporary Action belum diupload oleh Need Support Team';
        }

        // Check 2: Evidence for permanent action
        $hasPermEvidence = $this->permanentEvidences()->exists();
        $requirementsMet['perm_evidence'] = $hasPermEvidence;
        if (!$hasPermEvidence) {
            $missingRequirements[] = 'Evidence untuk Permanent Action belum diupload oleh Need Support Team';
        }

        // Check 3: Documents updated by PIC
        $documentsToUpdate = json_decode($this->document_type, true);
        $allDocsUpdated = true;

        if (is_array($documentsToUpdate) && !empty($documentsToUpdate)) {
            foreach ($documentsToUpdate as $docType) {
                $docTypeLower = strtolower($docType);
                $updatedField = $docTypeLower . '_updated_at';

                // Cek apakah document_type yang dipilih memiliki PIC yang ditugaskan
                $picIdField = $docTypeLower . '_pic_id';
                $hasPic = !empty($this->$picIdField);

                if ($hasPic) {
                    // Jika ada PIC, wajib cek updated_at
                    $isUpdated = !empty($this->$updatedField);
                    $requirementsMet[$docTypeLower . '_updated'] = $isUpdated;

                    if (!$isUpdated) {
                        $allDocsUpdated = false;
                        $missingRequirements[] = "Dokumen {$docType} belum diupdate oleh PIC";
                    }
                }
            }
        } else {
            // Jika tidak ada dokumen yang perlu diupdate, anggap sudah terpenuhi
            $allDocsUpdated = true;
        }

        $requirementsMet['all_docs_updated'] = $allDocsUpdated;

        $this->approvalRequirementsMet = $requirementsMet;
        $this->missingApprovalRequirements = $missingRequirements;

        // Return true hanya jika SEMUA prasyarat terpenuhi
        return $hasTempEvidence && $hasPermEvidence && $allDocsUpdated;
    }

    /**
     * Mendapatkan pesan error jika prasyarat approval tidak terpenuhi
     */
    public function getApprovalPrerequisitesError(): ?string
    {
        if (!isset($this->missingApprovalRequirements)) {
            $this->hasMetApprovalPrerequisites();
        }

        if (empty($this->missingApprovalRequirements)) {
            return null;
        }

        return implode('<br>', $this->missingApprovalRequirements);
    }
}
