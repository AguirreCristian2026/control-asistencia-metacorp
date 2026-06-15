<?php

namespace App\Http\Controllers;

use App\Models\PuntoServicio;
use Illuminate\Http\Request;

class PuntoServicioController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $puntos = PuntoServicio::orderBy('activo', 'desc')->get();
        return view('puntos_servicio.index', compact('puntos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre_cliente' => 'required|string|max:255',
            'direccion' => 'required|string',
            'latitud' => 'required|numeric',
            'longitud' => 'required|numeric',
            'radio_tolerancia' => 'required|integer',
            'cantidad_guardias_total' => 'required|integer|min:1',
            'horario_atencion' => 'nullable|string',
        ]);

        PuntoServicio::create([
            'nombre_cliente' => $request->nombre_cliente,
            'direccion' => $request->direccion,
            'latitud' => $request->latitud,
            'longitud' => $request->longitud,
            'radio_tolerancia' => $request->radio_tolerancia,
            'cantidad_guardias_total' => $request->cantidad_guardias_total,
            'horario_atencion' => $request->horario_atencion,
            'activo' => true,
        ]);

        return redirect()->route('puntos-servicio.index')->with('success', 'Punto de servicio creado exitosamente');
    }

    public function update(Request $request, $id)
    {
        $punto = PuntoServicio::findOrFail($id);
        
        $request->validate([
            'nombre_cliente' => 'required|string|max:255',
            'direccion' => 'required|string',
            'latitud' => 'required|numeric',
            'longitud' => 'required|numeric',
            'radio_tolerancia' => 'required|integer',
            'cantidad_guardias_total' => 'required|integer|min:1',
            'horario_atencion' => 'nullable|string',
        ]);

        $punto->update([
            'nombre_cliente' => $request->nombre_cliente,
            'direccion' => $request->direccion,
            'latitud' => $request->latitud,
            'longitud' => $request->longitud,
            'radio_tolerancia' => $request->radio_tolerancia,
            'cantidad_guardias_total' => $request->cantidad_guardias_total,
            'horario_atencion' => $request->horario_atencion,
            'activo' => $request->has('activo'),
        ]);

        return redirect()->route('puntos-servicio.index')->with('success', 'Punto de servicio actualizado exitosamente');
    }

    public function destroy($id)
    {
        $punto = PuntoServicio::findOrFail($id);
        $punto->delete();

        return redirect()->route('puntos-servicio.index')->with('success', 'Punto de servicio eliminado exitosamente');
    }

    public function toggleActivo($id)
    {
        $punto = PuntoServicio::findOrFail($id);
        $punto->activo = !$punto->activo;
        $punto->save();
        
        $estado = $punto->activo ? 'activado' : 'desactivado';
        return redirect()->route('puntos-servicio.index')->with('success', "Punto de servicio $estado exitosamente");
    }
}