<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PicaAction extends Model
{
    use HasFactory;

    protected $table = 'pica_actions';

    protected $fillable = [
        'pica_id',
        'action_type',
        'description',
        'dept_head_id',
        'dept_head_name',
        'dept_head_approval',
        'dept_head_evidence',
        'dept_head_reject_reason',
        'dept_head_approved_at',
        'spv_id',
        'spv_name',
        'spv_approval',
        'spv_evidence',
        'spv_reject_reason',
        'spv_approved_at',
        'notes',
        'order_column',
    ];

    protected $casts = [
        'dept_head_approved_at' => 'datetime',
        'spv_approved_at' => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIPS
    |--------------------------------------------------------------------------
    */

    public function pica()
    {
        return $this->belongsTo(Pica::class);
    }

    public function deptHead()
    {
        return $this->belongsTo(User::class, 'dept_head_id');
    }

    public function spv()
    {
        return $this->belongsTo(User::class, 'spv_id');
    }
}
