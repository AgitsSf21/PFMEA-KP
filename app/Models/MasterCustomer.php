<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterCustomer extends Model
{
    use HasFactory;

    protected $table = 'master_customers';

    protected $fillable = ['category_id', 'name', 'is_active'];

    public function category()
    {
        return $this->belongsTo(MasterCategory::class, 'category_id');
    }

    public function parts()
    {
        return $this->hasMany(MasterPart::class, 'customer_id');
    }

    public function scopeActive($query)
    {
        return $query->where('master_customers.is_active', true)
            ->join('master_categories', 'master_customers.category_id', '=', 'master_categories.id')
            ->select('master_customers.*')
            ->orderBy('master_categories.name')
            ->orderBy('master_customers.name');
    }
}
