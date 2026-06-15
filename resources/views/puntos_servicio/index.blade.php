@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row">
        <div class="col-12">
            <div class="card-modern">
                <div class="card-header-modern d-flex justify-content-between align-items-center">
                    <div>
                        <i class="fas fa-map-marker-alt me-2"></i> 
                        <strong>📍 Puntos de Servicio</strong>
                    </div>
                    <div>
                        <button type="button" class="btn btn-modern btn-modern-primary btn-sm" data-bs-toggle="modal" data-bs-target="#createModal">
                            <i class="fas fa-plus me-1"></i> Nuevo Punto
                        </button>
                        <a href="{{ route('home') }}" class="btn btn-modern btn-modern-secondary btn-sm ms-2">
                            <i class="fas fa-arrow-left me-1"></i> Volver
                        </a>
                    </div>
                </div>

                <div class="card-body p-0">
                    @if(session('success'))
                        <div class="alert alert-success m-3">
                            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-modern">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Cliente / Ubicación</th>
                                    <th>Dirección</th>
                                    <th>Coordenadas</th>
                                    <th>Radio</th>
                                    <th>Horario Atención</th>
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($puntos as $punto)
                                <tr>
                                    <td>{{ $punto->id }}</td>
                                    <td><strong>{{ $punto->nombre_cliente }}</strong></td>
                                    <td>{{ $punto->direccion }}</td>
                                    <td><small>{{ $punto->latitud }}, {{ $punto->longitud }}</small></td>
                                    <td>{{ $punto->radio_tolerancia }} m</small></td>
                                    <td>
                                        @if($punto->horario_atencion)
                                            <span class="badge-info">{{ $punto->horario_atencion }}</span>
                                        @else
                                            <span class="text-muted">No especificado</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($punto->activo)
                                            <span class="badge-success"> Activo</span>
                                        @else
                                            <span class="badge-danger"> Inactivo</span>
                                        @endif
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editModal{{ $punto->id }}">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        @if($punto->activo)
                                            <a href="{{ route('puntos-servicio.toggle', $punto->id) }}" class="btn btn-sm btn-secondary" onclick="return confirm('¿Desactivar este punto?')">
                                                <i class="fas fa-ban"></i>
                                            </a>
                                        @else
                                            <a href="{{ route('puntos-servicio.toggle', $punto->id) }}" class="btn btn-sm btn-success" onclick="return confirm('¿Activar este punto?')">
                                                <i class="fas fa-check-circle"></i>
                                            </a>
                                        @endif
                                        <form action="{{ route('puntos-servicio.destroy', $punto->id) }}" method="POST" style="display:inline-block" onsubmit="return confirm('¿Eliminar este punto?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>

                                <!-- Modal Editar -->
                                <div class="modal fade" id="editModal{{ $punto->id }}" tabindex="-1">
                                    <div class="modal-dialog modal-dialog-centered" style="width: 500px; max-width: 95%;">
                                        <div class="modal-content bg-dark text-white">
                                            <form method="POST" action="{{ route('puntos-servicio.update', $punto->id) }}">
                                                @csrf
                                                @method('PUT')
                                                <div class="modal-header border-secondary">
                                                    <h5 class="modal-title"> Editar Punto</h5>
                                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label>Nombre del Cliente / Ubicación</label>
                                                        <input type="text" name="nombre_cliente" class="form-control bg-secondary text-white border-secondary" value="{{ $punto->nombre_cliente }}" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label>Dirección</label>
                                                        <input type="text" name="direccion" class="form-control bg-secondary text-white border-secondary" value="{{ $punto->direccion }}" required>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <label>Latitud</label>
                                                            <input type="number" step="0.0000001" name="latitud" class="form-control bg-secondary text-white border-secondary" value="{{ $punto->latitud }}" required>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label>Longitud</label>
                                                            <input type="number" step="0.0000001" name="longitud" class="form-control bg-secondary text-white border-secondary" value="{{ $punto->longitud }}" required>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="mb-3 mt-2">
                                                                <label>Radio de Tolerancia (metros)</label>
                                                                <input type="number" name="radio_tolerancia" class="form-control bg-secondary text-white border-secondary" value="{{ $punto->radio_tolerancia }}" required>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="mb-3 mt-2">
                                                                <label>Horario de Atención</label>
                                                                <input type="text" name="horario_atencion" class="form-control bg-secondary text-white border-secondary" value="{{ $punto->horario_atencion }}" placeholder="Ej: 08:00 - 20:00">
                                                            </div>
                                                        </div>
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
                                    <td colspan="8" class="text-center py-4 text-muted">
                                        <i class="fas fa-map-marker-alt fa-2x mb-2 d-block"></i>
                                        No hay puntos de servicio registrados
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

<!-- Modal Crear -->
<div class="modal fade" id="createModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered" style="width: 500px; max-width: 95%;">
        <div class="modal-content bg-dark text-white">
            <form method="POST" action="{{ route('puntos-servicio.store') }}">
                @csrf
                <div class="modal-header border-secondary">
                    <h5 class="modal-title"> Nuevo Punto de Servicio</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Nombre del Cliente / Ubicación</label>
                        <input type="text" name="nombre_cliente" class="form-control bg-secondary text-white border-secondary" required>
                    </div>
                    <div class="mb-3">
                        <label>Dirección</label>
                        <input type="text" name="direccion" class="form-control bg-secondary text-white border-secondary" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <label>Latitud</label>
                            <input type="number" step="0.0000001" name="latitud" class="form-control bg-secondary text-white border-secondary" required>
                        </div>
                        <div class="col-md-6">
                            <label>Longitud</label>
                            <input type="number" step="0.0000001" name="longitud" class="form-control bg-secondary text-white border-secondary" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3 mt-2">
                                <label>Radio de Tolerancia (metros)</label>
                                <input type="number" name="radio_tolerancia" class="form-control bg-secondary text-white border-secondary" value="100" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3 mt-2">
                                <label>Horario de Atención</label>
                                <input type="text" name="horario_atencion" class="form-control bg-secondary text-white border-secondary" placeholder="Ej: 08:00 - 20:00">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-secondary">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar Punto</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection