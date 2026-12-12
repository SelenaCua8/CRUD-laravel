<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Support\Facades\Gate;

class PublicController extends Controller
{
    // Portada principal: Trae los posts publicados para el welcome
    public function index()
    {
        $posts = Post::publicados()
            ->with('category')
            ->latest()
            ->paginate(6);

        return view('welcome', compact('posts'));
    }

    // Detalle de una publicación con sus comentarios aprobados
    public function show(Post $post)
    {
        // si es borrador solo lo ve el autor o el admin, para el resto no existe
        if ($post->estado !== 'publicado' && !Gate::allows('verBorrador', $post)) {
            abort(404);
        }

        $post->load(['category', 'user', 'tags']);

        // usando la relacion del modelo en vez del join a mano
        $comentarios = $post->comments()
            ->where('estado', 'aprobado')
            ->with('user')
            ->latest()
            ->get();

        return view('public.detalle', compact('post', 'comentarios'));
    }

    // Listado de publicaciones filtradas por categoría
    public function categoria(Category $categoria)
    {
        $posts = $categoria->posts()
            ->publicados()
            ->latest()
            ->get();

        return view('public.categoria', compact('posts', 'categoria'));
    }
}
