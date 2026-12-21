<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Akun Admin
        User::updateOrCreate(
            ['email' => env('SEED_ADMIN_EMAIL', 'admin@laporkampus.test')],
            [
                'name' => 'Administrator LaporKampus',
                'nim' => null, // Ganti mis. 'ADMIN001' jika kolom nim di migration NOT NULL
                'role' => 'admin',
                'password' => env('SEED_ADMIN_PASSWORD', 'GantiPasswordAdmin123!'),
            ]
        );

        // Akun Mahasiswa (untuk uji coba login)
        User::updateOrCreate(
            ['email' => env('SEED_MHS_EMAIL', 'mahasiswa@laporkampus.test')],
            [
                'name' => 'Mahasiswa Uji Coba',
                'nim' => '2300000001',
                'role' => 'mahasiswa',
                'password' => env('SEED_MHS_PASSWORD', 'GantiPasswordMhs123!'),
            ]
        );
    }
}