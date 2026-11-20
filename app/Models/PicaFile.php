<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PicaFile extends Model
{
    use HasFactory;

    protected $table = 'pica_files';

    protected $fillable = [
        'pica_id',
        'file_path',
        'file_type',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIP
    |--------------------------------------------------------------------------
    */

    public function pica()
    {
        return $this->belongsTo(Pica::class);
    }
}
