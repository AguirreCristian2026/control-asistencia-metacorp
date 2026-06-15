@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row">
        <div class="col-12">
            <div class="card-modern">
                <div class="card-header-modern d-flex justify-content-between align-items-center">
                    <div>
                        <i class="fas fa-user-shield me-2"></i> 
                        <strong>Panel de Control - {{ $user->name }}</strong>
                    </div>
                    <div>
                        <span class="badge-info">
                            <i class="fas fa-id-card me-1"></i> {{ $guardia->codigo_guardia }}
                        </span>
                        <a href="{{ route('guardia.historial') }}" class="btn btn-modern btn-modern-primary btn-sm ms-2">
                            <i class="fas fa-history me-1"></i> Mi Historial
                        </a>
                        <a href="{{ route('home') }}" class="btn btn-modern btn-modern-secondary btn-sm ms-2">
                            <i class="fas fa-arrow-left me-1"></i> Salir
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

                    <!-- Estado del guardia -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="stats-card">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <p class="text-muted mb-1">Estado Actual</p>
                                        @if($activo)
                                            <h3 class="text-success mb-0"><i class="fas fa-circle me-1"></i> En Servicio</h3>
                                        @else
                                            <h3 class="text-muted mb-0"><i class="fas fa-clock me-1"></i> Fuera de Servicio</h3>
                                        @endif
                                    </div>
                                    <div class="dashboard-icon">
                                        <i class="fas fa-shield-alt fa-2x text-primary"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="stats-card">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <p class="text-muted mb-1">Registro de Hoy</p>
                                        <h3 class="text-white mb-0">
                                            @if($entradaRegistrada)
                                                ✅ Entrada: {{ $registroHoy ? \Carbon\Carbon::parse($registroHoy->fecha_hora)->format('H:i') : 'N/A' }}
                                            @else
                                                ⏳ Sin entrada registrada
                                            @endif
                                        </h3>
                                        @if($salidaRegistrada)
                                            <small class="text-success">Salida: {{ $registroHoy && $registroHoy->tipo == 'salida' ? \Carbon\Carbon::parse($registroHoy->fecha_hora)->format('H:i') : 'N/A' }}</small>
                                        @endif
                                    </div>
                                    <div class="dashboard-icon">
                                        <i class="fas fa-calendar-day fa-2x text-info"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Formularios de Entrada y Salida -->
                    <div class="row">
                        <!-- Formulario de Entrada -->
                        <div class="col-md-6">
                            <div class="card-modern">
                                <div class="card-header-modern">
                                    <i class="fas fa-sign-in-alt me-2"></i> 
                                    <strong>Registrar Entrada</strong>
                                </div>
                                <div class="card-body">
                                    <form method="POST" action="{{ route('guardia.registrar.entrada') }}" enctype="multipart/form-data">
                                        @csrf
                                        
                                        <div class="mb-3">
                                            <label class="form-label text-white">Tu Ubicación Actual</label>
                                            <input type="text" id="ubicacionEntrada" class="form-control bg-secondary text-white border-secondary" placeholder="Obteniendo ubicación..." readonly>
                                            <input type="hidden" name="latitud" id="latitudEntrada" required>
                                            <input type="hidden" name="longitud" id="longitudEntrada" required>
                                            <input type="hidden" name="direccion" id="direccionEntrada">
                                            <button type="button" class="btn btn-sm btn-info mt-2" onclick="obtenerUbicacionEntrada()">
                                                <i class="fas fa-location-dot me-1"></i> Obtener mi ubicación
                                            </button>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label class="form-label text-white">Foto (opcional)</label>
                                            <input type="file" name="foto" class="form-control bg-secondary text-white border-secondary" accept="image/*">
                                            <small class="text-muted">Puedes tomar una foto desde tu cámara</small>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label class="form-label text-white">Novedades del Día</label>
                                            <textarea name="novedades" class="form-control bg-secondary text-white border-secondary" rows="3" placeholder="Ej: Todo normal, o reportar alguna incidencia..."></textarea>
                                        </div>
                                        
                                        <button type="submit" class="btn btn-modern btn-modern-primary w-100" {{ $entradaRegistrada ? 'disabled' : '' }}>
                                            <i class="fas fa-save me-2"></i> 
                                            {{ $entradaRegistrada ? 'Entrada ya registrada' : 'Registrar Entrada' }}
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- Formulario de Salida -->
                        <div class="col-md-6">
                            <div class="card-modern">
                                <div class="card-header-modern">
                                    <i class="fas fa-sign-out-alt me-2"></i> 
                                    <strong>Registrar Salida</strong>
                                </div>
                                <div class="card-body">
                                    <form method="POST" action="{{ route('guardia.registrar.salida') }}" enctype="multipart/form-data">
                                        @csrf
                                        
                                        <div class="mb-3">
                                            <label class="form-label text-white">Tu Ubicación Actual</label>
                                            <input type="text" id="ubicacionSalida" class="form-control bg-secondary text-white border-secondary" placeholder="Obteniendo ubicación..." readonly>
                                            <input type="hidden" name="latitud" id="latitudSalida" required>
                                            <input type="hidden" name="longitud" id="longitudSalida" required>
                                            <input type="hidden" name="direccion" id="direccionSalida">
                                            <button type="button" class="btn btn-sm btn-info mt-2" onclick="obtenerUbicacionSalida()">
                                                <i class="fas fa-location-dot me-1"></i> Obtener mi ubicación
                                            </button>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label class="form-label text-white">Foto (opcional)</label>
                                            <input type="file" name="foto" class="form-control bg-secondary text-white border-secondary" accept="image/*">
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label class="form-label text-white">Novedades del Turno</label>
                                            <textarea name="novedades" class="form-control bg-secondary text-white border-secondary" rows="3" placeholder="Resumen de tu jornada, novedades..."></textarea>
                                        </div>
                                        
                                        <button type="submit" class="btn btn-modern btn-modern-danger w-100" {{ $salidaRegistrada || !$entradaRegistrada ? 'disabled' : '' }}>
                                            <i class="fas fa-save me-2"></i> 
                                            {{ $salidaRegistrada ? 'Salida ya registrada' : (!$entradaRegistrada ? 'Registra entrada primero' : 'Registrar Salida') }}
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function obtenerUbicacionEntrada() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function(position) {
                const lat = position.coords.latitude;
                const lng = position.coords.longitude;
                
                document.getElementById('latitudEntrada').value = lat;
                document.getElementById('longitudEntrada').value = lng;
                document.getElementById('ubicacionEntrada').value = `Lat: ${lat}, Lng: ${lng}`;
                
                // Obtener dirección usando API de Nominatim (OpenStreetMap)
                fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.display_name) {
                            document.getElementById('direccionEntrada').value = data.display_name;
                            document.getElementById('ubicacionEntrada').value = data.display_name;
                        }
                    });
                
                alert('Ubicación obtenida correctamente');
            }, function(error) {
                alert('Error al obtener ubicación: ' + error.message);
            });
        } else {
            alert('Tu navegador no soporta geolocalización');
        }
    }
    
    function obtenerUbicacionSalida() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function(position) {
                const lat = position.coords.latitude;
                const lng = position.coords.longitude;
                
                document.getElementById('latitudSalida').value = lat;
                document.getElementById('longitudSalida').value = lng;
                document.getElementById('ubicacionSalida').value = `Lat: ${lat}, Lng: ${lng}`;
                
                fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.display_name) {
                            document.getElementById('direccionSalida').value = data.display_name;
                            document.getElementById('ubicacionSalida').value = data.display_name;
                        }
                    });
                
                alert('Ubicación obtenida correctamente');
            }, function(error) {
                alert('Error al obtener ubicación: ' + error.message);
            });
        } else {
            alert('Tu navegador no soporta geolocalización');
        }
    }
</script>
@endsection