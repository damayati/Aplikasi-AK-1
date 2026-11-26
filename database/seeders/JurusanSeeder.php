<?php

namespace Database\Seeders;

use App\Models\Jurusan;
use Illuminate\Database\Seeder;

class JurusanSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            'Rekayasa Perangkat Lunak',
            'Teknik Komputer dan Jaringan',
            'Multimedia',
            'Akuntansi',
            'Administrasi Perkantoran',
            'Pemasaran',
            'Teknik Kendaraan Ringan',
            'Teknik Sepeda Motor',
            'Teknik Mesin',
            'Teknik Elektronika',
            'Tata Busana',
            'Tata Boga',
            'Tata Kecantikan',
            'Agribisnis',
            'Teknik Konstruksi',
            'Lainnya',
        ];

        foreach ($data as $nama) {
            Jurusan::firstOrCreate(
                ['nama' => $nama],
                ['status' => true]
            );
        }
    }
}