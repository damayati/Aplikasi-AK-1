<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed aplikasi AK/I.
     */
    public function run(): void
    {
        User::updateOrCreate(
            [
                'name' => 'Admin',
            ],
            [
                'password' => Hash::make('admin12345'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            [
                'name' => 'Petugas',
            ],
            [
                
                'password' => Hash::make('petugas12345'),
                'role' => 'petugas',
            ]
        );

        $this->call([
            PendidikanSeeder::class,
            JurusanSeeder::class,
        ]);
    }
}