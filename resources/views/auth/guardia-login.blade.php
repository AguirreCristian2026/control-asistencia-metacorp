<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>METACORP - Acceso Guardia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            min-height: 100vh;
        }
        
        .card-modern {
            background: #1e293b;
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            overflow: hidden;
        }
        
        .btn-guardia {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
            border: none;
            border-radius: 50px;
            padding: 12px 30px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-guardia:hover {
            transform: translateY(-2px);
            filter: brightness(1.05);
        }
        
        .form-control {
            background-color: #0f172a !important;
            border: 1px solid #334155 !important;
            color: white !important;
        }
        
        .form-control:focus {
            border-color: #10b981 !important;
            box-shadow: 0 0 0 0.2rem rgba(16,185,129,0.25);
        }
        
        .form-label {
            color: #e2e8f0;
            font-weight: 500;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center align-items-center min-vh-100">
            <div class="col-md-6 col-lg-5">
                <div class="card-modern">
                    <div class="card-body p-4 p-lg-5 text-center">
                        <div class="mb-4">
                            <div class="bg-success rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px;">
                                <i class="fas fa-user-shield fa-2x text-white"></i>
                            </div>
                            <h2 class="text-white">METACORP</h2>
                            <p class="text-muted">Acceso exclusivo para Guardias</p>
                        </div>

                        @if(session('error'))
                            <div class="alert alert-danger">
                                <i class="fas fa-exclamation-triangle me-2"></i> {{ session('error') }}
                            </div>
                        @endif

                        @if($errors->any())
                            <div class="alert alert-danger">
                                <i class="fas fa-exclamation-triangle me-2"></i> {{ $errors->first() }}
                            </div>
                        @endif

                        <form method="POST" action="{{ route('guardia.login.submit') }}">
                            @csrf
                            
                            <div class="mb-3 text-start">
                                <label class="form-label">Correo Electrónico</label>
                                <input type="email" name="email" class="form-control" value="carlos@metacorp.com" required autofocus>
                            </div>
                            
                            <div class="mb-4 text-start">
                                <label class="form-label">Contraseña</label>
                                <input type="password" name="password" class="form-control" value="password" required>
                            </div>
                            
                            <button type="submit" class="btn-guardia w-100">
                                <i class="fas fa-sign-in-alt me-2"></i> Ingresar como Guardia
                            </button>
                        </form>
                        
                        <hr class="my-4 border-secondary">
                        
                        <div class="text-center">
                            <a href="{{ route('login') }}" class="text-decoration-none">
                                <i class="fas fa-arrow-left me-1"></i> ¿Eres Administrador? Click aquí
                            </a>
                        </div>
                    </div>
                </div>
                
                <div class="text-center mt-4">
                    <p class="text-muted small">
                        <i class="fas fa-headset me-1"></i> ¿Problemas técnicos? Contacta a soporte
                    </p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>