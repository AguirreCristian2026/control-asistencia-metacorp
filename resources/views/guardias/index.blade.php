@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row">
        <div class="col-12">
            <div class="card-modern">
                <div class="card-header-modern d-flex justify-content-between align-items-center">
                    <div>
                        <i class="fas fa-users me-2"></i> 
                        <strong>👮 Gestión de Guardias</strong>
                    </div>
                    <div>
                        <a href="{{ route('guardias.create') }}" class="btn btn-modern btn-modern-primary btn-sm">
                            <i class="fas fa-plus me-1"></i> Nuevo Guardia
                        </a>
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
                                    <th>Código</th>
                                    <th>Nombre</th>
                                    <th>CI</th>
                                    <th>Email</th>
                                    <th>Teléfono</th>
                                    <th>Turno</th>
                                    <th>Puesto</th>
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($guardias as $guardia)
                                <tr>
                                    <td><span class="badge-primary">{{ $guardia->codigo_guardia }}</span></td>
                                    <td><strong>{{ $guardia->user->name }}</strong></td>
                                    <td>{{ $guardia->user->ci }}</td>
                                    <td>{{ $guardia->user->email }}</td>
                                    <td>{{ $guardia->user->telefono }}</td>
                                    <td>
                                        @if($guardia->turnoActual && $guardia->turnoActual->turno)
                                            <span class="badge-info">
                                                {{ $guardia->turnoActual->turno->nombre }}
                                                ({{ $guardia->turnoActual->turno->tipo }})
                                            </span>
                                        @else
                                            <span class="badge-warning">Sin asignar</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($guardia->turnoActual && $guardia->turnoActual->puntoServicio)
                                            <span class="badge-info">{{ $guardia->turnoActual->puntoServicio->nombre_cliente }}</span>
                                        @else
                                            <span class="text-muted">---</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($guardia->user->activo)
                                            <span class="badge-success"> Activo</span>
                                        @else
                                            <span class="badge-danger"> Inactivo</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('guardias.edit', $guardia->id) }}" class="btn btn-sm btn-warning">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('guardias.destroy', $guardia->id) }}" method="POST" style="display:inline-block" onsubmit="return confirm('¿Desactivar este guardia?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="fas fa-ban"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="9" class="text-center py-4 text-muted">
                                        <i class="fas fa-users fa-2x mb-2 d-block"></i>
                                        No hay guardias registrados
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
@endsection