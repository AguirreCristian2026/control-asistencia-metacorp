<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AsignacionTurno extends Model
{
    use HasFactory;

    protected $fillable = [
        'guardia_id',
        'turno_id',
        'punto_servicio_id',
        'fecha_inicio',
        'fecha_fin',
        'activo',
    ];

    protected $casts = [
        'fecha_inicio' => 'date',
        'fecha_fin' => 'date',
        'activo' => 'boolean',
    ];

    public function guardia()
    {
        return $this->belongsTo(Guardia::class);
    }

    public function turno()
    {
        return $this->belongsTo(Turno::class);
    }

    public function puntoServicio()
    {
        return $this->belongsTo(PuntoServicio::class);
    }

    // Verificar si la asignación es válida (no excede límites)
    public function isValid()
    {
        $punto = $this->puntoServicio;
        $turno = $this->turno;
        
        // Verificar cupo del punto
        if ($punto && !$punto->hasCupoDisponible()) {
            return false;
        }
        
        // Verificar cupo del turno
        if ($turno && $turno->isCompleto()) {
            return false;
        }
        
        return true;
    }
}