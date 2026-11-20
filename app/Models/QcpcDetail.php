<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QcpcDetail extends Model
{
    use HasFactory;

    protected $table = 'qcpc_details';

    protected $fillable = [
        'qcpc_header_id',
        'process_flow',
        'process_name',
        'rank',
        'best_condition',
        'source',
        'failure_mode',
        'facility',
        'equipment',
        'parameter_check',
        'standard',
        'tools',
        'method',
        'pic',
        'frequency',
        'document',
        'recording_process',
        'improvement_process',
    ];

    public function header()
    {
        return $this->belongsTo(QcpcHeader::class, 'qcpc_header_id');
    }
}
