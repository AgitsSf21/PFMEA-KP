<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InternalDocument extends Model
{
    use HasFactory;

    protected $table = 'internal_documents';

    protected $fillable = [
        'type',
        'document_number',
        'title',
        'process_name',
        'revision',
        'effective_date',
        'status',
        'approved_by',
        'checked_by',
        'prepared_by',
        'purpose',
        'scope',
        'definitions',
        'reference_documents',
        'steps',
        'change_history',
        'file_path',
        'original_filename',
        'created_by',
    ];

    protected $casts = [
        'definitions'         => 'array',
        'reference_documents' => 'array',
        'steps'               => 'array',
        'change_history'      => 'array',
        'effective_date'      => 'date:Y-m-d',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function scopeIk($query)
    {
        return $query->where('type', 'IK');
    }

    public function scopeSop($query)
    {
        return $query->where('type', 'SOP');
    }

    public function scopeForm($query)
    {
        return $query->where('type', 'FORM');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'Active');
    }
}
