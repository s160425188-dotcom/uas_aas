<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
   // database/seeders/DatabaseSeeder.php
public function run(): void
{
    // Password diambil dari .env agar tidak ter-hardcode di repo (Cryptographic Failures)
    User::create([
        'name'     => 'Administrator',
        'email'    => env('SEED_ADMIN_EMAIL', 'admin@example.com'),
        'password' => Hash::make(env('SEED_ADMIN_PASSWORD')),   // wajib diisi di .env, ganti setelah login pertama
        'role'     => 'admin',
    ]);
}
}
