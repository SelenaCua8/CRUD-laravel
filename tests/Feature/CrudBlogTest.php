<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// CRUD de notas, categorias, etiquetas y comentarios
class CrudBlogTest extends TestCase
{
    use RefreshDatabase;

    private User $editor;
    private Category $categoria;

    protected function setUp(): void
    {
        parent::setUp();

        $this->editor = User::factory()->editor()->create();
        $this->categoria = Category::create(['nombre' => 'Selección', 'slug' => 'seleccion']);
    }

    private function crearNota(array $datos = []): Post
    {
        return $this->editor->posts()->create(array_merge([
            'titulo' => 'Nota de prueba',
            'contenido' => 'Contenido de prueba',
            'category_id' => $this->categoria->id,
            'estado' => 'publicado',
        ], $datos));
    }

    public function test_el_editor_crea_una_nota_con_etiquetas(): void
    {
        $tag = Tag::create(['nombre' => 'Messi']);

        $this->actingAs($this->editor)->post('/editor/posts', [
            'titulo' => 'Argentina campeón',
            'contenido' => 'Crónica de la final',
            'category_id' => $this->categoria->id,
            'estado' => 'publicado',
            'tags' => [$tag->id],
        ])->assertRedirect(route('editor.dashboard'));

        $post = Post::where('titulo', 'Argentina campeón')->firstOrFail();

        $this->assertSame($this->editor->id, $post->user_id);
        $this->assertTrue($post->tags->contains($tag));
        $this->get('/')->assertSee('Argentina campeón');
    }

    public function test_la_nota_se_valida_antes_de_guardar(): void
    {
        $this->actingAs($this->editor)->post('/editor/posts', [
            'titulo' => '',
            'contenido' => '',
            'category_id' => 999,
            'estado' => 'cualquiera',
            'imagen_url' => 'javascript:alert(1)',
        ])->assertSessionHasErrors(['titulo', 'contenido', 'category_id', 'estado', 'imagen_url']);

        $this->assertDatabaseCount('posts', 0);
    }

    public function test_el_editor_edita_su_nota(): void
    {
        $post = $this->crearNota();

        $this->actingAs($this->editor)->get("/editor/posts/{$post->id}/edit")->assertOk();

        $this->actingAs($this->editor)->put("/editor/posts/{$post->id}", [
            'titulo' => 'Título corregido',
            'contenido' => 'Contenido nuevo',
            'category_id' => $this->categoria->id,
            'estado' => 'borrador',
        ])->assertRedirect(route('editor.dashboard'));

        $this->assertDatabaseHas('posts', ['id' => $post->id, 'titulo' => 'Título corregido', 'estado' => 'borrador']);
    }

    public function test_acepta_fotos_locales_de_la_carpeta_img(): void
    {
        $post = $this->crearNota(['imagen_url' => 'img/espana-campeon.jpg']);

        $this->actingAs($this->editor)->put("/editor/posts/{$post->id}", [
            'titulo' => $post->titulo,
            'contenido' => $post->contenido,
            'category_id' => $this->categoria->id,
            'estado' => 'publicado',
            'imagen_url' => 'img/espana-campeon.jpg',
        ])->assertSessionHasNoErrors();

        $this->get("/posts/{$post->id}")->assertSee('img/espana-campeon.jpg');
    }

    public function test_el_editor_borra_su_nota_y_no_un_comentario(): void
    {
        // este es el bug que marco el profe: el boton borraba el comentario con el mismo id que el post
        $post = $this->crearNota();
        $otraNota = $this->crearNota(['titulo' => 'Otra']);
        $lector = User::factory()->create();
        $comentarioAjeno = $otraNota->comments()->create(['contenido' => 'hola', 'user_id' => $lector->id, 'estado' => 'aprobado']);

        $this->actingAs($this->editor)->delete("/editor/posts/{$post->id}")->assertRedirect();

        $this->assertDatabaseMissing('posts', ['id' => $post->id]);
        $this->assertDatabaseHas('comments', ['id' => $comentarioAjeno->id]);
    }

