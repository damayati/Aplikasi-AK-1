<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LaporanAki extends Model
{
    protected $table = 'laporanaki';

    protected $fillable = [
        'pencarikerjaid',
        'laporan',
        'tanggal',
        'namapetugas',
        'nippetugas',
        'tandatangan',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function pencariKerja(): BelongsTo
    {
        return $this->belongsTo(
            PencariKerja::class,
            'pencarikerjaid'
        );
    }
}