<?php

namespace App\Models;

use App\Models\Pica;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PicaEvidence extends Model
{
    use HasFactory;

    protected $table = 'pica_evidences';

    protected $fillable = [
        'pica_id',
        'file_path',
    ];

    public function pica()
    {
        return $this->belongsTo(Pica::class);
    }
}
