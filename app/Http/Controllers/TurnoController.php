<?php

namespace App\Http\Controllers;

use App\Models\Turno;
use Illuminate\Http\Request;

class TurnoController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $turnos = Turno::with('guardias.user')->get();
        return view('turnos.index', compact('turnos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tipo' => 'required|in:diurno,nocturno,24/7',
        ]);

        Turno::create([
            'tipo' => $request->tipo,
        ]);

        return redirect()->route('turnos.index')->with('success', 'Tipo de turno creado exitosamente');
    }

    public function update(Request $request, $id)
    {
        $turno = Turno::findOrFail($id);
        
        $request->validate([
            'tipo' => 'required|in:diurno,nocturno,24/7',
        ]);

        $turno->update([
            'tipo' => $request->tipo,
        ]);

        return redirect()->route('turnos.index')->with('success', 'Tipo de turno actualizado exitosamente');
    }

    public function destroy($id)
    {
        $turno = Turno::findOrFail($id);
        
        // Primero eliminar las asignaciones relacionadas
        $turno->guardias()->detach();
        
        // Luego eliminar el turno
        $turno->delete();

        return redirect()->route('turnos.index')->with('success', 'Tipo de turno eliminado exitosamente');
    }
}