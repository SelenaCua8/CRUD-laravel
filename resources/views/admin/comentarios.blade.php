@extends('layouts.panel')

@section('titulo', 'Admin - Moderar Comentarios')

@section('contenido')
<div class="card border-0 shadow-sm rounded-3 bg-white">
    <div class="card-header bg-white py-3 border-0">
        <h5 class="m-0 fw-bold text-dark"><i class="bi bi-chat-square-dots me-2 text-danger"></i> Moderación Global de Comentarios</h5>
        <p class="text-muted m-0 small">Como Administrador tenés el control total para eliminar mensajes ofensivos de la tribuna.</p>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Comentario</th>
                        <th>Nota</th>
                        <th>Autor</th>
                        <th>Fecha</th>
                        <th class="text-end pe-4">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($comentarios as $comment)
                    <tr>
                        <td class="ps-4 text-dark fw-medium" style="max-width: 300px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                            {{ $comment->contenido }}
                        </td>
                        <td><span class="badge bg-light text-dark border">{{ Str::limit($comment->post->titulo, 35) }}</span></td>
                        <td><span class="badge bg-light text-secondary border">{{ $comment->user->name }}</span></td>
                        <td class="small text-muted">
                            {{ $comment->created_at->format('d/m/Y H:i') }}
                        </td>
                        <td class="text-end pe-4">
                            <a href="{{ route('public.detalle', $comment->post_id) }}" target="_blank" class="btn btn-sm btn-outline-primary border-0 me-1" title="Ver publicación donde se comentó">
                                <i class="bi bi-eye-fill"></i> Ver más
                            </a>

                            <form action="{{ route('admin.comentarios.destroy', $comment) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Estás seguro de que querés eliminar este comentario por infringir las normas?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger border-0 rounded-circle" title="Eliminar Comentario">
                                    <i class="bi bi-trash3-fill"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">No hay comentarios realizados en la tribuna todavía.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection