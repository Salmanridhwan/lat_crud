<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Mahasiswa;
use Illuminate\Support\Facades\Hash;

class MahasiswaUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Buat data mahasiswa terlebih dahulu
        $mahasiswa = Mahasiswa::updateOrCreate(
            ['NIM' => 'M2024001'],
            [
                'nama' => 'Mahasiswa Test',
                'email' => 'mahasiswa@example.com',
                'id_prodi' => \App\Models\Prodi::inRandomOrder()->first()->id_prodi,
                'foto' => null,
            ]
        );

        // Buat user dengan email yang sama dengan mahasiswa
        User::updateOrCreate(
            ['email' => 'mahasiswa@example.com'],
            [
                'name' => 'Mahasiswa Test',
                'password' => Hash::make('password'),
                'role' => 'mahasiswa',
            ]
        );
    }
}
