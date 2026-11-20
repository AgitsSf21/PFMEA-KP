<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailDepartement extends Model
{
    use HasFactory;
    protected $connection = 'main_db';
    protected $table = 'detail_departements';

    protected $fillable = [
        'id',
        'code',
        'name',
        'departement_id',
        'email_director',
        'email_depthead',
        'email_spv',
        'email_members',
    ];

}
