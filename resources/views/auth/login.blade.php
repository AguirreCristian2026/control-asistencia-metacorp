@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center min-vh-100 align-items-center">
        <div class="col-md-8 col-lg-5">
            <div class="card-modern">
                <div class="card-header-modern text-center">
                    <i class="fas fa-shield-alt fa-3x mb-2" style="color: #3b82f6;"></i>
                    <h3 class="mb-0">METACORP S.R.L.</h3>
                    <p class="text-muted mt-1">Sistema de Control de Asistencia</p>
                </div>

                <div class="card-body p-4">
                    <!-- Selector de tipo de usuario -->
                    <div class="mb-4">
                        <label class="form-label text-white fw-bold">Seleccione su tipo de usuario</label>
                        <div class="d-flex gap-3">
                            <div class="flex-fill">
                                <input type="radio" name="tipo_usuario" id="tipo_admin" value="admin" class="btn-check" checked>
                                <label for="tipo_admin" class="btn btn-outline-primary w-100 py-3" onclick="cambiarFormulario('admin')">
                                    <i class="fas fa-user-shield fa-2x d-block mb-2"></i>
                                    Administrador
                                </label>
                            </div>
                            <div class="flex-fill">
                                <input type="radio" name="tipo_usuario" id="tipo_guardia" value="guardia" class="btn-check">
                                <label for="tipo_guardia" class="btn btn-outline-success w-100 py-3" onclick="cambiarFormulario('guardia')">
                                    <i class="fas fa-user-secret fa-2x d-block mb-2"></i>
                                    Guardia
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Formulario para Administrador -->
                    <div id="formulario_admin" class="formulario-login">
                        <h5 class="text-white mb-3"><i class="fas fa-lock me-2"></i> Acceso Administrador</h5>
                        <form method="POST" action="{{ route('login') }}">
                            @csrf
                            <input type="hidden" name="role_redirect" value="admin">
                            
                            <div class="mb-3">
                                <label class="form-label text-white">Correo Electrónico</label>
                                <input type="email" name="email" class="form-control bg-secondary text-white border-secondary @error('email') is-invalid @enderror" value="admin@metacorp.com" required autofocus>
                                @error('email')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label text-white">Contraseña</label>
                                <input type="password" name="password" class="form-control bg-secondary text-white border-secondary" value="Admin123!" required>
                            </div>

                            <div class="mb-3 form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                                <label class="form-check-label text-white" for="remember">
                                    Recordarme
                                </label>
                            </div>

                            <button type="submit" class="btn btn-modern btn-modern-primary w-100 py-2">
                                <i class="fas fa-sign-in-alt me-2"></i> Ingresar como Administrador
                            </button>
                        </form>
                    </div>

                    <!-- Formulario para Guardia -->
                    <div id="formulario_guardia" class="formulario-login" style="display: none;">
                        <h5 class="text-white mb-3"><i class="fas fa-lock me-2"></i> Acceso Guardia</h5>
                        <form method="POST" action="{{ route('login') }}">
                            @csrf
                            <input type="hidden" name="role_redirect" value="guardia">
                            
                            <div class="mb-3">
                                <label class="form-label text-white">Correo Electrónico</label>
                                <input type="email" name="email" class="form-control bg-secondary text-white border-secondary @error('email') is-invalid @enderror" value="carlos@metacorp.com" required autofocus>
                                @error('email')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label text-white">Contraseña</label>
                                <input type="password" name="password" class="form-control bg-secondary text-white border-secondary" value="Guardia123!" required>
                            </div>

                            <div class="mb-3 form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="rememberGuardia">
                                <label class="form-check-label text-white" for="rememberGuardia">
                                    Recordarme
                                </label>
                            </div>

                            <button type="submit" class="btn btn-modern btn-modern-success w-100 py-2" style="background: linear-gradient(135deg, #10b981, #059669);">
                                <i class="fas fa-sign-in-alt me-2"></i> Ingresar como Guardia
                            </button>
                        </form>
                    </div>

                    <hr class="my-4 border-secondary">
                    
                    <div class="text-center text-muted small">
                        <p>¿Problemas para acceder? Contacte al administrador del sistema</p>
                        <p class="mt-2">
                            <i class="fas fa-headset me-1"></i> Soporte: soporte@metacorp.com
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function cambiarFormulario(tipo) {
        if (tipo === 'admin') {
            document.getElementById('formulario_admin').style.display = 'block';
            document.getElementById('formulario_guardia').style.display = 'none';
            document.getElementById('tipo_admin').checked = true;
        } else {
            document.getElementById('formulario_admin').style.display = 'none';
            document.getElementById('formulario_guardia').style.display = 'block';
            document.getElementById('tipo_guardia').checked = true;
        }
    }
    
    // Inicializar con el formulario de admin visible
    cambiarFormulario('admin');
</script>

<style>
    .btn-outline-primary {
        border: 2px solid #3b82f6;
        background: transparent;
        color: #3b82f6;
        transition: all 0.3s ease;
    }
    
    .btn-outline-primary:hover {
        background: #3b82f6;
        color: white;
    }
    
    .btn-outline-success {
        border: 2px solid #10b981;
        background: transparent;
        color: #10b981;
        transition: all 0.3s ease;
    }
    
    .btn-outline-success:hover {
        background: #10b981;
        color: white;
    }
    
    .btn-check:checked + .btn-outline-primary {
        background: #3b82f6;
        color: white;
        box-shadow: 0 0 0 3px rgba(59,130,246,0.3);
    }
    
    .btn-check:checked + .btn-outline-success {
        background: #10b981;
        color: white;
        box-shadow: 0 0 0 3px rgba(16,185,129,0.3);
    }
</style>
@endsection