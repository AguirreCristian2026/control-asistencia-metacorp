@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card-modern">
                <div class="card-header-modern d-flex justify-content-between align-items-center">
                    <div>
                        <i class="fas fa-user-plus me-2"></i> 
                        <strong>➕ Registrar Nuevo Guardia</strong>
                    </div>
                    <a href="{{ route('guardias.index') }}" class="btn btn-modern btn-modern-secondary btn-sm">
                        <i class="fas fa-arrow-left me-1"></i> Volver
                    </a>
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('guardias.store') }}">
                        @csrf

                        <div class="row">
                            <!-- Información Personal -->
                            <div class="col-md-6">
                                <h5 class="text-white mb-3"><i class="fas fa-user me-2"></i>Datos Personales</h5>
                                
                                <div class="mb-3">
                                    <label class="form-label text-white">Nombre Completo *</label>
                                    <input type="text" name="name" class="form-control bg-secondary text-white border-secondary" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label text-white">Email *</label>
                                    <input type="email" name="email" class="form-control bg-secondary text-white border-secondary" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label text-white">Cédula de Identidad *</label>
                                    <input type="text" name="ci" class="form-control bg-secondary text-white border-secondary" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label text-white">Teléfono *</label>
                                    <input type="text" name="telefono" class="form-control bg-secondary text-white border-secondary" required>
                                </div>
                            </div>

                            <!-- Datos Laborales -->
                            <div class="col-md-6">
                                <h5 class="text-white mb-3"><i class="fas fa-briefcase me-2"></i>Datos Laborales</h5>
                                
                                <div class="mb-3">
                                    <label class="form-label text-white">Código de Guardia *</label>
                                    <input type="text" name="codigo_guardia" class="form-control bg-secondary text-white border-secondary" placeholder="Ej: G-001" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label text-white">Fecha de Contratación</label>
                                    <input type="date" name="fecha_contratacion" class="form-control bg-secondary text-white border-secondary">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label text-white">Contraseña</label>
                                    <input type="password" name="password" class="form-control bg-secondary text-white border-secondary" placeholder="Dejar en blanco: Guardia123!">
                                </div>
                            </div>
                        </div>

                        <!-- Asignación Laboral -->
                        <div class="row mt-3">
                            <div class="col-12">
                                <h5 class="text-white mb-3"><i class="fas fa-clock me-2"></i>Asignación Laboral</h5>
                            </div>
                            
                            <div class="col-md-4">
    <div class="mb-3">
        <label class="form-label text-white">Tipo de Turno *</label>
        <select name="turno_id" class="form-control bg-secondary text-white border-secondary" required>
            <option value="">Seleccionar tipo de turno</option>
            @foreach($turnos as $turno)
                <option value="{{ $turno->id }}">
                    @if($turno->tipo == 'diurno') 🌞 Diurno
                    @elseif($turno->tipo == 'nocturno') 🌙 Nocturno
                    @else 🔄 24/7
                    @endif
                </option>
            @endforeach
        </select>
    </div>
</div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label text-white">Punto de Servicio *</label>
                                    <select name="punto_servicio_id" class="form-control bg-secondary text-white border-secondary" required>
                                        <option value="">Seleccionar punto de servicio</option>
                                        @foreach($puntos as $punto)
                                            <option value="{{ $punto->id }}">
                                                {{ $punto->nombre_cliente }} - {{ $punto->direccion }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="text-end mt-4">
                            <button type="submit" class="btn btn-modern btn-modern-primary px-5">
                                <i class="fas fa-save me-2"></i> Registrar Guardia
                            </button>
                            <a href="{{ route('guardias.index') }}" class="btn btn-modern btn-modern-secondary ms-2 px-4">Cancelar</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection