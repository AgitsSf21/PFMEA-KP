<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\PfmeaApproval;
use App\Models\PfmeaApprovalMaster;
use App\Models\User;

class PfmeaHeader extends Model
{
    use HasFactory;
    protected $table = 'pfmea_header';

    protected $fillable = [
        'dfmea_header_id',
        'company_name',
        'plant_location',
        'customer_name',
        'model_year',
        'subject',
        'pfmea_start',
        'pfmea_revision',
        'revision',
        'revision_description',
        'revision_category',
        'cross_functional',
        'pfmea_number',
        'process_responsibility',
        'confidentiality_level',
        'type_doc',
        'documents',
        'status',
        // 🔥 TAMBAHAN
        'created_by_user',
        'created_by_user_id',
        // 🔥 FLOW FIELD
        'current_pic_dept',
        'is_completed',
        'created_by',
        'flow_code',
        'current_step',
        'current_action',
        'approval_status',  // pending | in_progress | approved | rejected
    ];

    public function dfmeaHeader()
    {
        return $this->belongsTo(DfmeaHeader::class, 'dfmea_header_id');
    }

    public function qcpcHeaders()
    {
        return $this->hasMany(QcpcHeader::class, 'pfmea_header_id');
    }

    protected $casts = [
        'documents' => 'array',
        'pfmea_start' => 'string',
        'pfmea_revision' => 'string',
        'is_completed' => 'boolean'
    ];

    public function flowLogs()
    {
        return $this->hasMany(PfmeaFlowLog::class, 'pfmea_header_id');
    }

    public function processes()
    {
        return $this->hasMany(PfmeaProcess::class, 'pfmea_header_id');
    }

    public function failures()
    {
        return $this->hasMany(PfmeaFailures::class, 'pfmea_header_id');
    }

    public function revisionHistories()
    {
        return $this->hasMany(PfmeaRevisionHistory::class, 'pfmea_header_id')->orderBy('id', 'asc');
    }

    public function workflowApprovals()
    {
        return $this->hasMany(WorkflowApproval::class);
    }

    /*
    |--------------------------------------------------------------------------
    | NEW MASTER APPROVAL RELATIONSHIPS
    |--------------------------------------------------------------------------
    */

    public function pfmeaApprovals()
    {
        return $this->hasMany(PfmeaApproval::class, 'pfmea_header_id')->orderBy('step')->orderBy('id');
    }

    /**
     * Cek apakah user tertentu boleh approve sekarang.
     * Dipanggil dari view (Blade) untuk menampilkan tombol.
     */
    public function canUserApproveNow(?\App\Models\User $user = null): bool
    {
        if (!$user) return false;

        $approvals = $this->pfmeaApprovals()->get();

        if ($approvals->contains('status', 'rejected')) return false;

        $pendingApprovals = $approvals->where('status', 'pending');
        if ($pendingApprovals->isEmpty()) return false;

        $minPendingStep = $pendingApprovals->min('step');
        $activeStepApprovals = $pendingApprovals->where('step', $minPendingStep);

        return $activeStepApprovals->contains('user_id', $user->id);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get current PIC based on current_step
     */
    public function getCurrentPic()
    {
        $departmentSteps = config('pfmea_workflow.department_steps', []);

        foreach ($departmentSteps as $dept => $step) {
            if ($step === $this->current_step) {
                return Pic::where('detail_dept', $dept)
                    ->where('is_approver', true)
                    ->first();
            }
        }

        return null;
    }

    /**
     * Check if user can approve current step
     */
    public function canApproveByUser($user)
    {
        if ($this->is_completed) {
            return false;
        }

        return $user->isPicOfStep($this->current_step);
    }

    /**
     * Get next step in workflow
     */
    public function getNextStep()
    {
        $currentPic = $this->getCurrentPic();

        if (!$currentPic) {
            return null;
        }

        $nextPic = $currentPic->getNextPic();

        return $nextPic ? $nextPic->getWorkflowStep() : null;
    }

    /**
     * Get step name for display
     */
    public function getStepName($step = null)
    {
        $step = $step ?? $this->current_step;
        $stepNames = config('pfmea_workflow.step_names', []);

        return $stepNames[$step] ?? 'Unknown';
    }

    /**
     * Get all workflow steps
     */
    public static function getAllWorkflowSteps()
    {
        return Pic::getApprovalWorkflow()->map(function($pic) {
            return [
                'step' => $pic->getWorkflowStep(),
                'name' => $pic->detail_dept,
                'order' => $pic->approval_order,
            ];
        });
    }

    /**
     * Check if user can view this document
     */
    public function canViewByUser($user)
    {
        // Creator can always view
        if ($this->created_by == $user->id) {
            return true;
        }

        // Check if user is PIC of any step in workflow
        $userSteps = $user->getWorkflowSteps();
        $processedSteps = $this->workflowApprovals()->pluck('step')->toArray();
        $processedSteps[] = $this->current_step;

        foreach ($userSteps as $userStep) {
            if (in_array($userStep, $processedSteps)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Check if user can edit/add rows
     */
    public function canEditByUser($user)
    {
        if ($this->is_completed) {
            return false;
        }

        if ($this->created_by == $user->id) {
            return true;
        }

        return $this->canApproveByUser($user);
    }

    /**
     * Get workflow timeline for display
     */
    public function getWorkflowTimeline()
    {
        $pics = Pic::getApprovalWorkflow();
        $timeline = [];

        foreach ($pics as $pic) {
            $step = $pic->getWorkflowStep();
            $approval = $this->workflowApprovals()
                ->where('step', $step)
                ->orderBy('created_at', 'desc')
                ->first();

            $timeline[] = [
                'pic' => $pic,
                'step' => $step,
                'step_name' => $this->getStepName($step),
                'approval' => $approval,
                'is_active' => $this->current_step === $step && !$this->is_completed,
                'status' => $approval ? $approval->status : 'pending',
            ];
        }

        return collect($timeline);
    }

    /**
     * Get extracted / clean list of CFT departments or teams for table and summary views
     */
    public function getCftDeptsAttribute()
    {
        if (empty($this->cross_functional)) {
            return [];
        }

        $raw = trim($this->cross_functional);

        // If string contains parentheses like "Andi (QA), Budi (PE)", extract within parentheses
        if (preg_match_all('/\(([^)]+)\)/', $raw, $matches)) {
            $depts = array_map('trim', $matches[1]);
            return array_values(array_unique(array_filter($depts)));
        }

        // Split by comma, slash, or semicolon
        $parts = preg_split('/[,;\/]+/', $raw);
        $cleanParts = [];
        foreach ($parts as $part) {
            $cleaned = trim(preg_replace('/\b(team|anggota|member|dept|department)\b/i', '', $part));
            if (!empty($cleaned)) {
                $cleanParts[] = $cleaned;
            }
        }

        $cleanParts = array_values(array_unique($cleanParts));
        return !empty($cleanParts) ? $cleanParts : [trim($raw)];
    }

    /**
     * Cek apakah dokumen sedang berada dalam tahap revisi aktif (belum selesai diproses / pending)
     */
    public function isUnderRevision(): bool
    {
        $isNoRev = empty($this->revision) || in_array(strtolower(trim((string)$this->revision)), ['no rev', 'norev', 'none', '-', '0', '00', ''], true);
        if ($isNoRev) {
            return false;
        }

        $histories = $this->relationLoaded('revisionHistories')
            ? $this->revisionHistories
            : $this->revisionHistories()->get();

        if ($histories->isEmpty()) {
            return false;
        }

        return $histories->contains(fn($rh) => !(bool)$rh->is_processed);
    }
}

