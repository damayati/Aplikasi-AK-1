<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KeahlianPencariKerja extends Model
{
    protected $table = 'keahlianpencarikerja';

    protected $fillable = [
        'pencarikerjaid',
        'keahlianid',
        'namakeahlian',
        'keterangan',
    ];

    public function pencariKerja(): BelongsTo
    {
        return $this->belongsTo(
            PencariKerja::class,
            'pencarikerjaid'
        );
    }

    public function keahlian(): BelongsTo
    {
        return $this->belongsTo(
            Keahlian::class,
            'keahlianid'
        );
    }
}