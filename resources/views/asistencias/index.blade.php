@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row">
        <div class="col-12">
            <div class="card-modern">
                <div class="card-header-modern d-flex justify-content-between align-items-center">
                    <div>
                        <i class="fas fa-clipboard-list me-2"></i> 
                        <strong>📋 Registros de Asistencia</strong>
                    </div>
                    <div>
                        <a href="{{ route('home') }}" class="btn btn-modern btn-modern-secondary btn-sm">
                            <i class="fas fa-arrow-left me-1"></i> Volver
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <!-- Filtros -->
                    <form method="GET" class="mb-4">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label class="text-white small mb-1">Fecha Inicio</label>
                                <input type="date" name="fecha_inicio" class="form-control bg-secondary text-white border-secondary" value="{{ request('fecha_inicio') }}">
                            </div>
                            <div class="col-md-3">
                                <label class="text-white small mb-1">Fecha Fin</label>
                                <input type="date" name="fecha_fin" class="form-control bg-secondary text-white border-secondary" value="{{ request('fecha_fin') }}">
                            </div>
                            <div class="col-md-3">
                                <label class="text-white small mb-1">Guardia</label>
                                <select name="guardia_id" class="form-control bg-secondary text-white border-secondary">
                                    <option value="">Todos</option>
                                    @foreach($guardias as $guardia)
                                        <option value="{{ $guardia->id }}" {{ request('guardia_id') == $guardia->id ? 'selected' : '' }}>
                                            {{ $guardia->codigo_guardia }} - {{ $guardia->user->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="text-white small mb-1">&nbsp;</label>
                                <button type="submit" class="btn btn-modern btn-modern-primary w-100">
                                    <i class="fas fa-search me-1"></i> Filtrar
                                </button>
                            </div>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table class="table table-modern">
                            <thead>
                                <tr>
                                    <th>Guardia</th>
                                    <th>Código</th>
                                    <th>Fecha/Hora</th>
                                    <th>Tipo</th>
                                    <th>Ubicación</th>
                                    <th>¿Dentro de Zona?</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($registros as $registro)
                                <tr>
                                    <td>{{ $registro->guardia->user->name ?? 'N/A' }}</td>
                                    <td><span class="badge-primary">{{ $registro->guardia->codigo_guardia ?? 'N/A' }}</span></td>
                                    <td><i class="far fa-calendar-alt me-1"></i> {{ \Carbon\Carbon::parse($registro->fecha_hora)->format('d/m/Y H:i:s') }}</td>
                                    <td>
                                        @if($registro->tipo == 'entrada')
                                            <span class="badge-success"><i class="fas fa-sign-in-alt me-1"></i> Entrada</span>
                                        @else
                                            <span class="badge-warning"><i class="fas fa-sign-out-alt me-1"></i> Salida</span>
                                        @endif
                                    </td>
                                    <td><small>{{ number_format($registro->latitud, 6) }}, {{ number_format($registro->longitud, 6) }}</small></td>
                                    <td>
                                        @if($registro->dentro_zona)
                                            <span class="badge-success"><i class="fas fa-check-circle me-1"></i> Sí</span>
                                        @else
                                            <span class="badge-danger"><i class="fas fa-exclamation-triangle me-1"></i> No</span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">
                                        <i class="fas fa-clipboard-list fa-2x mb-2 d-block"></i>
                                        No hay registros de asistencia
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $registros->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection