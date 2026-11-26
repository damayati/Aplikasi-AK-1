<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DokumenPencariKerja extends Model
{
    protected $table = 'dokumenpencarikerja';

    protected $fillable = [
        'pencarikerjaid',
        'jenisdokumen',
        'namafile',
        'path',
    ];

    public function pencariKerja(): BelongsTo
    {
        return $this->belongsTo(
            PencariKerja::class,
            'pencarikerjaid'
        );
    }
}