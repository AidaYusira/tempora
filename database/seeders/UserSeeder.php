<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        User::truncate(); // Hapus semua user lama
        Schema::enableForeignKeyConstraints();

        // Buat Akun Admin
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@tempora.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        // Buat Akun Siswa (Opsional, buat jaga-jaga)
        User::create([
            'name' => 'Siswa Contoh',
            'email' => 'siswa@tempora.com',
            'password' => Hash::make('siswa123'),
            'role' => 'user',
        ]);
    }
}