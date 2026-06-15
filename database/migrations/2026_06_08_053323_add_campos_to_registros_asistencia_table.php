<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('registros_asistencia', function (Blueprint $table) {
            if (!Schema::hasColumn('registros_asistencia', 'foto_path')) {
                $table->string('foto_path')->nullable()->after('observacion');
            }
            if (!Schema::hasColumn('registros_asistencia', 'novedades')) {
                $table->text('novedades')->nullable()->after('foto_path');
            }
            if (!Schema::hasColumn('registros_asistencia', 'direccion')) {
                $table->string('direccion')->nullable()->after('novedades');
            }
        });
    }

    public function down(): void
    {
        Schema::table('registros_asistencia', function (Blueprint $table) {
            $table->dropColumn(['foto_path', 'novedades', 'direccion']);
        });
    }
};