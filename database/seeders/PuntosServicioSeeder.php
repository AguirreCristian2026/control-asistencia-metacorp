<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PuntoServicio;

class PuntosServicioSeeder extends Seeder
{
    public function run(): void
    {
        $puntos = [
            [
                'nombre_cliente' => 'Banco Central',
                'direccion' => 'Av. 16 de Julio, La Paz',
                'latitud' => -16.500000,
                'longitud' => -68.150000,
                'radio_tolerancia' => 100,
                'activo' => true,
            ],
            [
                'nombre_cliente' => 'Edificio Empresarial',
                'direccion' => 'Av. Arce, La Paz',
                'latitud' => -16.510000,
                'longitud' => -68.120000,
                'radio_tolerancia' => 100,
                'activo' => true,
            ],
            [
                'nombre_cliente' => 'Plaza Comercial',
                'direccion' => 'Zona Sur, La Paz',
                'latitud' => -16.520000,
                'longitud' => -68.100000,
                'radio_tolerancia' => 100,
                'activo' => true,
            ],
        ];

        foreach ($puntos as $punto) {
            PuntoServicio::create($punto);
        }
    }
}