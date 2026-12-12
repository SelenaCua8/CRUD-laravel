<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    // 1. Dashboard principal con estadísticas de la Base de Datos
    public function dashboard()
    {
        $totalUsuarios = User::count();
        $totalPosts = Post::count();
        $totalComentarios = Comment::count();

        // Traemos los usuarios con su rol para la tabla de gestión
        $usuarios = User::with('role')->orderBy('id')->get();
        $roles = Role::orderBy('id')->get();

        return view('admin.dashboard', compact('usuarios', 'roles', 'totalUsuarios', 'totalPosts', 'totalComentarios'));
    }

    // 2. Cambiar el rol de un usuario (asi un espectador puede pasar a ser editor)
    public function cambiarRol(Request $request, User $user)
    {
        $request->validate([
            'role_id' => 'required|integer|exists:roles,id',
        ]);

        if ($user->id === auth()->id()) {
            return redirect()->back()->with('error', 'No podés cambiarte el rol a vos mismo.');
        }

        $user->update(['role_id' => $request->role_id]);

        return redirect()->back()->with('success', "Se actualizó el rol de {$user->name}.");
    }

    // 3. Eliminar un usuario
    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return redirect()->back()->with('error', 'No podés borrar tu propia cuenta.');
        }

        $user->delete();

        return redirect()->back()->with('success', 'Usuario eliminado correctamente.');
    }

    // 4. Supervisión de las Publicaciones (de todos los editores)
    public function supervisarPosts()
    {
        $posts = Post::with(['user', 'category'])
            ->withCount('comments')
            ->latest()
            ->get();

        return view('admin.posts', compact('posts'));
    }

    // 5. Eliminar una publicación desde el rol de Administrador
    public function destroyPost(Post $post)
    {
        $post->delete();

        return redirect()->back()->with('success', 'La crónica fue eliminada por el Administrador.');
    }

    // 6. Gestión de Categorías
    public function gestionCategorias()
    {
        $categorias = Category::withCount('posts')->orderBy('nombre')->get();

        return view('admin.categorias', compact('categorias'));
    }

    public function storeCategoria(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:100|unique:categories,nombre',
        ], [
            'nombre.unique' => 'Ya existe una categoría con ese nombre.',
        ]);

        Category::create([
            'nombre' => $request->nombre,
            'slug' => Str::slug($request->nombre),
        ]);

        return redirect()->back()->with('success', 'Categoría creada.');
    }

    public function destroyCategoria(Category $category)
    {
        // si tiene notas no se borra, el cascade se llevaria todas las notas puestas ahi
        if ($category->posts()->exists()) {
            return redirect()->back()->with('error', 'Esa categoría tiene notas, primero hay que moverlas o borrarlas.');
        }

        $category->delete();

        return redirect()->back()->with('success', 'Categoría eliminada correctamente.');
    }

    // 7. Moderación de comentarios
    public function mostrarComentarios()
    {
        $comentarios = Comment::with(['user', 'post'])->latest()->get();

        return view('admin.comentarios', compact('comentarios'));
    }

    public function destroyComentario(Comment $comment)
    {
        $comment->delete();

        return redirect()->back()->with('success', 'El Administrador eliminó el comentario por infringir las normas.');
    }

    // 8. Reportes y Estadísticas
    public function reportes()
    {
        $totalUsuarios = User::count();
        $totalPosts = Post::count();
        $totalComentarios = Comment::count();

        $postsPublicados = Post::publicados()->count();
        $postsBorrador = Post::where('estado', 'borrador')->count();

        // porcentajes para las barras (cuido no dividir por cero)
        $porcPublicados = $totalPosts > 0 ? round($postsPublicados * 100 / $totalPosts) : 0;
        $porcBorrador = $totalPosts > 0 ? 100 - $porcPublicados : 0;

        // usuarios por rol y categorias con mas notas
        $usuariosPorRol = Role::withCount('users')->orderBy('id')->get();
        $categoriasTop = Category::withCount('posts')->orderByDesc('posts_count')->take(5)->get();

        // la nota mas comentada
        $notaMasComentada = Post::withCount('comments')->orderByDesc('comments_count')->first();

        return view('admin.reportes', compact(
            'totalUsuarios', 'totalPosts', 'totalComentarios',
            'postsPublicados', 'postsBorrador', 'porcPublicados', 'porcBorrador',
            'usuariosPorRol', 'categoriasTop', 'notaMasComentada'
        ));
    }
}
