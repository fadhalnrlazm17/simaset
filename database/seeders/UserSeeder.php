<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Akun Admin
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@sistemaset.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // 2. Akun Operator
        User::create([
            'name' => 'Operator Aset',
            'email' => 'operator@sistemaset.com',
            'password' => Hash::make('password'),
            'role' => 'operator',
        ]);

        // 3. Akun Viewer
        User::create([
            'name' => 'Pengguna Viewer',
            'email' => 'viewer@sistemaset.com',
            'password' => Hash::make('password'),
            'role' => 'viewer',
        ]);
    }
}
