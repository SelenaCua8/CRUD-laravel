<div class="sidebar bg-warning text-dark h-100 p-3" style="min-height: 100vh;">
    <div class="text-center mb-4">
        <h4 class="fw-bold m-0">Mundial <span class="text-success">360</span></h4>
        <span class="badge bg-dark mt-2 px-3 rounded-pill">EDITOR</span>
    </div>
    <hr class="border-dark">
    <nav class="nav flex-column gap-2">
        <a class="nav-link text-dark {{ request()->routeIs('editor.*') ? 'fw-bold active' : '' }}" href="{{ route('editor.dashboard') }}"><i class="bi bi-speedometer2 me-2"></i> Mi Dashboard</a>
        <a class="nav-link text-dark {{ request()->routeIs('profile.edit') ? 'fw-bold active' : '' }}" href="{{ route('profile.edit') }}"><i class="bi bi-person-gear me-2"></i> Mi Perfil</a>
        <a class="nav-link text-dark" href="{{ route('public.home') }}"><i class="bi bi-arrow-left-circle-fill me-2"></i> Volver al Blog</a>
    </nav>
</div>
