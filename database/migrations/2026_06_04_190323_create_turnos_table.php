<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('turnos', function (Blueprint $table) {
            // Agregar nuevos campos si no existen
            if (!Schema::hasColumn('turnos', 'tipo')) {
                $table->enum('tipo', ['diurno', 'nocturno', '24hrs', '12hrs', '48hrs'])->default('12hrs')->after('nombre');
            }
            if (!Schema::hasColumn('turnos', 'descripcion')) {
                $table->text('descripcion')->nullable()->after('tipo');
            }
            if (!Schema::hasColumn('turnos', 'guardias_requeridos')) {
                $table->integer('guardias_requeridos')->default(1)->after('descripcion');
            }
        });
    }

    public function down(): void
    {
        Schema::table('turnos', function (Blueprint $table) {
            $table->dropColumn(['tipo', 'descripcion', 'guardias_requeridos']);
        });
    }
};