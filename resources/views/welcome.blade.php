<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Metacorp - Control de Asistencia') }}</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        body {
            font-family: 'Nunito', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .card-login {
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }
        .btn-login {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 50px;
            padding: 12px 30px;
            font-weight: bold;
        }
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center align-items-center min-vh-100">
            <div class="col-md-8">
                <div class="card card-login">
                    <div class="card-body p-5 text-center">
                        <h1 class="display-4 mb-4">🛡️ METACORP S.R.L.</h1>
                        <h2 class="h4 mb-4 text-muted">Sistema Digital de Control de Asistencia</h2>
                        <p class="lead mb-5">Gestión eficiente de guardias, turnos y registros de asistencia</p>
                        
                        @if (Route::has('login'))
                            <div class="d-flex justify-content-center gap-3">
                                @auth
                                    <a href="{{ url('/home') }}" class="btn btn-login text-white px-5 py-3">
                                        <i class="fas fa-tachometer-alt"></i> Ir al Dashboard
                                    </a>
                                @else
                                    <a href="{{ route('login') }}" class="btn btn-login text-white px-5 py-3">
                                        <i class="fas fa-sign-in-alt"></i> Iniciar Sesión
                                    </a>
                                    @if (Route::has('register'))
                                        <a href="{{ route('register') }}" class="btn btn-outline-primary px-5 py-3">
                                            <i class="fas fa-user-plus"></i> Registrarse
                                        </a>
                                    @endif
                                @endauth
                            </div>
                        @endif
                    </div>
                </div>
                
                <footer class="text-center mt-5 text-white">
                    <p>© {{ date('Y') }} METACORP S.R.L. - Todos los derechos reservados</p>
                </footer>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>