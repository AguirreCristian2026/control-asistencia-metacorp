<?php

namespace App\Http\Controllers;

use App\Models\RegistroAsistencia;
use App\Models\Guardia;
use Illuminate\Http\Request;

class AsistenciaController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $query = RegistroAsistencia::with('guardia.user');
        
        if ($request->has('fecha_inicio') && $request->fecha_inicio) {
            $query->whereDate('fecha_hora', '>=', $request->fecha_inicio);
        }
        
        if ($request->has('fecha_fin') && $request->fecha_fin) {
            $query->whereDate('fecha_hora', '<=', $request->fecha_fin);
        }
        
        if ($request->has('guardia_id') && $request->guardia_id) {
            $query->where('guardia_id', $request->guardia_id);
        }
        
        $registros = $query->orderBy('fecha_hora', 'desc')->paginate(50);
        $guardias = Guardia::with('user')->get();
        
        return view('asistencias.index', compact('registros', 'guardias'));
    }
}