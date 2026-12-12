@extends('layouts.public')

@section('titulo', 'Categoría: ' . $categoria->nombre)

@section('contenido')
<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-dark"><i class="bi bi-tags text-success me-2"></i> Notas de: {{ $categoria->nombre }}</h2>
        <a href="{{ route('public.home') }}" class="btn btn-sm btn-outline-secondary rounded-pill"><i class="bi bi-house"></i> Inicio</a>
    </div>

    <div class="row g-4">
        @forelse($posts as $post)
        <div class="col-md-6">
            <div class="card card-post border-0 shadow-sm rounded-3 overflow-hidden bg-white h-100">
                @if($post->imagen_url)
                    <img src="{{ $post->imagen_src }}" class="card-img-top" style="height: 180px; object-fit: cover;" alt="{{ $post->titulo }}">
                @endif
                <div class="card-body">
                    <h4 class="fw-bold text-dark">{{ $post->titulo }}</h4>
                    <p class="text-muted small mb-3">Publicado el {{ $post->created_at->format('d/m/Y') }}</p>
                    <p class="text-muted small text-line-3">{{ Str::limit($post->contenido, 120) }}</p>

                    <a href="{{ route('public.detalle', $post) }}" class="btn btn-sm btn-success rounded-pill">Leer Artículo Completo</a>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5">
            <p class="text-muted fs-5">No hay ninguna publicación cargada bajo esta categoría todavía.</p>
        </div>
        @endforelse
    </div>
</div>
@endsection
