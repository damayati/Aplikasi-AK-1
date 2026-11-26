<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PendidikanPencariKerja extends Model
{
    protected $table = 'pendidikanpencarikerja';

    protected $fillable = [
        'pencarikerjaid',
        'pendidikanid',
        'jurusanid',
        'namasekolah',
        'programstudi',
        'tahunmasuk',
        'tahunlulus',
    ];

    public function pencariKerja(): BelongsTo
    {
        return $this->belongsTo(
            PencariKerja::class,
            'pencarikerjaid'
        );
    }

    public function pendidikan(): BelongsTo
    {
        return $this->belongsTo(
            Pendidikan::class,
            'pendidikanid'
        );
    }

    public function jurusan(): BelongsTo
    {
        return $this->belongsTo(
            Jurusan::class,
            'jurusanid'
        );
    }
}