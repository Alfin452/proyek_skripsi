<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema; // <-- Tambahan 1: Import Schema
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // <-- Tambahan 2: Nonaktifkan pengecekan foreign key
        Schema::disableForeignKeyConstraints();

        // Hapus data user lama agar tidak duplikat setiap kali seeder dijalankan
        User::truncate();

        // <-- Tambahan 3: Aktifkan kembali pengecekan foreign key
        Schema::enableForeignKeyConstraints();

        // Buat Akun GURU
        User::create([
            'name' => 'Guru Pengampu',
            'email' => 'guru@app.com',
            'password' => Hash::make('password'), // passwordnya adalah "password"
            'role' => 'guru',
            'email_verified_at' => now(), // Langsung aktif
        ]);

        // Buat Akun SISWA
        User::create([
            'name' => 'Siswa Contoh',
            'email' => 'siswa@app.com',
            'password' => Hash::make('password'), // passwordnya adalah "password"
            'role' => 'siswa',
            'email_verified_at' => now(), // Langsung aktif
        ]);
    }
}
