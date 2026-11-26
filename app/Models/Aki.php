<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Aki extends Model
{
    protected $table = 'aki';

    protected $fillable = [
        'pencarikerjaid',
        'tanggalterbit',
        'filepdf',
    ];

    protected $casts = [
        'tanggalterbit' => 'date',
    ];

    public function pencariKerja(): BelongsTo
    {
        return $this->belongsTo(
            PencariKerja::class,
            'pencarikerjaid'
        );
    }
}