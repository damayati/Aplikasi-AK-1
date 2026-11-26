<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VerifikasiPencariKerja extends Model
{
    protected $table = 'verifikasipencarikerja';

    protected $fillable = [
        'pencarikerjaid',
        'adminid',
        'aksi',
        'catatan',
        'tanggalverifikasi',
    ];

    protected $casts = [
        'tanggalverifikasi' => 'datetime',
    ];

    public function pencariKerja(): BelongsTo
    {
        return $this->belongsTo(
            PencariKerja::class,
            'pencarikerjaid'
        );
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'adminid'
        );
    }
}