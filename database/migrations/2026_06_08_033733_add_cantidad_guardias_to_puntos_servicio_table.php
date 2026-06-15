<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('puntos_servicio', function (Blueprint $table) {
            // Verificar si la columna no existe antes de agregarla
            if (!Schema::hasColumn('puntos_servicio', 'cantidad_guardias_total')) {
                $table->integer('cantidad_guardias_total')->default(1)->after('radio_tolerancia');
            }
            
            if (!Schema::hasColumn('puntos_servicio', 'horario_atencion')) {
                $table->string('horario_atencion')->nullable()->after('cantidad_guardias_total');
            }
        });
    }

    public function down(): void
    {
        Schema::table('puntos_servicio', function (Blueprint $table) {
            $table->dropColumn(['cantidad_guardias_total', 'horario_atencion']);
        });
    }
};