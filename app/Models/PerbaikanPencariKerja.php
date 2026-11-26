<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PerbaikanPencariKerja extends Model
{
    protected $table = 'perbaikanpencarikerja';

    protected $fillable = [
        'pencarikerjaid',
        'catatan',
        'status',
        'tanggalperbaikan',
    ];

    protected $casts = [
        'tanggalperbaikan' => 'datetime',
    ];

    public function pencariKerja(): BelongsTo
    {
        return $this->belongsTo(
            PencariKerja::class,
            'pencarikerjaid'
        );
    }
}