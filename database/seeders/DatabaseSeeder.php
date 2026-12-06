<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Memanggil Seeder AK1 untuk data master (Pendidikan, Jurusan, Keahlian, Agama)
        $this->call([
            SeederAK1::class,
        ]);
    }
}