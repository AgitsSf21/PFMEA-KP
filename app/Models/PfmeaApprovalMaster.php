<?php

namespace App\Models;

use App\Traits\HasDynamicApprovalLabel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PfmeaApprovalMaster extends Model
{
    use HasFactory, HasDynamicApprovalLabel;

    protected $table = 'pfmea_approval_masters';

    protected $fillable = [
        'step',
        'is_parallel',
        'label',
        'user_id',
        'is_active',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIPS
    |--------------------------------------------------------------------------
    */

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function approvals()
    {
        return $this->hasMany(PfmeaApproval::class);
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPES
    |--------------------------------------------------------------------------
    */

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('step')->orderBy('id');
    }
}
