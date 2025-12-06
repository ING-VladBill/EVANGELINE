<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Crear usuario administrador
        User::create([
            'name' => 'Administrador EVANGELINE',
            'email' => 'admin@evangeline.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'status' => 'active',
        ]);

        // Crear usuario cliente de prueba
        User::create([
            'name' => 'Cliente Demo',
            'email' => 'cliente@evangeline.com',
            'password' => Hash::make('cliente123'),
            'role' => 'cliente',
            'status' => 'active',
        ]);
    }
}
