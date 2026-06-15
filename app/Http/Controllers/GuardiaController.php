<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Guardia;
use App\Models\AsignacionTurno;
use App\Models\Turno;
use App\Models\PuntoServicio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class GuardiaController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function actualizarHorario(Request $request, $id)
{
    $guardia = Guardia::findOrFail($id);
    
    $request->validate([
        'hora_entrada' => 'required',
        'hora_salida' => 'required',
    ]);
    
    // Actualizar la asignación activa del guardia
    $asignacion = $guardia->turnoActual;
    
    if ($asignacion) {
        // Actualizar horario
        $asignacion->update([
            'hora_entrada_personalizada' => $request->hora_entrada,
            'hora_salida_personalizada' => $request->hora_salida,
        ]);
        
        // Si también se cambió el tipo de turno
        if ($request->has('tipo_turno') && !empty($request->tipo_turno)) {
            $asignacion->update([
                'turno_id' => $request->tipo_turno
            ]);
        }
        
        return redirect()->back()->with('success', 'Horario y turno actualizados correctamente');
    }
    
    return redirect()->back()->with('error', 'No se encontró una asignación activa');
}

    public function index()
    {
        $guardias = Guardia::with('user', 'turnoActual.turno', 'turnoActual.puntoServicio')->get();
        return view('guardias.index', compact('guardias'));
    }

    public function create()
    {
        $turnos = Turno::all();
        $puntos = PuntoServicio::where('activo', true)->get();
        return view('guardias.create', compact('turnos', 'puntos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'ci' => 'required|unique:users',
            'telefono' => 'required',
            'codigo_guardia' => 'required|unique:guardias',
            'turno_id' => 'required|exists:turnos,id',
            'punto_servicio_id' => 'required|exists:puntos_servicio,id',
        ]);

        // Crear usuario
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password ?? 'Guardia123!'),
            'role' => 'guardia',
            'ci' => $request->ci,
            'telefono' => $request->telefono,
            'activo' => true,
        ]);

        // Crear guardia
        $guardia = Guardia::create([
            'user_id' => $user->id,
            'codigo_guardia' => $request->codigo_guardia,
            'fecha_contratacion' => $request->fecha_contratacion ?? now(),
        ]);

        // Asignar turno y punto de servicio
        AsignacionTurno::create([
            'guardia_id' => $guardia->id,
            'turno_id' => $request->turno_id,
            'punto_servicio_id' => $request->punto_servicio_id,
            'fecha_inicio' => now(),
            'fecha_fin' => null,
            'activo' => true,
        ]);

        return redirect()->route('guardias.index')->with('success', 'Guardia creado exitosamente');
    }

    public function edit($id)
    {
        $guardia = Guardia::with('user', 'turnoActual')->findOrFail($id);
        $turnos = Turno::all();
        $puntos = PuntoServicio::where('activo', true)->get();
        return view('guardias.edit', compact('guardia', 'turnos', 'puntos'));
    }

    public function update(Request $request, $id)
    {
        $guardia = Guardia::findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $guardia->user_id,
            'ci' => 'required|unique:users,ci,' . $guardia->user_id,
            'telefono' => 'required',
            'codigo_guardia' => 'required|unique:guardias,codigo_guardia,' . $id,
        ]);

        // Actualizar usuario
        $guardia->user->update([
            'name' => $request->name,
            'email' => $request->email,
            'ci' => $request->ci,
            'telefono' => $request->telefono,
            'activo' => $request->has('activo'),
        ]);

        // Actualizar guardia
        $guardia->update([
            'codigo_guardia' => $request->codigo_guardia,
        ]);

        // Si se enviaron nuevos datos de asignación
        if ($request->has('turno_id') && $request->has('punto_servicio_id')) {
            // Desactivar asignación actual
            if ($guardia->turnoActual) {
                $guardia->turnoActual->update(['activo' => false]);
            }
            
            // Crear nueva asignación
            AsignacionTurno::create([
                'guardia_id' => $guardia->id,
                'turno_id' => $request->turno_id,
                'punto_servicio_id' => $request->punto_servicio_id,
                'fecha_inicio' => now(),
                'fecha_fin' => null,
                'activo' => true,
            ]);
        }

        return redirect()->route('guardias.index')->with('success', 'Guardia actualizado exitosamente');
    }

    public function destroy($id)
    {
        $guardia = Guardia::findOrFail($id);
        $guardia->user->update(['activo' => false]);
        
        if ($guardia->turnoActual) {
            $guardia->turnoActual->update(['activo' => false]);
        }
        
        return redirect()->route('guardias.index')->with('success', 'Guardia desactivado exitosamente');
    }
}