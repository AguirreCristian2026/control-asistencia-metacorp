@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row">
        <div class="col-12">
            <div class="card-modern">
                <div class="card-header-modern d-flex justify-content-between align-items-center">
                    <div>
                        <i class="fas fa-clock me-2"></i> 
                        <strong>⏰ Tipos de Turno</strong>
                    </div>
                    <div>
                        <button type="button" class="btn btn-modern btn-modern-primary btn-sm" data-bs-toggle="modal" data-bs-target="#createModal">
                            <i class="fas fa-plus me-1"></i> Nuevo Turno
                        </button>
                        <a href="{{ route('home') }}" class="btn btn-modern btn-modern-secondary btn-sm ms-2">
                            <i class="fas fa-arrow-left me-1"></i> Volver
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                        </div>
                    @endif
                    
                    @if(session('error'))
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-triangle me-2"></i> {{ session('error') }}
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-modern">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Tipo de Turno</th>
                                    <th>Guardias Asignados</th>
                                    <th>Lista de Guardias</th>
                                    <th>Acciones del Turno</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($turnos as $turno)
                                <tr>
                                    <td>{{ $turno->id }}</td>
                                    <td>
                                        <span class="badge-info">{{ $turno->tipo_etiqueta }}</span>
                                    </td>
                                    <td>
                                        <span class="badge-primary">{{ $turno->guardias_activos_count }} guardias</span>
                                    </td>
                                    <td>
                                        @if($turno->guardias_activos_count > 0)
                                            <div class="table-responsive">
                                                <table class="table table-sm table-borderless mb-0">
                                                    <thead>
                                                        <tr>
                                                            <th>Guardia</th>
                                                            <th>Código</th>
                                                            <th>Puesto</th>
                                                            <th>Hora Entrada</th>
                                                            <th>Hora Salida</th>
                                                            <th>Acciones</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach($turno->guardias_list as $guardia)
                                                        <tr>
                                                            <td>
                                                                <i class="fas fa-user-shield me-1 text-primary"></i>
                                                                {{ $guardia->user->name }}
                                                            </td>
                                                            <td>{{ $guardia->codigo_guardia }}</td>
                                                            <td>
                                                                @if($guardia->pivot->punto_servicio_id)
                                                                    {{ optional($guardia->pivot->puntoServicio)->nombre_cliente ?? 'Sin puesto' }}
                                                                @else
                                                                    <span class="text-muted">Sin puesto</span>
                                                                @endif
                                                            </td>
                                                            <td>
                                                                <span class="badge-success">
                                                                    <i class="fas fa-sign-in-alt me-1"></i>
                                                                    {{ \Carbon\Carbon::parse($guardia->pivot->hora_entrada_personalizada)->format('H:i') }}
                                                                </span>
                                                            </td>
                                                            <td>
                                                                <span class="badge-danger">
                                                                    <i class="fas fa-sign-out-alt me-1"></i>
                                                                    {{ \Carbon\Carbon::parse($guardia->pivot->hora_salida_personalizada)->format('H:i') }}
                                                                </span>
                                                            </td>
                                                            <td>
                                                                <!-- Botón Editar - abre modal unificado -->
                                                                <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editHorarioModal{{ $guardia->id }}">
                                                                    <i class="fas fa-edit"></i> Editar
                                                                </button>
                                                            </td>
                                                        </tr>

                                                        <!-- MODAL UNIFICADO: Editar Tipo de Turno + Horario -->
                                                        <div class="modal fade" id="editHorarioModal{{ $guardia->id }}" tabindex="-1">
                                                            <div class="modal-dialog modal-dialog-centered" style="width: 500px; max-width: 95%;">
                                                                <div class="modal-content bg-dark text-white">
                                                                    <div class="modal-header border-secondary">
                                                                        <h5 class="modal-title">
                                                                            <i class="fas fa-user-edit me-2"></i> 
                                                                            Editar: {{ $guardia->user->name }}
                                                                        </h5>
                                                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                                    </div>
                                                                    <form method="POST" action="{{ route('guardias.actualizar-horario', $guardia->id) }}">
                                                                        @csrf
                                                                        @method('PUT')
                                                                        <div class="modal-body">
                                                                            <!-- Información del guardia (solo lectura) -->
                                                                            <div class="alert alert-secondary bg-secondary text-white mb-3">
                                                                                <small>
                                                                                    <strong>Código:</strong> {{ $guardia->codigo_guardia }}<br>
                                                                                    <strong>Puesto:</strong> {{ optional($guardia->pivot->puntoServicio)->nombre_cliente ?? 'Sin puesto' }}
                                                                                </small>
                                                                            </div>
                                                                            
                                                                            <!-- Editar Tipo de Turno (opcional) -->
                                                                            <div class="mb-3">
                                                                                <label class="form-label text-white">Tipo de Turno</label>
                                                                                <select name="tipo_turno" class="form-control bg-secondary text-white border-secondary">
    <option value="">Sin cambios</option>
    @foreach($turnos as $t)
        <option value="{{ $t->id }}" {{ $t->id == $turno->id ? 'selected' : '' }}>
            {{ $t->tipo_etiqueta }}
        </option>
    @endforeach
