@extends('layouts.panel')

@section('titulo', 'Editor - Modificar Crónica')

@section('contenido')
<div class="container-fluid">
    <a href="{{ route('editor.dashboard') }}" class="btn btn-sm btn-outline-secondary rounded-pill mb-3"><i class="bi bi-arrow-left"></i> Cancelar y volver</a>
    <div class="card shadow-sm p-4 bg-white border-top border-warning border-4 rounded-3" style="max-width: 600px;">
        <h5 class="fw-bold text-dark mb-3"><i class="bi bi-pencil-square text-warning me-2"></i>Modificar Crónica</h5>
        
        <form action="{{ route('editor.posts.update', $post) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label small fw-semibold">Título del Artículo</label>
                <input type="text" name="titulo" class="form-control" value="{{ old('titulo', $post->titulo) }}" maxlength="255" required>
            </div>
            
            <div class="mb-3">
                <label class="form-label small fw-semibold">Categoría Relacionada</label>
                <select name="category_id" class="form-select" required>
                    @foreach($categorias as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id', $post->category_id) == $cat->id ? 'selected' : '' }}>
                            {{ $cat->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div class="mb-3">
                <label class="form-label small fw-semibold">Estado</label>
                <select name="estado" class="form-select">
                    <option value="publicado" {{ old('estado', $post->estado) == 'publicado' ? 'selected' : '' }}>Publicado</option>
                    <option value="borrador" {{ old('estado', $post->estado) == 'borrador' ? 'selected' : '' }}>Borrador</option>
                </select>
            </div>
            
            <div class="mb-3">
                <label class="form-label small fw-semibold">URL de la Imagen</label>
                <input type="text" name="imagen_url" class="form-control" value="{{ old('imagen_url', $post->imagen_url) }}">
            </div>
            
            <div class="mb-3">
                <label class="form-label small fw-semibold">Cuerpo de la Nota</label>
                <textarea name="contenido" class="form-control" rows="6" required>{{ old('contenido', $post->contenido) }}</textarea>
            </div>

            @if($etiquetas->isNotEmpty())
                @php($tagsMarcados = old('tags', $post->tags->pluck('id')->all()))
                <div class="mb-3">
                    <label class="form-label small fw-semibold d-block">Etiquetas</label>
                    @foreach($etiquetas as $tag)
                        <div class="form-check form-check-inline small">
                            <input class="form-check-input" type="checkbox" name="tags[]" value="{{ $tag->id }}" id="tag-{{ $tag->id }}" {{ in_array($tag->id, $tagsMarcados) ? 'checked' : '' }}>
                            <label class="form-check-label" for="tag-{{ $tag->id }}">#{{ $tag->nombre }}</label>
                        </div>
                    @endforeach
                </div>
            @endif
            
            <button type="submit" class="btn btn-warning fw-bold w-100 rounded-pill shadow-sm"><i class="bi bi-save me-1"></i> Guardar Cambios</button>
        </form>
    </div>
</div>
@endsection