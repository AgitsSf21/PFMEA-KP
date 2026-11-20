<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterPart extends Model
{
    use HasFactory;

    protected $table = 'master_parts';

    protected $fillable = [
        'customer_id',
        'sku',
        'part_number',
        'part_name',
        'model',
        'line',
        'is_active',
    ];

    public function customer()
    {
        return $this->belongsTo(MasterCustomer::class, 'customer_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('part_number');
    }
}
