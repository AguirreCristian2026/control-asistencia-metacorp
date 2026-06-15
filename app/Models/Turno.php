<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Turno extends Model
{
    use HasFactory;

    protected $fillable = [
        'tipo',
    ];

    // Relación con guardias
    public function guardias()
    {
        return $this->belongsToMany(Guardia::class, 'asignacion_turnos')
                    ->withPivot('fecha_inicio', 'fecha_fin', 'activo', 'punto_servicio_id', 'hora_entrada_personalizada', 'hora_salida_personalizada')
                    ->withTimestamps();
    }

    // Relación para obtener el punto de servicio a través del pivote
    public function puntoServicio()
    {
        return $this->hasOneThrough(PuntoServicio::class, AsignacionTurno::class, 'turno_id', 'id', 'id', 'punto_servicio_id');
    }

    // Contar guardias activos
    public function getGuardiasActivosCountAttribute()
    {
        return $this->guardias()
            ->wherePivot('activo', true)
            ->where(function($q) {
                $q->where('fecha_fin', '>=', now())
                  ->orWhereNull('fecha_fin');
            })
            ->count();
    }

    // Lista de guardias con sus horarios
    public function getGuardiasListAttribute()
    {
        return $this->guardias()
            ->wherePivot('activo', true)
            ->with('user')
            ->get()
            ->map(function($guardia) {
                // Agregar el punto de servicio al objeto guardia
                $guardia->punto_servicio_nombre = optional($guardia->pivot->puntoServicio)->nombre_cliente ?? 'Sin puesto';
                return $guardia;
            });
    }

    // Etiqueta del tipo
    public function getTipoEtiquetaAttribute()
    {
        return match($this->tipo) {
            'diurno' => '🌞 Diurno',
            'nocturno' => '🌙 Nocturno',
            '24/7' => '🔄 24/7',
            default => $this->tipo,
        };
    }
}