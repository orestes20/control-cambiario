<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Control Cambiario - Sistema de Punto de Venta</title>
    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
</head>
<body class="bg-light">
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ url('/') }}">
                Control Cambiario
            </a>
            <div class="d-flex">
                @guest
                    <a href="{{ route('login') }}" class="btn btn-outline-primary me-2">Iniciar Sesión</a>
                    <a href="{{ route('register') }}" class="btn btn-primary">Registrarse</a>
                @else
                    <a href="{{ route('dashboard') }}" class="btn btn-outline-primary">Dashboard</a>
                @endguest
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="bg-primary text-white py-5">
        <div class="container text-center">
            <h1 class="display-4 fw-bold mb-4">Control Cambiario</h1>
            <p class="lead mb-4">
                Sistema integral de punto de venta para el control de cambios y gestión de inventario en Venezuela.
            </p>
            <div class="d-flex justify-content-center gap-3">
                @guest
                    <a href="{{ route('register') }}" class="btn btn-light btn-lg">Comenzar Ahora</a>
                    <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg">Iniciar Sesión</a>
                @else
                    <a href="{{ route('dashboard') }}" class="btn btn-light btn-lg">Ir al Dashboard</a>
                @endguest
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-5 bg-white">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="h1 fw-bold text-dark mb-3">Características Principales</h2>
                <p class="lead text-muted">Todo lo que necesitas para gestionar tu negocio de manera eficiente</p>
            </div>
            <div class="row g-4">
                <!-- Gestión de Productos -->
                <div class="col-lg-3 col-md-6 text-center">
                    <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                        <svg class="text-primary" width="32" height="32" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                    </div>
                    <h3 class="h5 fw-bold text-dark mb-3">Gestión de Productos</h3>
                    <p class="text-muted">Administra tu inventario con múltiples presentaciones y control de stock en tiempo real.</p>
                </div>

                <!-- Punto de Venta -->
                <div class="col-lg-3 col-md-6 text-center">
                    <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                        <svg class="text-success" width="32" height="32" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <h3 class="h5 fw-bold text-dark mb-3">Punto de Venta</h3>
                    <p class="text-muted">Interfaz intuitiva para procesar ventas rápidamente y generar reportes detallados.</p>
                </div>

                <!-- Control de Cambios -->
                <div class="col-lg-3 col-md-6 text-center">
                    <div class="bg-warning bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                        <svg class="text-warning" width="32" height="32" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                    </div>
                    <h3 class="h5 fw-bold text-dark mb-3">Control de Cambios</h3>
                    <p class="text-muted">Monitorea las tasas de cambio del BCV y calcula precios en bolívares automáticamente.</p>
                </div>

                <!-- Alertas y Reportes -->
                <div class="col-lg-3 col-md-6 text-center">
                    <div class="bg-danger bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                        <svg class="text-danger" width="32" height="32" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>
                    <h3 class="h5 fw-bold text-dark mb-3">Alertas y Reportes</h3>
                    <p class="text-muted">Recibe notificaciones de stock bajo y genera reportes de ventas y ganancias.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="bg-dark text-white py-5">
        <div class="container text-center">
            <h2 class="h1 fw-bold mb-4">¿Listo para empezar?</h2>
            <p class="lead mb-4">Únete a miles de negocios que confían en Control Cambiario para su gestión diaria.</p>
            @guest
                <a href="{{ route('register') }}" class="btn btn-primary btn-lg">Crear Cuenta Gratis</a>
            @else
                <a href="{{ route('dashboard') }}" class="btn btn-primary btn-lg">Ir al Dashboard</a>
            @endguest
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-secondary text-white py-4">
        <div class="container text-center">
            <p class="mb-0">&copy; 2024 Control Cambiario. Todos los derechos reservados.</p>
        </div>
    </footer>
</body>
</html>
