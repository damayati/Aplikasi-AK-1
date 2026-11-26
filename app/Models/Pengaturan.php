<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengaturan extends Model
{
    protected $table = 'pengaturan';

    protected $fillable = [
        'namainstansi',
        'namadinas',
        'alamatinstansi',
        'logo',
        'namapetugas',
        'nippetugas',
        'tandatangan',
        'stempel',
    ];
}