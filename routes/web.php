<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\EspectadorController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicController;
use App\Models\Role;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| 1. VISTAS PÚBLICAS DEL DIARIO DEPORTIVO
|--------------------------------------------------------------------------
*/
// Portada principal del blog
Route::get('/', [PublicController::class, 'index'])->name('public.home');

// Lectura de artículos y categorías sin restricciones de rol
Route::get('/posts/{post}', [PublicController::class, 'show'])->name('public.detalle');
Route::get('/categorias/{categoria}', [PublicController::class, 'categoria'])->name('public.categoria');


/*
|--------------------------------------------------------------------------
| 2. DISTRIBUIDOR DE LOGINS
|--------------------------------------------------------------------------
| Despues del login cada uno va a su panel segun el rol
*/
Route::get('/dashboard', function () {
    return match (auth()->user()->role_id) {
        Role::ADMIN => redirect()->route('admin.dashboard'),
        Role::EDITOR => redirect()->route('editor.dashboard'),
        default => redirect()->route('espectador.dashboard'),
    };
})->middleware('auth')->name('dashboard');


/*
|--------------------------------------------------------------------------
| 3. RUTAS PROTEGIDAS PARA EL ADMINISTRADOR (ROL 1)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'rol:1'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard principal (Gestión de usuarios)
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::patch('/users/{user}/rol', [AdminController::class, 'cambiarRol'])->name('users.rol');
    Route::delete('/users/{user}', [AdminController::class, 'destroy'])->name('users.destroy');

    // Moderación global de publicaciones
    Route::get('/posts', [AdminController::class, 'supervisarPosts'])->name('posts');
    Route::delete('/posts/{post}', [AdminController::class, 'destroyPost'])->name('posts.destroy');

    // Gestión de Categorías y Reportes
    Route::get('/categorias', [AdminController::class, 'gestionCategorias'])->name('categorias');
    Route::post('/categorias', [AdminController::class, 'storeCategoria'])->name('categorias.store');
    Route::delete('/categorias/{category}', [AdminController::class, 'destroyCategoria'])->name('categorias.destroy');
    Route::get('/reportes', [AdminController::class, 'reportes'])->name('reportes');

    // Moderación de comentarios
    Route::get('/comentarios', [AdminController::class, 'mostrarComentarios'])->name('comentarios');
    Route::delete('/comentarios/{comment}', [AdminController::class, 'destroyComentario'])->name('comentarios.destroy');
});


/*
|--------------------------------------------------------------------------
| 4. RUTAS PROTEGIDAS PARA EL EDITOR (ROL 2)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'rol:2'])->prefix('editor')->name('editor.')->group(function () {
    Route::get('/dashboard', [PostController::class, 'index'])->name('dashboard');

    // CRUD de publicaciones
    Route::post('/posts', [PostController::class, 'store'])->name('posts.store');
    Route::get('/posts/{post}/edit', [PostController::class, 'edit'])->name('posts.edit');
    Route::put('/posts/{post}', [PostController::class, 'update'])->name('posts.update');
    Route::delete('/posts/{post}', [PostController::class, 'destroy'])->name('posts.destroy');

    // Categorías y etiquetas
    Route::post('/categorias', [PostController::class, 'storeCategoria'])->name('categorias.store');
    Route::delete('/categorias/{category}', [PostController::class, 'destroyCategoria'])->name('categorias.destroy');
    Route::post('/etiquetas', [PostController::class, 'storeEtiqueta'])->name('etiquetas.store');
    Route::delete('/etiquetas/{tag}', [PostController::class, 'destroyEtiqueta'])->name('etiquetas.destroy');

    // Moderación de comentarios de sus notas
    Route::delete('/comentarios/{comment}', [PostController::class, 'destroyComentario'])->name('comentarios.destroy');
});


/*
|--------------------------------------------------------------------------
| 5. RUTAS PROTEGIDAS PARA EL ESPECTADOR LOGUEADO (ROL 3)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'rol:3'])->group(function () {
    Route::get('/espectador/dashboard', [EspectadorController::class, 'dashboard'])->name('espectador.dashboard');
});


/*
|--------------------------------------------------------------------------
| 6. INTERACCIONES DE CUALQUIER USUARIO LOGUEADO
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    // Comentar en una nota (el limite es para que no spameen comentarios)
    Route::post('/comentarios', [CommentController::class, 'store'])
        ->middleware('throttle:10,1')
        ->name('comments.store');

    // Perfil (datos, contraseña y borrar cuenta) - viene de Breeze
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


// Sistema de autenticación de Breeze
require __DIR__.'/auth.php';
