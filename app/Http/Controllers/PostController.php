<?php

namespace App\Http\Controllers;

use App\Http\Requests\PostRequest;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;

// Todo lo del panel del Editor
class PostController extends Controller
{
    // 1. Dashboard con toda la info junta
    public function index()
    {
        // El editor ve solo lo suyo (traigo la categoria y cuento comentarios de una)
        $posts = auth()->user()->posts()
            ->with('category')
            ->withCount('comments')
            ->latest()
            ->get();

        $categorias = Category::orderBy('nombre')->get();
        $etiquetas = Tag::orderBy('nombre')->get();

        // Comentarios hechos en SUS notas, para moderarlos
        $comentarios = Comment::with(['user', 'post'])
            ->whereHas('post', fn ($q) => $q->where('user_id', auth()->id()))
            ->latest()
            ->get();

        return view('editor.dashboard', compact('posts', 'categorias', 'etiquetas', 'comentarios'));
    }

    // 2. CRUD: Guardar Publicación
    public function store(PostRequest $request)
    {
        $datos = $request->validated();

        // si no pone imagen le dejo una por defecto
        $datos['imagen_url'] = $datos['imagen_url'] ?? 'https://images.unsplash.com/photo-1508098682722-e99c43a406b2?w=500';

        // creandolo desde la relacion el user_id se completa solo
        $post = auth()->user()->posts()->create($datos);
        $post->tags()->sync($request->input('tags', []));

        return redirect()->route('editor.dashboard')->with('success', '¡Crónica publicada con éxito!');
    }

    // 3. CRUD: Muestra el formulario de edición
    public function edit(Post $post)
    {
        Gate::authorize('update', $post);

        $categorias = Category::orderBy('nombre')->get();
        $etiquetas = Tag::orderBy('nombre')->get();
        $post->load('tags');

        return view('editor.edit', compact('post', 'categorias', 'etiquetas'));
    }

    // 4. CRUD: Guarda los cambios de la edición
    public function update(PostRequest $request, Post $post)
    {
        Gate::authorize('update', $post);

        $datos = $request->validated();
        $datos['imagen_url'] = $datos['imagen_url'] ?? $post->imagen_url;

        $post->update($datos);
        $post->tags()->sync($request->input('tags', []));

        return redirect()->route('editor.dashboard')->with('success', 'Crónica actualizada correctamente.');
    }

    // 5. CRUD: Eliminar el post (antes el boton borraba un comentario con el mismo id, ya esta corregido)
    public function destroy(Post $post)
    {
        Gate::authorize('delete', $post);

        // los comentarios y las etiquetas de post_tag se van solos por el cascade de las migraciones
        $post->delete();

        return redirect()->route('editor.dashboard')->with('success', 'Publicación eliminada de la plataforma.');
    }

    // 6. Crear Categoría desde el Panel
    public function storeCategoria(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100|unique:categories,nombre',
        ], [
            'name.unique' => 'Ya existe una categoría con ese nombre.',
        ]);

        Category::create([
            'nombre' => $request->name,
            'slug' => Str::slug($request->name),
        ]);

        return redirect()->back()->with('success', '¡Categoría guardada con éxito!');
    }

    // 7. Eliminar Categoría (si tiene notas no la dejo borrar, sino el cascade se llevaba las notas)
    public function destroyCategoria(Category $category)
    {
        if ($category->posts()->exists()) {
            return redirect()->back()->with('error', 'No se puede borrar una categoría que tiene notas cargadas.');
        }

        $category->delete();

        return redirect()->back()->with('success', 'Categoría eliminada con éxito.');
    }

    // 8. Crear Etiqueta
    public function storeEtiqueta(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:50|unique:tags,nombre',
        ], [
            'name.unique' => 'Esa etiqueta ya existe.',
        ]);

        Tag::create(['nombre' => $request->name]);

        return redirect()->back()->with('success', 'Etiqueta registrada.');
    }

    // 9. Eliminar Etiqueta
    public function destroyEtiqueta(Tag $tag)
    {
        $tag->delete();

        return redirect()->back()->with('success', 'Etiqueta eliminada con éxito.');
    }

    // 10. Eliminar comentario (solo si es de una nota del editor)
    public function destroyComentario(Comment $comment)
    {
        abort_if($comment->post->user_id !== auth()->id(), 403, 'Solo podés moderar comentarios de tus notas.');

        $comment->delete();

        return redirect()->back()->with('success', 'Comentario moderado y eliminado correctamente.');
    }
}
