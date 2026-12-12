<?php

namespace App\Http\Controllers;

use App\Models\Post;

class EspectadorController extends Controller
{
    // Panel del lector: sus ultimos comentarios y las ultimas notas
    public function dashboard()
    {
        $misComentarios = auth()->user()->comments()
            ->with('post')
            ->latest()
            ->take(5)
            ->get();

        $ultimasNotas = Post::publicados()->latest()->take(5)->get();

        return view('espectador.dashboard', compact('misComentarios', 'ultimasNotas'));
    }
}
