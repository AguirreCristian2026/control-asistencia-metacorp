<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('turnos', function (Blueprint $table) {
            // Eliminar la columna 'nombre' si existe
            if (Schema::hasColumn('turnos', 'nombre')) {
                $table->dropColumn('nombre');
            }
            // Eliminar columnas de horario si existen
            if (Schema::hasColumn('turnos', 'hora_entrada')) {
                $table->dropColumn('hora_entrada');
            }
            if (Schema::hasColumn('turnos', 'hora_salida')) {
                $table->dropColumn('hora_salida');
            }
        });
    }

    public function down(): void
    {
        Schema::table('turnos', function (Blueprint $table) {
            $table->string('nombre')->after('id');
            $table->time('hora_entrada')->nullable();
            $table->time('hora_salida')->nullable();
        });
    }
};