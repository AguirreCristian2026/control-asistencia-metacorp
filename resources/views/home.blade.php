@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row">
        <!-- Bienvenida -->
        <div class="col-12 mb-4">
            <div class="card-modern" style="background: linear-gradient(135deg, #1e3a8a, #1e293b); border-radius: 20px;">
                <div class="card-body p-5">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h1 class="text-white mb-2">👮 ¡Bienvenido, {{ Auth::user()->name }}!</h1>
                            <p class="text-white-50 mb-0">
                                <i class="fas fa-badge me-1"></i> Rol: <strong>{{ ucfirst(Auth::user()->role) }}</strong>
                            </p>
                            @if(Auth::user()->role == 'admin')
                                <p class="text-white-50 mt-2">
                                    <i class="fas fa-chart-line me-1"></i> Panel de control - Gestión completa del sistema de asistencia
                                </p>
                            @endif
                        </div>
                        <div class="col-md-4 text-center">
                            <i class="fas fa-shield-alt" style="font-size: 80px; color: #3b82f6;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if(Auth::user()->role == 'admin')
    <!-- Tarjetas de estadísticas -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="stats-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Guardias Activos</p>
                        <h3 class="text-white mb-0">{{ \App\Models\Guardia::count() }}</h3>
                    </div>
                    <div class="dashboard-icon">
                        <i class="fas fa-users fa-2x text-primary"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="stats-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Puntos de Servicio</p>
                        <h3 class="text-white mb-0">{{ \App\Models\PuntoServicio::count() }}</h3>
                    </div>
                    <div class="dashboard-icon">
                        <i class="fas fa-map-marker-alt fa-2x text-success"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="stats-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Turnos Configurados</p>
                        <h3 class="text-white mb-0">{{ \App\Models\Turno::count() }}</h3>
                    </div>
                    <div class="dashboard-icon">
                        <i class="fas fa-clock fa-2x text-warning"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="stats-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Registros Totales</p>
                        <h3 class="text-white mb-0">{{ \App\Models\RegistroAsistencia::count() }}</h3>
                    </div>
                    <div class="dashboard-icon">
                        <i class="fas fa-clipboard-list fa-2x text-info"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Módulos de gestión -->
    <div class="row">
        <div class="col-12 mb-4">
            <h3 class="text-white mb-3"><i class="fas fa-cog me-2"></i> Panel de Gestión</h3>
        </div>
        
        <div class="col-md-3 mb-4">
            <div class="dashboard-card">
                <div class="dashboard-icon">
                    <i class="fas fa-user-shield fa-3x"></i>
                </div>
                <h5 class="text-white">Guardias</h5>
                <p class="text-muted small">Registrar, editar y eliminar personal de seguridad</p>
                <a href="{{ route('guardias.index') }}" class="btn btn-modern btn-modern-primary w-100 mt-3">
                    <i class="fas fa-arrow-right me-1"></i> Gestionar
                </a>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="dashboard-card">
                <div class="dashboard-icon">
                    <i class="fas fa-building fa-3x"></i>
                </div>
                <h5 class="text-white">Puntos de Servicio</h5>
                <p class="text-muted small">Administrar ubicaciones y coordenadas</p>
                <a href="{{ route('puntos-servicio.index') }}" class="btn btn-modern btn-modern-primary w-100 mt-3">
                    <i class="fas fa-arrow-right me-1"></i> Gestionar
                </a>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="dashboard-card">
                <div class="dashboard-icon">
                    <i class="fas fa-calendar-alt fa-3x"></i>
                </div>
                <h5 class="text-white">Turnos</h5>
                <p class="text-muted small">Configurar horarios laborales</p>
                <a href="{{ route('turnos.index') }}" class="btn btn-modern btn-modern-primary w-100 mt-3">
                    <i class="fas fa-arrow-right me-1"></i> Gestionar
                </a>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="dashboard-card">
                <div class="dashboard-icon">
                    <i class="fas fa-chart-line fa-3x"></i>
                </div>
                <h5 class="text-white">Asistencias</h5>
                <p class="text-muted small">Ver y filtrar registros de asistencia</p>
                <a href="{{ route('asistencias.index') }}" class="btn btn-modern btn-modern-primary w-100 mt-3">
                    <i class="fas fa-arrow-right me-1"></i> Ver
                </a>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection