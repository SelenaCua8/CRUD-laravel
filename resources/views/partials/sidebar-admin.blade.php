<div class="sidebar sidebar-admin">
    <div class="text-center mb-4 px-3">
        <h4 class="fw-bold m-0 text-white">Mundial <span class="text-dark">360</span></h4>
        <span class="badge badge-admin mt-2">ADMINISTRADOR</span>
    </div>
    <hr class="text-white-50">
    <nav class="nav flex-column">
        <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}"><i class="bi bi-people"></i> Gestión Usuarios</a>
        <a class="nav-link {{ request()->routeIs('admin.posts') ? 'active' : '' }}" href="{{ route('admin.posts') }}"><i class="bi bi-newspaper"></i> Supervisar Posts</a>
        <a class="nav-link {{ request()->routeIs('admin.comentarios') ? 'active' : '' }}" href="{{ route('admin.comentarios') }}"><i class="bi bi-chat-left-text"></i> Moderar Comentarios</a>
        <a class="nav-link {{ request()->routeIs('admin.categorias') ? 'active' : '' }}" href="{{ route('admin.categorias') }}"><i class="bi bi-tags"></i> Gestión Categorías</a>
        <a class="nav-link {{ request()->routeIs('admin.reportes') ? 'active' : '' }}" href="{{ route('admin.reportes') }}"><i class="bi bi-bar-chart-line"></i> Reportes</a>
        <a class="nav-link {{ request()->routeIs('profile.edit') ? 'active' : '' }}" href="{{ route('profile.edit') }}"><i class="bi bi-person-gear"></i> Mi Perfil</a>
        <a class="nav-link" href="{{ route('public.home') }}"><i class="bi bi-arrow-left-circle"></i> Volver al Blog</a>
    </nav>
</div>
