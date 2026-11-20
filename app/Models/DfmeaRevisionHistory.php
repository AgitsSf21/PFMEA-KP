<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DfmeaRevisionHistory extends Model
{
    use HasFactory;

    protected $table = 'dfmea_revision_histories';

    protected $fillable = [
        'dfmea_header_id',
        'revision',
        'description',
        'revision_category',
        'engineer',
        'revision_date',
        'is_processed',
        'notes',
        'header_snapshot',
        'details_snapshot',
    ];

    protected $casts = [
        'revision_date'    => 'date',
        'is_processed'     => 'boolean',
        'header_snapshot'  => 'array',
        'details_snapshot' => 'array',
    ];

    public function header()
    {
        return $this->belongsTo(DfmeaHeader::class, 'dfmea_header_id');
    }
}
