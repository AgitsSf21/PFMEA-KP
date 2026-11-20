<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PicaDetail extends Model
{
    use HasFactory;

    protected $table = 'pica_details';

    protected $fillable = [
        'pica_id',
        'type',
        'category',
        'why1',
        'why2',
        'why3',
        'why4',
        'why5',
        'description',
        'pic',
        'pic_user_id',
        'due_date',
        'status',
        'admin_action',
        'reject_reason',
        'evidence',
    ];

    public function pica()
    {
        return $this->belongsTo(Pica::class);
    }

    public function picUser()
    {
        return $this->belongsTo(\App\Models\User::class, 'pic_user_id');
    }
}
