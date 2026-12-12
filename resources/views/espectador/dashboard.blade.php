@extends('layouts.panel')

@section('titulo', 'Portal del Hincha - Mundial 360')

@section('contenido')
<div class="container-fluid p-0">
    <div class="p-5 mb-4 bg-light rounded-3 shadow-sm border-top border-secondary border-4">
        <div class="container-fluid py-2">
            <h1 class="display-6 fw-bold text-dark">¡Bienvenido a la Tribuna de Mundial 360, {{ auth()->user()->name }}!</h1>
            <p class="col-md-8 fs-6 text-muted">Este es tu espacio personalizado como lector. Desde la portada vas a poder debatir en las crónicas, dejar tus comentarios y vivir el minuto a minuto del Torneo.</p>
            <a href="{{ route('public.home') }}" class="btn btn-secondary btn-sm px-4 rounded-pill fw-bold">Explorar Crónicas de Hoy</a>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm p-4 bg-white rounded-3 h-100">
                <h5 class="fw-bold text-dark mb-3"><i class="bi bi-chat-right-text text-secondary me-2"></i>Mis Últimos Comentarios</h5>
                @forelse($misComentarios as $com)
                    <div class="border-bottom py-2 small">
                        <p class="mb-1 fst-italic text-secondary">"{{ Str::limit($com->contenido, 90) }}"</p>
                        <span class="text-muted">
                            en <a href="{{ route('public.detalle', $com->post) }}">{{ $com->post->titulo }}</a>
                            · {{ $com->created_at->format('d/m/Y H:i') }}
                        </span>
                    </div>
                @empty
                    <div class="alert alert-light border text-center small text-muted py-3 mb-0">
                        Todavía no comentaste ninguna nota. ¡Entrá a una crónica y dejá tu opinión!
                    </div>
                @endforelse
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-0 shadow-sm p-4 bg-white rounded-3 h-100">
                <h5 class="fw-bold text-dark mb-3"><i class="bi bi-newspaper text-secondary me-2"></i>Últimas Crónicas</h5>
                <ul class="list-group list-group-flush small">
                    @forelse($ultimasNotas as $nota)
                        <li class="list-group-item px-0">
                            <i class="bi bi-star me-2 text-warning"></i>
                            <a href="{{ route('public.detalle', $nota) }}" class="text-decoration-none text-dark">{{ $nota->titulo }}</a>
                        </li>
                    @empty
                        <li class="list-group-item px-0 text-muted">No hay notas publicadas todavía.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
