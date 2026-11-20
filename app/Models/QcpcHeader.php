<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class QcpcHeader extends Model
{
    use HasFactory;

    protected $table = 'qcpc_headers';

    protected $fillable = [
        'pfmea_header_id',
        'document_number',
        'publish_date',
        'page',
        'customer_name',
        'part_name',
        'part_number',
        'model',
        'line',
        'revision',
        'revision_category',
        'revision_description',
        'status',
        'approval_status',
        'created_by',
        'current_step',
        'is_completed',
    ];

    protected $casts = [
        'is_completed' => 'boolean',
    ];

    public function pfmeaHeader(): BelongsTo
    {
        return $this->belongsTo(PfmeaHeader::class, 'pfmea_header_id');
    }

    public function details(): HasMany
    {
        return $this->hasMany(QcpcDetail::class, 'qcpc_header_id');
    }

    public function approvals(): HasMany
    {
        return $this->hasMany(QcpcApproval::class, 'qcpc_header_id')->orderBy('step');
    }

    public function revisionHistories(): HasMany
    {
        return $this->hasMany(QcpcRevisionHistory::class, 'qcpc_header_id')->orderBy('id', 'asc');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Determine if a user can approve the current step.
     */
    public function canUserApproveNow(?User $user = null): bool
    {
        if (!$user) {
            return false;
        }

        if ($this->approval_status === 'approved' || $this->approval_status === 'rejected') {
            return false;
        }

        $approvals = $this->relationLoaded('approvals') ? $this->approvals : $this->approvals()->get();
        if ($approvals->contains('status', 'rejected')) {
            return false;
        }

        $pendingApprovals = $approvals->where('status', 'pending');
        if ($pendingApprovals->isEmpty()) {
            return false;
        }

        $minPendingStep = $pendingApprovals->min('step');
        $activeStepApprovals = $pendingApprovals->where('step', $minPendingStep);

        return $activeStepApprovals->contains('user_id', $user->id);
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

