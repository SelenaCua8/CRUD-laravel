@extends('layouts.panel')

@section('titulo', 'Admin - Gestión de Categorías')

@section('contenido')
<div class="row g-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-3 bg-white p-4">
            <h5 class="fw-bold text-dark mb-3"><i class="bi bi-folder-plus text-danger me-2"></i>Nueva Categoría</h5>
            <form action="{{ route('admin.categorias.store') }}" method="POST">
                @csrf
                <input type="text" name="nombre" class="form-control form-control-sm mb-3" value="{{ old('nombre') }}" maxlength="100" required placeholder="Ej: Eliminatorias">
                <button type="submit" class="btn btn-danger btn-sm w-100 rounded-pill fw-bold">Crear categoría</button>
            </form>
            <p class="small text-muted mt-3 mb-0">Las categorías que tienen notas no se pueden borrar (primero hay que mover o borrar esas notas).</p>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card border-0 shadow-sm rounded-3 bg-white">
            <div class="card-header bg-white py-3 border-0">
                <h5 class="m-0 fw-bold text-dark"><i class="bi bi-tags me-2 text-danger"></i> Control de Categorías del Blog</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">ID</th>
                                <th>Nombre de la Categoría</th>
                                <th>Notas</th>
                                <th class="text-end pe-4">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($categorias as $cat)
                            <tr>
                                <td class="ps-4 fw-bold">#{{ $cat->id }}</td>
                                <td class="fw-semibold text-dark">{{ $cat->nombre }}</td>
                                <td><span class="badge bg-light text-dark border">{{ $cat->posts_count }}</span></td>
                                <td class="text-end pe-4">
                                    <form action="{{ route('admin.categorias.destroy', $cat) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Eliminar esta categoría?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger border-0 rounded-circle" {{ $cat->posts_count > 0 ? 'disabled' : '' }} title="{{ $cat->posts_count > 0 ? 'Tiene notas cargadas' : 'Eliminar' }}">
                                            <i class="bi bi-trash3-fill"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">No hay categorías en la base de datos.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
