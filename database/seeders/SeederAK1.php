<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class SeederAK1 extends Seeder
{
    public function run(): void
    {
        // 1. AKUN ADMIN
        DB::table('users')->updateOrInsert(
            ['email' => 'admin@ak1.test'],
            [
                'name' => 'Admin',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        // 2. AKUN PETUGAS
        DB::table('users')->updateOrInsert(
            ['email' => 'petugas@ak1.test'],
            [
                'name' => 'Petugas',
                'password' => Hash::make('petugas123'),
                'role' => 'petugas',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        // 3. DATA PENDIDIKAN
        $pendidikan = [
            'SD',
            'SMP',
            'SMA',
            'SMK',
            'D1',
            'D2',
            'D3',
            'S1',
            'S2',
            'S3',
        ];

        foreach ($pendidikan as $nama) {
            DB::table('pendidikan')->updateOrInsert(
                ['nama' => $nama],
                ['status' => true]
            );
        }

        // 4. DATA JURUSAN
        $jurusan = [
            'Rekayasa Perangkat Lunak',
            'Teknik Komputer dan Jaringan',
            'Multimedia',
            'Akuntansi',
            'Administrasi Perkantoran',
            'Teknik Kendaraan Ringan',
            'Teknik Elektronika',
        ];

        foreach ($jurusan as $nama) {
            DB::table('jurusan')->updateOrInsert(
                ['nama' => $nama],
                ['status' => true]
            );
        }

        // 5. DATA KEAHLIAN
        $keahlian = [
            'Microsoft Word',
            'Microsoft Excel',
            'Microsoft PowerPoint',
            'Desain Grafis',
            'Pemrograman Web',
            'Pengelolaan Data',
            'Administrasi Perkantoran',
        ];

        foreach ($keahlian as $nama) {
            DB::table('keahlian')->updateOrInsert(
                ['nama' => $nama],
                ['status' => true]
            );
        }

        // 6. DATA AGAMA
        $agama = [
            'Islam',
            'Kristen',
            'Katolik',
            'Hindu',
            'Buddha',
            'Konghucu',
        ];

        foreach ($agama as $nama) {
            DB::table('agama')->updateOrInsert(
                ['nama' => $nama],
                ['status' => true]
            );
        }
    }
}
