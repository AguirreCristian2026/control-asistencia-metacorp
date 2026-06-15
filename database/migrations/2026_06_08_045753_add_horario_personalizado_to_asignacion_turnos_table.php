<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('asignacion_turnos', function (Blueprint $table) {
            if (!Schema::hasColumn('asignacion_turnos', 'hora_entrada_personalizada')) {
                $table->time('hora_entrada_personalizada')->nullable()->after('punto_servicio_id');
            }
            if (!Schema::hasColumn('asignacion_turnos', 'hora_salida_personalizada')) {
                $table->time('hora_salida_personalizada')->nullable()->after('hora_entrada_personalizada');
            }
        });
    }

    public function down(): void
    {
        Schema::table('asignacion_turnos', function (Blueprint $table) {
            $table->dropColumn(['hora_entrada_personalizada', 'hora_salida_personalizada']);
        });
    }
};