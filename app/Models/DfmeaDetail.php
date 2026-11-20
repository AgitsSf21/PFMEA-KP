<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DfmeaDetail extends Model
{
    use HasFactory;

    protected $table = 'dfmea_details';

    protected $fillable = [
        'dfmea_header_id',
        'revision',
        'item_function',
        'requirement',
        'failure_mode',
        'potential_effect',
        'severity',
        'classification',
        'potential_cause',
        'occurrence',
        'current_prevention',
        'current_detection',
        'detection',
        'rpn',
        'recommended_action',
        'responsibility',
        'target_date',
        'action_taken',
        'severity_after',
        'occurrence_after',
        'detection_after',
        'rpn_after',
    ];

    public function header()
    {
        return $this->belongsTo(DfmeaHeader::class, 'dfmea_header_id');
    }
}
