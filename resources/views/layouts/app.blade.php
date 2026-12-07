<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Sistema de Planificación Nacional</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            margin: 0;
            background-color: #f5f7fa;
            font-family: Arial, sans-serif;
        }

        /* SIDEBAR */
        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background-color: #1f2937;
            color: white;
            padding-top: 20px;
            overflow-y: auto;
        }

        .sidebar .logo {
            padding: 0 20px 25px;
            font-size: 18px;
            font-weight: bold;
        }

        .sidebar .menu-title {
            padding: 15px 20px 8px;
            font-size: 11px;
            color: #9ca3af;
            text-transform: uppercase;
            font-weight: bold;
        }

        .sidebar a {
            display: block;
            color: #d1d5db;
            text-decoration: none;
            padding: 11px 20px;
            font-size: 14px;
        }

        .sidebar a:hover {
            background-color: #374151;
            color: white;
        }

        .sidebar i {
            margin-right: 10px;
        }

        /* CONTENIDO */
        .main-content {
            margin-left: 250px;
            min-height: 100vh;
        }

        /* BARRA SUPERIOR */
        .topbar {
            height: 65px;
            background-color: white;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 25px;
        }

        .topbar-title {
            font-size: 18px;
            font-weight: 600;
            color: #374151;
        }

        .content {
            padding: 25px;
        }

        /* BOTÓN CERRAR SESIÓN */
        .btn-logout {
            border: none;
            background: transparent;
            color: #6b7280;
        }

        .btn-logout:hover {
            color: #dc3545;
        }

        /* SUBMENÚS SIEMPRE VISIBLES */
        .sidebar .collapse {
            display: block !important;
            height: auto !important;
            visibility: visible !important;
        }

    </style>
</head>

<body>

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="logo">
            <i class="bi bi-building"></i>
            Sistema de Planificación
        </div>

        <!-- PRINCIPAL -->
        <div class="menu-title">Principal</div>

        <a href="{{ route('dashboard') }}">
            <i class="bi bi-house"></i>
            Inicio
        </a>

        <!-- ADMINISTRACIÓN -->
        <div class="menu-title">Administración</div>

        <a href="#administracion">
            <i class="bi bi-gear"></i>
            Administración
        </a>

        <div class="collapse show" id="administracion">

            <a href="{{ route('users.index') }}">
                <i class="bi bi-people"></i>
                Usuarios
            </a>

            <a href="{{ route('roles.index') }}">
                <i class="bi bi-person-badge"></i>
                Roles
            </a>

            <a href="{{ route('institucions.index') }}">
                <i class="bi bi-building"></i>
                Instituciones
            </a>

            <a href="{{ route('subsectores.index') }}">
                <i class="bi bi-diagram-3"></i>
                Subsectores
            </a>

        </div>

        <!-- PLANIFICACIÓN -->
        <div class="menu-title">Planificación</div>

        <a href="#planificacion">
            
        </a>

        <div class="collapse show" id="planificacion">
            <a href="{{ route('plans.index') }}">
                <i class="bi bi-file-earmark-text"></i>
                Planes
            </a>

            <a href="{{ route('ejes.index') }}">
                <i class="bi bi-diagram-3"></i>
                Ejes
            </a>

            <a href="{{ route('objetivo_nacionales.index') }}">
                <i class="bi bi-bullseye"></i>
                Objetivos Nacionales
            </a>

            <a href="{{ route('ods.index') }}">
                <i class="bi bi-globe"></i>
                ODS
            </a>

            

        </div>

        <!-- SEGUIMIENTO -->
        <div class="menu-title">Seguimiento</div>

        <a href="#seguimiento">
            <i class="bi bi-activity"></i>
            Seguimiento
        </a>

        <div class="collapse show" id="seguimiento">

            <a href="#">
                <i class="bi bi-check2-circle"></i>
                Validación
            </a>

            <a href="{{ route('observaciones.index') }}">
                <i class="bi bi-chat-left-text"></i>
                Observaciones
            </a>

            <a href="#">
                <i class="bi bi-bell"></i>
                Notificaciones
            </a>

        </div>

        <!-- SISTEMA -->
        <div class="menu-title">Sistema</div>

        <a href="#">
            <i class="bi bi-bar-chart"></i>
            Reportes
        </a>

        <a href="#">
            <i class="bi bi-shield-check"></i>
            Auditoría
        </a>

    </aside>

    <!-- CONTENIDO PRINCIPAL -->
    <main class="main-content">

        <!-- TOPBAR -->
        <div class="topbar">

            <div class="topbar-title">
                Sistema de Planificación Nacional
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button type="submit" class="btn-logout">
                    <i class="bi bi-box-arrow-right"></i>
                    Cerrar sesión
                </button>
            </form>

        </div>

        <!-- CONTENIDO DE CADA PANTALLA -->
        <div class="content">

            @yield('content')

        </div>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
