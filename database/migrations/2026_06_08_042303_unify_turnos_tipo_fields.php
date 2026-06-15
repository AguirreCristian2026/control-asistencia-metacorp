<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('turnos', function (Blueprint $table) {
            // Si existe tipo_jornada, eliminarlo
            if (Schema::hasColumn('turnos', 'tipo_jornada')) {
                // Primero mover los datos a 'tipo' si es necesario
                DB::statement("UPDATE turnos SET tipo = tipo_jornada WHERE tipo_jornada IS NOT NULL AND tipo = '8h'");
                $table->dropColumn('tipo_jornada');
            }
            
            // Cambiar los valores de 'tipo' para que solo tenga las opciones correctas
            // Primero convertir los valores existentes
            DB::statement("UPDATE turnos SET tipo = 'diurno' WHERE tipo = '8h' OR tipo = '12h'");
            DB::statement("UPDATE turnos SET tipo = 'nocturno' WHERE tipo = '24h'");
            DB::statement("UPDATE turnos SET tipo = '24/7' WHERE tipo = '48h'");
        });
    }

    public function down(): void
    {
        Schema::table('turnos', function (Blueprint $table) {
            $table->enum('tipo_jornada', ['diurno', 'nocturno', '24/7'])->nullable();
        });
    }
};