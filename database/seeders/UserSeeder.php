<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Usuario Administrador
        User::create([
            'name' => 'Administrador',
            'email' => 'admin@abastos.com',
            'password' => Hash::make('password123'),
            'role' => 'admin'
        ]);

        // Usuario Analista
        User::create([
            'name' => 'Analista',
            'email' => 'analista@abastos.com',
            'password' => Hash::make('password123'),
            'role' => 'analyst'
        ]);

        // Usuarios adicionales
        User::factory(3)->create();
    }
}