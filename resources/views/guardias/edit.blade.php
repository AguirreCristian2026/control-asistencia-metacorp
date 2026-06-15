@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card-modern">
                <div class="card-header-modern d-flex justify-content-between align-items-center">
                    <div>
                        <i class="fas fa-user-edit me-2"></i> 
                        <strong>✏️ Editar Guardia: {{ $guardia->codigo_guardia }}</strong>
                    </div>
                    <a href="{{ route('guardias.index') }}" class="btn btn-modern btn-modern-secondary btn-sm">
                        <i class="fas fa-arrow-left me-1"></i> Volver
                    </a>
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('guardias.update', $guardia->id) }}">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <!-- Información Personal -->
                            <div class="col-md-6">
                                <h5 class="text-white mb-3"><i class="fas fa-user me-2"></i>Datos Personales</h5>
                                
                                <div class="mb-3">
                                    <label class="form-label text-white">Nombre Completo *</label>
                                    <input type="text" name="name" class="form-control bg-secondary text-white border-secondary" value="{{ old('name', $guardia->user->name) }}" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label text-white">Email *</label>
                                    <input type="email" name="email" class="form-control bg-secondary text-white border-secondary" value="{{ old('email', $guardia->user->email) }}" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label text-white">Cédula de Identidad *</label>
                                    <input type="text" name="ci" class="form-control bg-secondary text-white border-secondary" value="{{ old('ci', $guardia->user->ci) }}" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label text-white">Teléfono *</label>
                                    <input type="text" name="telefono" class="form-control bg-secondary text-white border-secondary" value="{{ old('telefono', $guardia->user->telefono) }}" required>
                                </div>
                            </div>

                            <!-- Datos Laborales -->
                            <div class="col-md-6">
                                <h5 class="text-white mb-3"><i class="fas fa-briefcase me-2"></i>Datos Laborales</h5>
                                
                                <div class="mb-3">
                                    <label class="form-label text-white">Código de Guardia *</label>
                                    <input type="text" name="codigo_guardia" class="form-control bg-secondary text-white border-secondary" value="{{ old('codigo_guardia', $guardia->codigo_guardia) }}" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label text-white">Estado</label>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" name="activo" value="1" id="activo" {{ $guardia->user->activo ? 'checked' : '' }}>
                                        <label class="form-check-label text-white" for="activo">
                                            {{ $guardia->user->activo ? 'Activo' : 'Inactivo' }}
                                        </label>
                                    </div>
                                    <small class="text-muted">Si está inactivo, no podrá registrar asistencia</small>
                                </div>
                            </div>
                        </div>

                        <!-- Asignación Actual -->
                        @if($guardia->turnoActual)
                        <div class="row mt-3">
                            <div class="col-12">
                                <h5 class="text-white mb-3"><i class="fas fa-clock me-2"></i>Asignación Actual</h5>
                                <div class="alert alert-info bg-info text-dark">
                                    <strong>Turno:</strong> {{ $guardia->turnoActual->turno->nombre ?? 'N/A' }} 
                                    ({{ $guardia->turnoActual->turno->tipo ?? 'N/A' }})
                                    <br>
                                    <strong>Punto de Servicio:</strong> {{ $guardia->turnoActual->puntoServicio->nombre_cliente ?? 'N/A' }}<br>
                                    <strong>Desde:</strong> {{ \Carbon\Carbon::parse($guardia->turnoActual->fecha_inicio)->format('d/m/Y') }}
                                    @if($guardia->turnoActual->fecha_fin)
                                        <strong>Hasta:</strong> {{ \Carbon\Carbon::parse($guardia->turnoActual->fecha_fin)->format('d/m/Y') }}
                                    @else
                                        <strong>Hasta:</strong> Indefinido
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endif

                        <!-- Nueva Asignación -->
                        <div class="row mt-3">
                            <div class="col-12">
                                <h5 class="text-white mb-3"><i class="fas fa-exchange-alt me-2"></i>Cambiar Asignación (opcional)</h5>
                                <div class="alert alert-secondary bg-secondary text-white">
                                    <small>Complete solo si desea cambiar el turno o punto de servicio</small>
                                </div>
                            </div>
                            
                           <div class="col-md-6">
    <div class="mb-3">
        <label class="form-label text-white">Nuevo Turno</label>
        <select name="turno_id" class="form-control bg-secondary text-white border-secondary">
            <option value="">Sin cambios</option>
            @foreach($turnos as $turno)
                <option value="{{ $turno->id }}">
                    @if($turno->tipo == 'diurno')
                        🌞 Diurno ({{ \Carbon\Carbon::parse($turno->hora_entrada)->format('H:i') }} - {{ \Carbon\Carbon::parse($turno->hora_salida)->format('H:i') }})
                    @elseif($turno->tipo == 'nocturno')
                        🌙 Nocturno ({{ \Carbon\Carbon::parse($turno->hora_entrada)->format('H:i') }} - {{ \Carbon\Carbon::parse($turno->hora_salida)->format('H:i') }})
                    @elseif($turno->tipo == '24/7')
                        🔄 24/7 ({{ \Carbon\Carbon::parse($turno->hora_entrada)->format('H:i') }} - {{ \Carbon\Carbon::parse($turno->hora_salida)->format('H:i') }})
                    @endif
                </option>
            @endforeach
        </select>
    </div>
</div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label text-white">Nuevo Punto de Servicio</label>
                                    <select name="punto_servicio_id" class="form-control bg-secondary text-white border-secondary">
                                        <option value="">Sin cambios</option>
                                        @foreach($puntos as $punto)
                                            <option value="{{ $punto->id }}">{{ $punto->nombre_cliente }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="text-end mt-4">
                            <button type="submit" class="btn btn-modern btn-modern-primary px-5">
                                <i class="fas fa-save me-2"></i> Actualizar Guardia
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