</select>
                                                                                <small class="text-muted">Seleccione para cambiar el tipo de turno</small>
                                                                            </div>
                                                                            
                                                                            <!-- Editar Horario -->
                                                                            <div class="row">
                                                                                <div class="col-md-6">
                                                                                    <label class="form-label text-white">Hora de Entrada</label>
                                                                                    <input type="time" name="hora_entrada" class="form-control bg-secondary text-white border-secondary" value="{{ \Carbon\Carbon::parse($guardia->pivot->hora_entrada_personalizada)->format('H:i') }}" required>
                                                                                </div>
                                                                                <div class="col-md-6">
                                                                                    <label class="form-label text-white">Hora de Salida</label>
                                                                                    <input type="time" name="hora_salida" class="form-control bg-secondary text-white border-secondary" value="{{ \Carbon\Carbon::parse($guardia->pivot->hora_salida_personalizada)->format('H:i') }}" required>
                                                                                </div>
                                                                            </div>
                                                                            
                                                                            <div class="alert alert-info mt-3 mb-0">
                                                                                <small><i class="fas fa-info-circle me-1"></i> Modifique el horario de ingreso y salida para este guardia.</small>
                                                                            </div>
                                                                        </div>
                                                                        <div class="modal-footer border-secondary">
                                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                                                            <button type="submit" class="btn btn-primary">
                                                                                <i class="fas fa-save me-1"></i> Guardar Cambios
                                                                            </button>
                                                                        </div>
                                                                    </form>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        @else
                                            <span class="text-muted">Sin guardias asignados</span>
                                        @endif
                                    </td>
                                    <td>
                                        <!-- Botón Editar Tipo de Turno (para el turno en general) -->
                                        <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#editTipoTurnoModal{{ $turno->id }}">
                                            <i class="fas fa-tag"></i> Editar Tipo
                                        </button>

                                        <!-- Botón Eliminar Turno -->
                                        <form action="{{ route('turnos.destroy', $turno->id) }}" method="POST" style="display:inline-block" onsubmit="return confirm('¿Eliminar este tipo de turno? Se desasignarán los guardias.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="fas fa-trash"></i> Eliminar
                                            </button>
                                        </form>
                                    </td>
                                </tr>

                                <!-- Modal Editar Tipo de Turno (solo el tipo) -->
                                <div class="modal fade" id="editTipoTurnoModal{{ $turno->id }}" tabindex="-1">
                                    <div class="modal-dialog modal-dialog-centered" style="width: 400px; max-width: 95%;">
                                        <div class="modal-content bg-dark text-white">
                                            <form method="POST" action="{{ route('turnos.update', $turno->id) }}">
                                                @csrf
                                                @method('PUT')
                                                <div class="modal-header border-secondary">
                                                    <h5 class="modal-title">✏️ Editar Tipo de Turno</h5>
                                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label class="form-label text-white">Tipo de Turno</label>
                                                        <select name="tipo" class="form-control bg-secondary text-white border-secondary" required>
                                                            <option value="diurno" {{ $turno->tipo == 'diurno' ? 'selected' : '' }}>🌞 Diurno</option>
                                                            <option value="nocturno" {{ $turno->tipo == 'nocturno' ? 'selected' : '' }}>🌙 Nocturno</option>
                                                            <option value="24/7" {{ $turno->tipo == '24/7' ? 'selected' : '' }}>🔄 24/7</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="modal-footer border-secondary">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                                    <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">
                                        <i class="fas fa-clock fa-2x mb-2 d-block"></i>
                                        No hay tipos de turno registrados
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Crear Tipo de Turno -->
<div class="modal fade" id="createModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered" style="width: 400px; max-width: 95%;">
        <div class="modal-content bg-dark text-white">
            <form method="POST" action="{{ route('turnos.store') }}">
                @csrf
                <div class="modal-header border-secondary">
                    <h5 class="modal-title">➕ Nuevo Tipo de Turno</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label text-white">Tipo de Turno</label>
                        <select name="tipo" class="form-control bg-secondary text-white border-secondary" required>
                            <option value="diurno">🌞 Diurno</option>
                            <option value="nocturno">🌙 Nocturno</option>
                            <option value="24/7">🔄 24/7</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-secondary">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar Turno</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection