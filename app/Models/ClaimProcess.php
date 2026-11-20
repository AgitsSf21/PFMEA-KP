<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClaimProcess extends Model
{
    use HasFactory;

    protected $table = 'claim_process';

    protected $fillable = [
        'claim_header_id',
        'history_change',
        'process_item',
        'process_step',
        'process_work',
        'function_of_process',
        'function_of_product',
        'function_of_work',
    ];

    /* ================= RELATIONSHIPS ================= */

    public function header()
    {
        return $this->belongsTo(ClaimHeader::class, 'claim_header_id');
    }
}
