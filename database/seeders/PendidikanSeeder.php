<?php

namespace Database\Seeders;

use App\Models\Pendidikan;
use Illuminate\Database\Seeder;

class PendidikanSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            'SD',
            'SMP',
            'SMA',
            'SMK',
            'MA',
            'D1',
            'D2',
            'D3',
            'D4',
            'S1',
            'S2',
            'S3',
        ];

        foreach ($data as $nama) {
            Pendidikan::firstOrCreate(
                ['nama' => $nama],
                ['status' => true]
            );
        }
    }
}