    public function test_el_espectador_comenta_y_aparece_en_la_nota(): void
    {
        $post = $this->crearNota();
        $lector = User::factory()->create(['name' => 'Juan Hincha']);

        $this->actingAs($lector)->post('/comentarios', [
            'post_id' => $post->id,
            'contenido' => 'Golazo de nota',
        ])->assertRedirect();

        $this->get("/posts/{$post->id}")->assertSee('Golazo de nota')->assertSee('Juan Hincha');
        $this->actingAs($lector)->get('/espectador/dashboard')->assertSee('Golazo de nota');
    }

    public function test_un_invitado_no_puede_comentar(): void
    {
        $post = $this->crearNota();

        $this->post('/comentarios', ['post_id' => $post->id, 'contenido' => 'spam'])
            ->assertRedirect('/login');

        $this->assertDatabaseCount('comments', 0);
    }

    public function test_el_editor_modera_comentarios_solo_de_sus_notas(): void
    {
        $post = $this->crearNota();
        $lector = User::factory()->create();
        $comentario = $post->comments()->create(['contenido' => 'insulto', 'user_id' => $lector->id, 'estado' => 'aprobado']);

        $otroEditor = User::factory()->editor()->create();
        $this->actingAs($otroEditor)->delete("/editor/comentarios/{$comentario->id}")->assertForbidden();

        $this->actingAs($this->editor)->delete("/editor/comentarios/{$comentario->id}")->assertRedirect();
        $this->assertDatabaseMissing('comments', ['id' => $comentario->id]);
    }

    public function test_el_admin_borra_cualquier_nota_y_comentario(): void
    {
        $admin = User::factory()->admin()->create();
        $post = $this->crearNota();
        $lector = User::factory()->create();
        $comentario = $post->comments()->create(['contenido' => 'x', 'user_id' => $lector->id, 'estado' => 'aprobado']);

        $this->actingAs($admin)->delete("/admin/comentarios/{$comentario->id}")->assertRedirect();
        $this->assertDatabaseMissing('comments', ['id' => $comentario->id]);

        $this->actingAs($admin)->delete("/admin/posts/{$post->id}")->assertRedirect();
        $this->assertDatabaseMissing('posts', ['id' => $post->id]);
    }

    public function test_categorias_crear_listar_y_borrar(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post('/admin/categorias', ['nombre' => 'Eliminatorias'])->assertRedirect();
        $nueva = Category::where('nombre', 'Eliminatorias')->firstOrFail();

        // el nombre se tiene que ver en la tabla (antes salia vacio por $cat->name)
        $this->actingAs($admin)->get('/admin/categorias')->assertSee('Eliminatorias');

        $this->actingAs($admin)->delete("/admin/categorias/{$nueva->id}")->assertRedirect();
        $this->assertDatabaseMissing('categories', ['id' => $nueva->id]);
    }

    public function test_no_se_borra_una_categoria_con_notas(): void
    {
        $this->crearNota();

        $this->actingAs($this->editor)->delete("/editor/categorias/{$this->categoria->id}")
            ->assertSessionHas('error');

        $this->assertDatabaseHas('categories', ['id' => $this->categoria->id]);
        $this->assertDatabaseCount('posts', 1);
    }

    public function test_etiquetas_crear_y_borrar(): void
    {
        $this->actingAs($this->editor)->post('/editor/etiquetas', ['name' => 'Scaloneta'])->assertRedirect();
        $tag = Tag::where('nombre', 'Scaloneta')->firstOrFail();

        $this->actingAs($this->editor)->delete("/editor/etiquetas/{$tag->id}")->assertRedirect();
        $this->assertDatabaseMissing('tags', ['id' => $tag->id]);
    }

    public function test_la_pagina_de_categoria_muestra_sus_notas(): void
    {
        $this->crearNota(['titulo' => 'Nota de la categoría']);

        $this->get("/categorias/{$this->categoria->id}")
            ->assertOk()
            ->assertSee('Nota de la categoría');
    }
}
