<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'METACORP') }} - Control de Asistencia</title>

    <!-- Bootstrap 5 + Icons + Fonts -->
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

        /* Navbar estilo US Police */
        .navbar {
            background: #0a0f1e !important;
            border-bottom: 3px solid #3b82f6;
            box-shadow: 0 4px 20px rgba(0,0,0,0.3);
            padding: 12px 0;
        }

        .navbar-brand {
            font-weight: 800;
            font-size: 1.6rem;
            letter-spacing: 1px;
            background: linear-gradient(135deg, #fff 0%, #3b82f6 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .navbar-brand i {
            background: none;
            -webkit-text-fill-color: #3b82f6;
            margin-right: 8px;
        }

        .nav-link {
            font-weight: 500;
            transition: color 0.2s ease;
        }

        .nav-link:hover {
            color: #3b82f6 !important;
        }

        /* Dropdown estabilizado - SIN TEMBLORES */
        .dropdown-menu {
            background: #1e293b;
            border: 1px solid #334155;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            transition: none !important;
            animation: none !important;
        }

        .dropdown-item {
            color: #e2e8f0;
            transition: background 0.1s ease !important;
            border-radius: 8px;
            margin: 4px 8px;
            transform: none !important;
        }

        .dropdown-item:hover {
            background: #3b82f6;
            color: white;
            transform: none !important;
        }

        .dropdown-divider {
            border-color: #334155;
        }

        /* Tarjetas modernas */
        .card-modern {
            background: #1e293b;
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            transition: box-shadow 0.2s ease;
            overflow: hidden;
        }

        .card-modern:hover {
            transform: none;
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
        }

        .card-header-modern {
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            border-bottom: 2px solid #3b82f6;
            padding: 20px 24px;
            font-weight: 700;
            font-size: 1.2rem;
            color: white;
        }
        .btn-modern-success {
    background: linear-gradient(135deg, #10b981, #059669);
    color: white;
}

.btn-modern-success:hover {
    filter: brightness(1.05);
    transform: none;
}

        .btn-modern {
            border-radius: 50px;
            padding: 10px 24px;
            font-weight: 600;
            transition: filter 0.2s ease;
            border: none;
        }

        .btn-modern:hover {
            transform: none;
            filter: brightness(1.05);
        }

        .btn-modern-primary {
            background: linear-gradient(135deg, #3b82f6, #2563eb);
            color: white;
        }

        .btn-modern-secondary {
            background: #334155;
            color: white;
        }

        .btn-modern-secondary:hover {
            background: #475569;
        }

        /* Tabla moderna */
        .table-modern {
            background: #0f172a;
            border-radius: 16px;
            overflow: hidden;
        }

        .table-modern thead {
            background: #3b82f6;
            color: white;
        }

        .table-modern thead th {
            font-weight: 600;
            padding: 15px;
            border: none;
        }

        .table-modern tbody tr {
            transition: background 0.2s ease;
            border-bottom: 1px solid #334155;
        }

        .table-modern tbody tr:hover {
            background: #1e293b;
        }

        .table-modern td {
            padding: 12px 15px;
            color: #cbd5e1;
            vertical-align: middle;
        }

        /* Badges */
        .badge-success {
            background: #10b981;
            padding: 6px 12px;
            border-radius: 50px;
            font-weight: 500;
            color: white;
        }

        .badge-danger {
            background: #ef4444;
            padding: 6px 12px;
            border-radius: 50px;
            color: white;
        }

        .badge-warning {
            background: #f59e0b;
            padding: 6px 12px;
            border-radius: 50px;
            color: white;
        }

        .badge-info {
            background: #3b82f6;
            padding: 6px 12px;
            border-radius: 50px;
            color: white;
        }

        .badge-primary {
            background: #6366f1;
            padding: 6px 12px;
            border-radius: 50px;
            color: white;
        }

        /* Footer */
        .footer-modern {
            background: #0a0f1e;
            color: #94a3b8;
            padding: 25px 0;
            margin-top: 50px;
            border-top: 1px solid #1e293b;
            text-align: center;
        }

        /* Dashboard cards */
        .dashboard-card {
            background: linear-gradient(135deg, #1e293b, #0f172a);
            border-radius: 20px;
            padding: 24px;
            text-align: center;
            transition: box-shadow 0.2s ease;
            border: 1px solid #334155;
        }

        .dashboard-card:hover {
            transform: none;
            border-color: #3b82f6;
            box-shadow: 0 15px 35px rgba(59,130,246,0.2);
        }

        .dashboard-icon {
            font-size: 48px;
            margin-bottom: 16px;
            color: #3b82f6;
        }

        .dashboard-number {
            font-size: 32px;
            font-weight: 800;
            color: white;
        }

        .stats-card {
            background: linear-gradient(135deg, #1e293b, #0f172a);
            border-radius: 16px;
            padding: 20px;
            border-left: 4px solid #3b82f6;
        }

        /* MODAL ESTABILIZADO - SIN CAMBIOS DE TAMAÑO */
        .modal-dialog {
            transition: none !important;
            animation: none !important;
        }

        .modal-content {
            transform: scale(1) !important;
            transition: none !important;
            border: 1px solid #334155;
        }

        .modal.fade .modal-dialog {
            transform: scale(1) !important;
            transition: none !important;
        }

        /* Inputs estabilizados */
        input, select, textarea {
            font-size: 16px !important;
            transition: border-color 0.1s ease !important;
        }

        input:focus, select:focus, textarea:focus {
            transform: scale(1) !important;
            outline: none;
            box-shadow: 0 0 0 2px rgba(59,130,246,0.3);
        }

        input:hover, select:hover, textarea:hover {
            transform: none !important;
        }

        /* Prevenir zoom en móviles */
        .modal-open {
            overflow: auto !important;
            padding-right: 0 !important;
        }

        body.modal-open {
            overflow: auto !important;
        }

        /* Deshabilitar animaciones problemáticas */
        .fade {
            transition: none !important;
        }

        .collapse {
            transition: none !important;
        }
        /* ===== ARREGLAR LETRAS Y ESPACIOS ===== */

/* Aumentar tamaño de fuente general */
body, .card-body, .table, .form-control, .btn {
    font-size: 14px;
}

/* Tabla: mejor espaciado y letras claras */
.table-modern td, .table-modern th {
    padding: 12px 15px;
    vertical-align: middle;
    white-space: normal;
    word-break: normal;
}

.table-modern td {
    color: #e2e8f0 !important;
}

/* Cards: mejor contraste */
.card-modern {
    background: #1e293b;
}

.card-header-modern {
    color: white;
    font-size: 1.1rem;
}

/* Formularios: letras blancas y bien espaciadas */
.form-control, .form-select {
    background-color: #0f172a !important;
    border: 1px solid #334155;
    color: white !important;
    padding: 10px 12px;
    font-size: 14px;
}

.form-control::placeholder {
    color: #64748b;
}

.form-label {
    color: #cbd5e1;
    font-weight: 500;
    margin-bottom: 6px;
}

/* Badges con mejor visibilidad */
.badge-success, .badge-danger, .badge-warning, .badge-info, .badge-primary {
    font-size: 12px;
    padding: 5px 12px;
    font-weight: 500;
}

/* Alertas */
.alert {
    font-size: 14px;
    padding: 12px 16px;
}

/* Botones */
.btn-sm {
    padding: 5px 12px;
    font-size: 12px;
}

/* Modales */
.modal-content {
    background: #1e293b;
}

.modal-body {
    color: #e2e8f0;
}
/* ===== ARREGLAR VISIBILIDAD DE LETRAS ===== */

/* Texto general */
body, p, span, li, label, .form-label, .text-muted {
    color: #e2e8f0 !important;
}

/* Títulos */
h1, h2, h3, h4, h5, h6 {
    color: white !important;
}

/* Alertas */
.alert-info {
    background-color: #0c4e6e !important;
    color: white !important;
    border: none;
}

.alert-success {
    background-color: #0d5e3a !important;
    color: white !important;
    border: none;
}

.alert-danger {
    background-color: #7f1a1a !important;
    color: white !important;
    border: none;
}

.alert-warning {
    background-color: #92400e !important;
    color: white !important;
    border: none;
}

.alert-secondary {
    background-color: #334155 !important;
    color: #e2e8f0 !important;
    border: none;
}

/* Tablas */
.table-modern td {
    color: #e2e8f0 !important;
}

.table-modern td .text-muted {
    color: #94a3b8 !important;
}

/* Badges */
.badge-success, .badge-danger, .badge-warning, .badge-info, .badge-primary {
    color: white !important;
}

/* Links */
a:not(.btn) {
    color: #60a5fa !important;
}

a:not(.btn):hover {
    color: #93c5fd !important;
}

/* Formularios - mejorar visibilidad */
.form-control, .form-select {
    background-color: #0f172a !important;
    border: 1px solid #475569 !important;
    color: white !important;
}

.form-control:focus, .form-select:focus {
    background-color: #1e293b !important;
    border-color: #3b82f6 !important;
    color: white !important;
    box-shadow: 0 0 0 0.2rem rgba(59,130,246,0.25);
}

/* Placeholders */
.form-control::placeholder {
    color: #64748b !important;
}

/* Dropdown */
.dropdown-item {
    color: #e2e8f0 !important;
}

.dropdown-item:hover {
    color: white !important;
}
    </style>
</head>
<body>
    <div id="app">
        <nav class="navbar navbar-expand-md sticky-top">
            <div class="container">
                <a class="navbar-brand" href="{{ url('/') }}">
                    <i class="fas fa-shield-alt"></i> METACORP
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav ms-auto">
                        @guest
                            @if (Route::has('login'))
                                <li class="nav-item">
                                    <a class="nav-link text-white" href="{{ route('login') }}"><i class="fas fa-sign-in-alt me-1"></i> Acceder</a>
                                </li>
                            @endif
                        @else
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle text-white" href="#" role="button" data-bs-toggle="dropdown">
                                    <i class="fas fa-user-shield me-1"></i> {{ Auth::user()->name }}
                                </a>

                                <div class="dropdown-menu dropdown-menu-end">
                                    @if(Auth::user()->role == 'admin')
                                        <a class="dropdown-item" href="{{ route('guardias.index') }}">
                                            <i class="fas fa-users me-2"></i> Gestión de Guardias
                                        </a>
                                        <a class="dropdown-item" href="{{ route('puntos-servicio.index') }}">
                                            <i class="fas fa-map-marker-alt me-2"></i> Puntos de Servicio
                                        </a>
                                        <a class="dropdown-item" href="{{ route('turnos.index') }}">
                                            <i class="fas fa-clock me-2"></i> Turnos
                                        </a>
                                        <a class="dropdown-item" href="{{ route('asistencias.index') }}">
                                            <i class="fas fa-clipboard-list me-2"></i> Registros de Asistencia
                                        </a>
                                        <div class="dropdown-divider"></div>
                                    @endif

                                    <a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        <i class="fas fa-sign-out-alt me-2"></i> Cerrar Sesión
                                    </a>

                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>

        <main>
            @yield('content')
        </main>

        <footer class="footer-modern">
            <div class="container">
                <p class="mb-0">
                    <i class="fas fa-shield-alt me-2"></i> METACORP S.R.L. - Sistema Digital de Control de Asistencia
                    <br><small class="text-muted">© {{ date('Y') }} - Todos los derechos reservados</small>
                </p>
            </div>
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Cerrar dropdowns al abrir modal (evita conflictos)
        document.addEventListener('DOMContentLoaded', function() {
            var modals = document.querySelectorAll('.modal');
            modals.forEach(function(modal) {
                modal.addEventListener('show.bs.modal', function() {
                    var dropdowns = document.querySelectorAll('.dropdown-menu.show');
                    dropdowns.forEach(function(dropdown) {
                        var parent = dropdown.closest('.dropdown');
                        if (parent) {
                            var toggle = parent.querySelector('.dropdown-toggle');
                            if (toggle) {
                                toggle.click();
                            }
                        }
                    });
                });
            });
        });
    </script>
</body>
</html>