<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PfmeaFlowLog extends Model
{
    use HasFactory;

    protected $table = 'pfmea_flow_logs';

    protected $fillable = [
        'pfmea_header_id',
        'step',
        'action',
        'dept',
        'detail_dept',
        'pic_id',
        'note',
        'action_at',
    ];

    protected $casts = [
        'action_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relasi ke PFMEA Header
     */
    public function header()
    {
        return $this->belongsTo(PfmeaHeader::class, 'pfmea_header_id');
    }

    /**
     * Relasi ke User (PIC yang melakukan action)
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
