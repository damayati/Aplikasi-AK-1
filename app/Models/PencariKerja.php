<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class PencariKerja extends Model
{
    protected $table = 'pencarikerja';

    protected $fillable = [
        'nomorpendaftaran',
        'kodeakses',
        'nik',
        'namalengkap',
        'tempatlahir',
        'tanggallahir',
        'jeniskelamin',
        'statusperkawinan',
        'agama',
        'alamat',
        'desa',
        'kecamatan',
        'kabupaten',
        'provinsi',
        'nohp',
        'email',

        // Data pekerjaan
        'statuspekerjaan',
        'diterimadipenempatan',
        'tanggalpenempatan',

        // Status proses AK/I
        'status',
        'catatan',
    ];

    protected $casts = [
        'tanggallahir' => 'date',
        'tanggalpenempatan' => 'date',
    ];

    /**
     * Riwayat pendidikan pencari kerja.
     *
     * Satu pencari kerja dapat memiliki
     * lebih dari satu riwayat pendidikan.
     */
    public function pendidikan(): HasMany
    {
        return $this->hasMany(
            PendidikanPencariKerja::class,
            'pencarikerjaid'
        );
    }

    /**
     * Keahlian pencari kerja.
     *
     * Satu pencari kerja dapat memiliki
     * lebih dari satu keahlian.
     */
    public function keahlian(): HasMany
    {
        return $this->hasMany(
            KeahlianPencariKerja::class,
            'pencarikerjaid'
        );
    }

    /**
     * Dokumen pencari kerja.
     *
     * Contoh:
     * Foto, KTP, Ijazah, KK, dan dokumen lainnya.
     */
    public function dokumen(): HasMany
    {
        return $this->hasMany(
            DokumenPencariKerja::class,
            'pencarikerjaid'
        );
    }

    /**
     * Riwayat verifikasi pencari kerja.
     */
    public function verifikasi(): HasMany
    {
        return $this->hasMany(
            VerifikasiPencariKerja::class,
            'pencarikerjaid'
        );
    }

    /**
     * Riwayat perbaikan data.
     */
    public function perbaikan(): HasMany
    {
        return $this->hasMany(
            PerbaikanPencariKerja::class,
            'pencarikerjaid'
        );
    }

    /**
     * Data AK/I yang diterbitkan.
     *
     * Satu pencari kerja hanya memiliki
     * satu data AK/I.
     */
    public function aki(): HasOne
    {
        return $this->hasOne(
            Aki::class,
            'pencarikerjaid'
        );
    }

    /**
     * Laporan AK/I.
     */
    public function laporanAki(): HasMany
    {
        return $this->hasMany(
            LaporanAki::class,
            'pencarikerjaid'
        );
    }

    /**
     * Mengambil dokumen foto pencari kerja.
     */
    public function getFotoAttribute()
    {
        return $this->dokumen()
            ->where('jenisdokumen', 'foto')
            ->first();
    }
}