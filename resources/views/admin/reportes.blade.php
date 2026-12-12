@extends('layouts.panel')

@section('titulo', 'Admin - Reportes y Estadísticas')

@section('contenido')
<h4 class="fw-bold text-dark mb-4"><i class="bi bi-bar-chart-line text-danger me-2"></i> Reportes Generales del Sistema</h4>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-3 bg-white p-3 text-center">
            <h6 class="text-muted mb-1">Usuarios</h6>
            <h3 class="fw-bold m-0">{{ $totalUsuarios }}</h3>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-3 bg-white p-3 text-center">
            <h6 class="text-muted mb-1">Publicaciones</h6>
            <h3 class="fw-bold m-0">{{ $totalPosts }}</h3>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-3 bg-white p-3 text-center">
            <h6 class="text-muted mb-1">Comentarios</h6>
            <h3 class="fw-bold m-0">{{ $totalComentarios }}</h3>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm p-4 bg-white rounded-3 h-100">
            <h6 class="text-muted mb-3">Rendimiento de Publicaciones</h6>
            <div class="d-flex justify-content-between mb-2">
                <span>Notas en modo Borrador:</span>
                <span class="fw-bold text-secondary">{{ $postsBorrador }} ({{ $porcBorrador }}%)</span>
            </div>
            <div class="progress mb-3" style="height: 10px;">
                <div class="progress-bar bg-secondary" style="width: {{ $porcBorrador }}%"></div>
            </div>
            <div class="d-flex justify-content-between mb-2">
                <span>Notas Publicadas:</span>
                <span class="fw-bold text-success">{{ $postsPublicados }} ({{ $porcPublicados }}%)</span>
            </div>
            <div class="progress" style="height: 10px;">
                <div class="progress-bar bg-success" style="width: {{ $porcPublicados }}%"></div>
            </div>

            @if($notaMasComentada && $notaMasComentada->comments_count > 0)
                <hr>
                <p class="small mb-0">
                    <i class="bi bi-fire text-danger me-1"></i> Nota más comentada:
                    <a href="{{ route('public.detalle', $notaMasComentada) }}" target="_blank" class="fw-semibold">{{ $notaMasComentada->titulo }}</a>
                    ({{ $notaMasComentada->comments_count }} comentarios)
                </p>
            @endif
        </div>
    </div>

    <div class="col-md-6">
        <div class="card border-0 shadow-sm p-4 bg-white rounded-3 mb-4">
            <h6 class="text-muted mb-3">Usuarios por rol</h6>
            <ul class="list-group list-group-flush small">
                @foreach($usuariosPorRol as $rol)
                    <li class="list-group-item px-0 d-flex justify-content-between">
                        <span>{{ $rol->nombre }}</span>
                        <span class="fw-bold">{{ $rol->users_count }}</span>
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="card border-0 shadow-sm p-4 bg-white rounded-3">
            <h6 class="text-muted mb-3">Categorías con más notas</h6>
            <ul class="list-group list-group-flush small">
                @forelse($categoriasTop as $cat)
                    <li class="list-group-item px-0 d-flex justify-content-between">
                        <span>{{ $cat->nombre }}</span>
                        <span class="fw-bold">{{ $cat->posts_count }}</span>
                    </li>
                @empty
                    <li class="list-group-item px-0 text-muted">Todavía no hay categorías.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection
