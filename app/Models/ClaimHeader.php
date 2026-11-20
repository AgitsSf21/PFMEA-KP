<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClaimHeader extends Model
{
    use HasFactory;

    protected $table = 'claim_headers';

    protected $fillable = [
        'company_name',
        'plant_location',
        'customer_name',
        'model_year',
        'subject',
        'pfmea_start',
        'pfmea_revision',
        'cross_functional',
        'pfmea_number',
        'process_responsibility',
        'confidentiality_level',
        'type_doc',
        'documents',
        'status',
        'is_completed',
        'created_by',
    ];

    /* ================= RELATIONSHIPS ================= */

    public function proces()
    {
        return $this->hasMany(ClaimProcess::class, 'claim_header_id');
    }

    public function failur()
    {
        return $this->hasMany(ClaimFailure::class, 'claim_header_id');
    }
}
