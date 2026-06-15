<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Turno;

class TurnosSeeder extends Seeder
{
    public function run(): void
    {
        $turnos = [
            [
                'nombre' => 'Turno Mañana',
                'hora_entrada' => '06:00:00',
                'hora_salida' => '14:00:00',
            ],
            [
                'nombre' => 'Turno Tarde',
                'hora_entrada' => '14:00:00',
                'hora_salida' => '22:00:00',
            ],
            [
                'nombre' => 'Turno Noche',
                'hora_entrada' => '22:00:00',
                'hora_salida' => '06:00:00',
            ],
        ];

        foreach ($turnos as $turno) {
            Turno::create($turno);
        }
    }
}