<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Verificar si la tabla ya existe
        if (!Schema::hasTable('asignacion_turnos')) {
            Schema::create('asignacion_turnos', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('guardia_id');
                $table->unsignedBigInteger('turno_id');
                $table->unsignedBigInteger('punto_servicio_id');
                $table->date('fecha_inicio');
                $table->date('fecha_fin')->nullable();
                $table->boolean('activo')->default(true);
                $table->timestamps();

                // Llaves foráneas
                $table->foreign('guardia_id')->references('id')->on('guardias')->onDelete('cascade');
                $table->foreign('turno_id')->references('id')->on('turnos')->onDelete('cascade');
                $table->foreign('punto_servicio_id')->references('id')->on('puntos_servicio')->onDelete('cascade');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('asignacion_turnos');
    }
};