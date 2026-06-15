<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RegistroAsistencia extends Model
{
    use HasFactory;

    protected $table = 'registros_asistencia';

    protected $fillable = [
        'guardia_id',
        'fecha_hora',
        'tipo',
        'latitud',
        'longitud',
        'dentro_zona',
        'observacion',
    ];

    protected $casts = [
        'fecha_hora' => 'datetime',
        'dentro_zona' => 'boolean',
    ];

    // Relación con Guardia
    public function guardia()
    {
        return $this->belongsTo(Guardia::class);
    }
}