@extends('layouts.public')

@section('titulo', 'El Templo del Fútbol')

@section('contenido')
    <header class="hero-section text-center mb-5">
        <div class="container py-3">
            <span class="badge bg-warning text-dark fw-bold mb-2 px-3 py-2 rounded-pill text-uppercase tracking-wider">Información al Instante</span>
            <h1 class="display-4 fw-extrabold mb-3">Pasión, Crónicas y el Minuto a Minuto del Fútbol Mundial</h1>
            <p class="lead text-white-50 max-w-2xl mx-auto">Análisis tácticos, mercado de pases, resultados en vivo y todo el color de las ligas más importantes del planeta.</p>
        </div>
    </header>

    <div class="container mb-5">
        <div class="row g-4">
            
            <div class="col-lg-8">
                <h3 class="fw-bold text-dark mb-4"><i class="bi bi-newspaper text-success me-2"></i>Últimas Crónicas Publicadas</h3>
                
                <div class="row g-4">
                    @forelse($posts as $post)
                    <div class="col-md-6">
                        <div class="card card-post h-100 overflow-hidden bg-white">
                            <img src="{{ $post->imagen_src }}" class="card-img-top" style="height: 200px; object-fit: cover;" alt="Imagen Nota">
                            
                            <div class="card-body d-flex flex-column justify-content-between">
                                <div>
                                    <a href="{{ route('public.categoria', $post->category) }}" class="badge badge-futbol mb-2 text-decoration-none">{{ $post->category->nombre }}</a>
                                    <h5 class="card-title fw-bold text-dark text-line-2">{{ $post->titulo }}</h5>
                                    <p class="card-text text-muted small text-line-3">{{ Str::limit($post->contenido, 110) }}</p>
                                </div>
                                
                                <div class="mt-4 pt-3 border-top w-100 d-flex justify-content-between align-items-center">
                                    <span class="small text-muted">
                                        <i class="bi bi-calendar3 me-1"></i> {{ $post->created_at->format('d/m/Y') }}
                                    </span>
                                    <a href="{{ route('public.detalle', $post) }}" class="btn btn-sm btn-success rounded-pill px-3 fw-bold shadow-sm">
                                        Ver más <i class="bi bi-arrow-right-short ms-1"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="col-12">
                        <div class="p-5 text-center bg-white rounded-3 shadow-sm border">
                            <i class="bi bi-emoji-frown display-3 text-muted mb-3"></i>
                            <h5>No hay publicaciones disponibles en este momento</h5>
                            <p class="text-muted">Ingresá como Editor para redactar y subir la primera crónica deportiva.</p>
                        </div>
                    </div>
                    @endforelse
                </div>

                <div class="mt-4 d-flex justify-content-center">
                    {{ $posts->links() }}
                </div>
            </div>

            <div class="col-lg-4">
                <h3 class="fw-bold text-dark mb-4"><i class="bi bi-calendar-event text-danger me-2"></i>Partidos de la Semana</h3>
                
                <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
                    <div class="p-3 fixture-header text-center small tracking-wide text-uppercase">
                        <i class="bi bi-trophy text-warning me-1"></i> UEFA Champions League
                    </div>
                    <ul class="list-group list-group-flush bg-white">
                        <li class="list-group-item py-3">
                            <div class="d-flex justify-content-between align-items-center text-center">
                                <span class="fw-bold col-4 text-end">Real Madrid <i class="bi bi-shield-shaded text-primary ms-1"></i></span>
                                <span class="badge bg-danger rounded-pill px-2 py-1 col-3 small fw-bold">16:00 Hs</span>
                                <span class="fw-bold col-4 text-start"><i class="bi bi-shield-shaded text-dark me-1"></i> AC Milan</span>
                            </div>
                        </li>
                        <li class="list-group-item py-3">
                            <div class="d-flex justify-content-between align-items-center text-center">
                                <span class="fw-bold col-4 text-end">Inter <i class="bi bi-shield-shaded text-primary ms-1"></i></span>
                                <span class="badge bg-secondary rounded-pill px-2 py-1 col-3 small">Mañana</span>
                                <span class="fw-bold col-4 text-start"><i class="bi bi-shield-shaded text-danger me-1"></i> Arsenal</span>
                            </div>
                        </li>
                    </ul>

                    <div class="p-3 fixture-header text-center small tracking-wide text-uppercase border-top">
                        <i class="bi bi-flag-fill text-info me-1"></i> Eliminatorias Sudamericanas
                    </div>
                    <ul class="list-group list-group-flush bg-white">
                        <li class="list-group-item py-3">
                            <div class="d-flex justify-content-between align-items-center text-center">
                                <span class="fw-bold col-4 text-end">Argentina <i class="bi bi-star-fill text-warning ms-1"></i></span>
                                <span class="badge bg-success rounded-pill px-2 py-1 col-3 small">Jueves 20:00</span>
                                <span class="fw-bold col-4 text-start"><i class="bi bi-shield-shaded text-muted me-1"></i> Perú</span>
                            </div>
                        </li>
                        <li class="list-group-item py-3">
                            <div class="d-flex justify-content-between align-items-center text-center">
                                <span class="fw-bold col-4 text-end">Brasil <i class="bi bi-shield-shaded text-warning ms-1"></i></span>
                                <span class="badge bg-success rounded-pill px-2 py-1 col-3 small">Jueves 21:45</span>
                                <span class="fw-bold col-4 text-start"><i class="bi bi-shield-shaded text-muted me-1"></i> Uruguay</span>
                            </div>
                        </li>
                    </ul>
                </div>

                <div class="card bg-dark text-white border-0 rounded-3 shadow-sm p-4 mt-4 text-center">
                    <h5 class="fw-bold text-warning mb-2"><i class="bi bi-lightning-charge-fill"></i> ¿Querés ser redactor?</h5>
                    <p class="small text-white-50">Para registrarte como Editor mandá un mail a Blog@mundial360.com y empezá a subir tus propios análisis tácticos y crónicas de partidos directamente a la base de datos.</p>
                </div>
            </div>

        </div>
    </div>
@endsection
