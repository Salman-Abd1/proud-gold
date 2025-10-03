<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        Admin::create([
            'name' => 'Admin Utama',
            'email' => 'admin@proudgold.com',
            'password' => Hash::make('password'), // Ganti 'password' dengan password yang aman
        ]);
    }
}
