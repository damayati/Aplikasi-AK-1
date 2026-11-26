<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Keahlian extends Model
{
    protected $table = 'keahlian';

    protected $fillable = [
        'nama',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    public function keahlianPencariKerja(): HasMany
    {
        return $this->hasMany(KeahlianPencariKerja::class, 'keahlianid');
    }
}