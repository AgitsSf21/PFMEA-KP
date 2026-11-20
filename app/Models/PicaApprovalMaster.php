<?php

namespace App\Models;

use App\Traits\HasDynamicApprovalLabel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PicaApprovalMaster extends Model
{
    use HasFactory, HasDynamicApprovalLabel;

    protected $table = 'pica_approval_masters';

    protected $fillable = [
        'order',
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
        return $this->hasMany(PicaApproval::class);
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPES
    |--------------------------------------------------------------------------
    */

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('order');
    }
}
