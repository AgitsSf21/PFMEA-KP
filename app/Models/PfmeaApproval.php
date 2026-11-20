<?php

namespace App\Models;

use App\Traits\HasDynamicApprovalLabel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PfmeaApproval extends Model
{
    use HasFactory, HasDynamicApprovalLabel;

    protected $table = 'pfmea_approvals';

    protected $fillable = [
        'pfmea_header_id',
        'pfmea_approval_master_id',
        'step',
        'is_parallel',
        'user_id',
        'status',
        'notes',
        'acted_at',
    ];

    protected $casts = [
        'acted_at'    => 'datetime',
        'is_parallel' => 'boolean',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIPS
    |--------------------------------------------------------------------------
    */

    public function pfmeaHeader()
    {
        return $this->belongsTo(PfmeaHeader::class, 'pfmea_header_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function master()
    {
        return $this->belongsTo(PfmeaApprovalMaster::class, 'pfmea_approval_master_id');
    }

    /*
    |--------------------------------------------------------------------------
    | HELPERS
    |--------------------------------------------------------------------------
    */

    public function isPending(): bool  { return $this->status === 'pending'; }
    public function isApproved(): bool { return $this->status === 'approved'; }
    public function isRejected(): bool { return $this->status === 'rejected'; }
}
