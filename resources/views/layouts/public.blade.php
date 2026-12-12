<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo', 'El Templo del Fútbol') - Mundial 360</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark navbar-futbol shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold fs-3 text-warning" href="{{ route('public.home') }}"><i class="bi bi-trophy-fill me-2"></i>MUNDIAL 360</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('public.home') ? 'active text-white' : 'text-light-50' }} fw-semibold" href="{{ route('public.home') }}">Inicio</a></li>
                    {{-- $categoriasMenu llega desde el AppServiceProvider (View::composer) para todas las vistas publicas --}}
                    @foreach($categoriasMenu as $cat)
                        <li class="nav-item">
                            <a class="nav-link text-light-50" href="{{ route('public.categoria', $cat) }}">{{ $cat->nombre }}</a>
                        </li>
                    @endforeach
                </ul>

                <div class="d-flex align-items-center gap-2">
                    @auth
                        @if(auth()->user()->esAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-danger rounded-pill px-4 fw-bold shadow-sm d-flex align-items-center gap-2">
                                <i class="bi bi-shield-lock-fill"></i> Panel Admin
                            </a>
                        @elseif(auth()->user()->esEditor())
                            <a href="{{ route('editor.dashboard') }}" class="btn btn-warning text-dark rounded-pill px-4 fw-bold shadow-sm d-flex align-items-center gap-2">
                                <i class="bi bi-pencil-square"></i> Panel Editor
                            </a>
                        @else
                            <a href="{{ route('espectador.dashboard') }}" class="btn btn-secondary rounded-pill px-4 fw-bold shadow-sm d-flex align-items-center gap-2">
                                <i class="bi bi-person-workspace"></i> Mi Espacio Lector
                            </a>
                        @endif

                        <form action="{{ route('logout') }}" method="POST" class="m-0">
                            @csrf
                            <button type="submit" class="btn btn-outline-light rounded-circle p-2 d-flex align-items-center justify-content-center"
                                    style="width: 38px; height: 38px;" title="Cerrar Sesión">
                                <i class="bi bi-box-arrow-right"></i>
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-light rounded-pill px-3 fw-semibold small">Ingresar</a>
                        <a href="{{ route('register') }}" class="btn btn-light text-success fw-bold rounded-pill px-3 small shadow-sm">Registrarse</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    @yield('contenido')

    <footer class="bg-dark text-white-50 text-center py-4 border-top border-secondary border-3">
        <p class="m-0 small">Mundial 360 &copy; {{ date('Y') }} - Producción Web | Trabajo Final</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
