<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Guardia;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Crear usuario administrador
        $admin = User::create([
            'name' => 'Administrador Metacorp',
            'email' => 'admin@metacorp.com',
            'password' => Hash::make('Admin123!'),
            'role' => 'admin',
            'ci' => '10000001',
            'telefono' => '77777777',
            'activo' => true,
        ]);

        // Crear usuario guardia de ejemplo
        $guardiaUser = User::create([
            'name' => 'Juan Perez',
            'email' => 'juan.perez@metacorp.com',
            'password' => Hash::make('Guardia123!'),
            'role' => 'guardia',
            'ci' => '10000002',
            'telefono' => '77777778',
            'activo' => true,
        ]);

        // Crear el registro en la tabla guardias
        Guardia::create([
            'user_id' => $guardiaUser->id,
            'codigo_guardia' => 'G-001',
            'fecha_contratacion' => '2024-01-15',
        ]);

        // Crear usuario supervisor de ejemplo
        User::create([
            'name' => 'Carlos Supervisor',
            'email' => 'supervisor@metacorp.com',
            'password' => Hash::make('Super123!'),
            'role' => 'supervisor',
            'ci' => '10000003',
            'telefono' => '77777779',
            'activo' => true,
        ]);
    }
}