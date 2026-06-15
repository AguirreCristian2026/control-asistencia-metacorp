<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guardia extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'codigo_guardia',
        'fecha_contratacion',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function turnoActual()
    {
        return $this->hasOne(AsignacionTurno::class)
            ->where('activo', true)
            ->where('fecha_inicio', '<=', now())
            ->where(function($q) {
                $q->where('fecha_fin', '>=', now())
                  ->orWhereNull('fecha_fin');
            })
            ->with('turno', 'puntoServicio');
    }

    public function turno()
    {
        return $this->belongsTo(Turno::class, 'turno_id');
    }

    public function puntoServicio()
    {
        return $this->belongsTo(PuntoServicio::class, 'punto_servicio_id');
    }
}