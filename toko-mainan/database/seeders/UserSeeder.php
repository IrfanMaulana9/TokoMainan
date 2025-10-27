<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Kosongkan tabel user terlebih dahulu
        DB::table('users')->delete();

        // Buat Akun Admin (Asep)
        User::create([
            'name' => 'Asep',
            'email' => 'admin@tokomainan.test',
            'password' => Hash::make('password'), // passwordnya adalah "password"
            'role' => 'admin',
        ]);

        // Buat Akun User Biasa
        User::create([
            'name' => 'User Biasa',
            'email' => 'user@tokomainan.test',
            'password' => Hash::make('password'), // passwordnya adalah "password"
            'role' => 'user',
        ]);
    }
}
