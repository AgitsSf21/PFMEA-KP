<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClaimFailure extends Model
{
    use HasFactory;

    protected $table = 'claim_failures';

    protected $fillable = [
        'claim_header_id',
        'failure_mode',
        'failure_effect',
        'severity',
        'failure_cause',
        'current_prevention',
        'occurrence',
        'current_detection',
        'detection',
        'pfmea_ap',
        'special_characteristics',
        'pfmea_rank',
        'prevention_action',
        'detection_action',
        'responsible_person',
        'target_completion',
        'status',
        'action_taken',
        'completion_date',
        'new_severity',
        'new_occurrence',
        'new_detection',
        'sp_product',
        'pfmea_ap_optimization',
        'remark',
    ];

    /* ================= RELATIONSHIPS ================= */

    public function header()
    {
        return $this->belongsTo(ClaimHeader::class, 'claim_header_id');
    }
}
