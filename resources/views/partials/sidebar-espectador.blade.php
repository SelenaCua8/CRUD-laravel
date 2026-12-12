<div class="sidebar bg-secondary text-white h-100 p-3" style="min-height: 100vh;">
    <div class="text-center mb-4">
        <h4 class="fw-bold m-0 text-white">Mundial <span class="text-warning">360</span></h4>
        <span class="badge bg-light text-dark mt-2 px-3 rounded-pill">ESPECTADOR</span>
    </div>
    <hr class="border-light">
    <nav class="nav flex-column gap-2">
        <a class="nav-link {{ request()->routeIs('espectador.dashboard') ? 'text-white fw-bold active' : 'text-white-50' }}" href="{{ route('espectador.dashboard') }}"><i class="bi bi-house-door-fill me-2"></i> Mi Espacio</a>
        <a class="nav-link {{ request()->routeIs('profile.edit') ? 'text-white fw-bold active' : 'text-white-50' }}" href="{{ route('profile.edit') }}"><i class="bi bi-person-gear me-2"></i> Mi Perfil</a>
        <a class="nav-link text-white-50" href="{{ route('public.home') }}"><i class="bi bi-arrow-left-circle-fill me-2"></i> Ir al Diario</a>
    </nav>
</div>
