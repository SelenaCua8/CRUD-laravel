<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'post_id' => 'required|integer|exists:posts,id',
            'contenido' => 'required|string|max:1000'
        ]);

        // solo se puede comentar en notas publicadas
        $post = Post::publicados()->findOrFail($request->post_id);

        // Aca guardo directo con estado 'aprobado', el admin y el editor en caso de que no les guste lo veran cuando puedan y si quieren lo borran
        $post->comments()->create([
            'user_id' => auth()->id(),
            'contenido' => $request->contenido,
            'estado' => 'aprobado',
        ]);

        return redirect()->back()->with('success', '¡Tu comentario fue publicado con éxito en la tribuna!');
    }
}
