<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PfmeaProcess extends Model
{
    use HasFactory;

    protected $table = 'pfmea_process_function';

    protected $fillable = [
        'pfmea_header_id',
        'history_change',
        'process_item',
        'process_step',
        'process_work',
        'function_of_process',
        'function_of_product',
        'function_of_work',
        'created_at',
        'updated_at'
    ];

    public function failures()
    {
        return $this->hasMany(PfmeaFailures::class, 'process_id');
    }

    public function header()
    {
        return $this->belongsTo(PfmeaHeader::class, 'pfmea_header_id');
    }
}
