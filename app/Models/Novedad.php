<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Novedad extends Model
{
    use HasFactory;

    protected $fillable = [
        'guardia_id',
        'tipo',
        'descripcion',
        'fecha_novedad',
        'estado',
        'archivo_adjunto',
        'respuesta_admin',
    ];

    protected $casts = [
        'fecha_novedad' => 'date',
    ];

    // Relación con Guardia
    public function guardia()
    {
        return $this->belongsTo(Guardia::class);
    }
}