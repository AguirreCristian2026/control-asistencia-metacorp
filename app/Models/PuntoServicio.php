<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PuntoServicio extends Model
{
    use HasFactory;

    protected $table = 'puntos_servicio';

    protected $fillable = [
        'nombre_cliente',
        'direccion',
        'latitud',
        'longitud',
        'radio_tolerancia',
        'cantidad_guardias_total',
        'horario_atencion',
        'activo',
    ];

    protected $casts = [
        'activo' => 'boolean',
        'cantidad_guardias_total' => 'integer',
    ];

    // Relaciones
    public function asignaciones()
    {
        return $this->hasMany(AsignacionTurno::class);
    }

    // Obtener guardias activos en este punto
    public function getGuardiasActivosCountAttribute()
    {
        return $this->asignaciones()
            ->where('activo', true)
            ->count();
    }

    // Verificar si el punto tiene cupo disponible
    public function hasCupoDisponible()
    {
        return $this->guardias_activos_count < $this->cantidad_guardias_total;
    }

    // Cupos disponibles
    public function getCuposDisponiblesAttribute()
    {
        return max(0, $this->cantidad_guardias_total - $this->guardias_activos_count);
    }

    // Escopes
    public function scopeActivos($query)
    {
        return $query->where('activo', true);
    }
}