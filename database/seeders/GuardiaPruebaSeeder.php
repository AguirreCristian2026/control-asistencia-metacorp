<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Guardia;
use Illuminate\Support\Facades\Hash;

class GuardiaPruebaSeeder extends Seeder
{
    public function run()
    {
        $guardiaUser = User::create([
            'name' => 'Carlos Guardia',
            'email' => 'carlos@metacorp.com',
            'password' => Hash::make('Guardia123!'),
            'role' => 'guardia',
            'ci' => '12345678',
            'telefono' => '76543210',
            'activo' => true,
        ]);

        Guardia::create([
            'user_id' => $guardiaUser->id,
            'codigo_guardia' => 'G-002',
            'fecha_contratacion' => '2024-06-01',
        ]);
    }
}