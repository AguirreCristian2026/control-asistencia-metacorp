<?php

namespace App\Http\Controllers;

use App\Models\RegistroAsistencia;
use App\Models\Guardia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class GuardiaDashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function dashboard()
    {
        $user = Auth::user();
        $guardia = Guardia::where('user_id', $user->id)->first();
        
        // Obtener el registro de hoy (si existe)
        $registroHoy = RegistroAsistencia::where('guardia_id', $guardia->id)
            ->whereDate('fecha_hora', today())
            ->first();
        
        // Verificar si ya registró entrada hoy
        $entradaRegistrada = RegistroAsistencia::where('guardia_id', $guardia->id)
            ->whereDate('fecha_hora', today())
            ->where('tipo', 'entrada')
            ->exists();
        
        // Verificar si ya registró salida hoy
        $salidaRegistrada = RegistroAsistencia::where('guardia_id', $guardia->id)
            ->whereDate('fecha_hora', today())
            ->where('tipo', 'salida')
            ->exists();
        
        $activo = $entradaRegistrada && !$salidaRegistrada;
        
        return view('guardia.dashboard', compact('user', 'guardia', 'registroHoy', 'entradaRegistrada', 'salidaRegistrada', 'activo'));
    }

    public function registrarEntrada(Request $request)
    {
        $request->validate([
            'latitud' => 'required|numeric',
            'longitud' => 'required|numeric',
            'direccion' => 'nullable|string',
            'novedades' => 'nullable|string',
        ]);
        
        $user = Auth::user();
        $guardia = Guardia::where('user_id', $user->id)->first();
        
        // Verificar si ya registró entrada hoy
        $existe = RegistroAsistencia::where('guardia_id', $guardia->id)
            ->whereDate('fecha_hora', today())
            ->where('tipo', 'entrada')
            ->exists();
        
        if ($existe) {
            return redirect()->back()->with('error', 'Ya registraste entrada hoy');
        }
        
        // Obtener ubicación del punto de servicio asignado
        $asignacion = $guardia->turnoActual;
        $dentroZona = false;
        $observacion = '';
        
        if ($asignacion && $asignacion->puntoServicio) {
            $punto = $asignacion->puntoServicio;
            $distancia = $this->calcularDistancia(
                $request->latitud, $request->longitud,
                $punto->latitud, $punto->longitud
            );
            
            if ($distancia <= $punto->radio_tolerancia) {
                $dentroZona = true;
            } else {
                $observacion = "Marcación fuera de zona. Distancia: " . round($distancia) . "m";
            }
        }
        
        // Guardar el registro
        $registro = RegistroAsistencia::create([
            'guardia_id' => $guardia->id,
            'fecha_hora' => now(),
            'tipo' => 'entrada',
            'latitud' => $request->latitud,
            'longitud' => $request->longitud,
            'direccion' => $request->direccion,
            'novedades' => $request->novedades,
            'dentro_zona' => $dentroZona,
            'observacion' => $observacion,
        ]);
        
        // Si hay foto, guardarla
        if ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('fotos_asistencia', 'public');
            $registro->update(['foto_path' => $path]);
        }
        
        return redirect()->back()->with('success', '✅ Entrada registrada correctamente');
    }

    public function registrarSalida(Request $request)
    {
        $request->validate([
            'latitud' => 'required|numeric',
            'longitud' => 'required|numeric',
            'direccion' => 'nullable|string',
            'novedades' => 'nullable|string',
        ]);
        
        $user = Auth::user();
        $guardia = Guardia::where('user_id', $user->id)->first();
        
        // Verificar si ya registró salida hoy
        $existe = RegistroAsistencia::where('guardia_id', $guardia->id)
            ->whereDate('fecha_hora', today())
            ->where('tipo', 'salida')
            ->exists();
        
        if ($existe) {
            return redirect()->back()->with('error', 'Ya registraste salida hoy');
        }
        
        // Verificar si registró entrada primero
        $entrada = RegistroAsistencia::where('guardia_id', $guardia->id)
            ->whereDate('fecha_hora', today())
            ->where('tipo', 'entrada')
            ->first();
        
        if (!$entrada) {
            return redirect()->back()->with('error', 'Debes registrar entrada primero');
        }
        
        // Guardar el registro
        $registro = RegistroAsistencia::create([
            'guardia_id' => $guardia->id,
            'fecha_hora' => now(),
            'tipo' => 'salida',
            'latitud' => $request->latitud,
            'longitud' => $request->longitud,
            'direccion' => $request->direccion,
            'novedades' => $request->novedades,
            'dentro_zona' => true,
        ]);
        
        // Si hay foto, guardarla
        if ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('fotos_asistencia', 'public');
            $registro->update(['foto_path' => $path]);
        }
        
        return redirect()->back()->with('success', '✅ Salida registrada correctamente');
    }

    public function historial()
    {
        $user = Auth::user();
        $guardia = Guardia::where('user_id', $user->id)->first();
        
        $registros = RegistroAsistencia::where('guardia_id', $guardia->id)
            ->orderBy('fecha_hora', 'desc')
            ->paginate(20);
        
        return view('guardia.historial', compact('registros'));
    }

    private function calcularDistancia($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371000; // metros
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat/2) * sin($dLat/2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($dLon/2) * sin($dLon/2);
        $c = 2 * atan2(sqrt($a), sqrt(1-$a));
        return $earthRadius * $c;
    }
}