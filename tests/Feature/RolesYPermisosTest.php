<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// Pruebo que cada rol entre solo a lo suyo
class RolesYPermisosTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_invitado_no_entra_a_ningun_panel(): void
    {
        $this->get('/admin/dashboard')->assertRedirect('/login');
        $this->get('/editor/dashboard')->assertRedirect('/login');
        $this->get('/espectador/dashboard')->assertRedirect('/login');
    }

    public function test_cada_rol_es_redirigido_a_su_panel_despues_del_login(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->get('/dashboard')->assertRedirect(route('admin.dashboard'));

        $this->actingAs(User::factory()->editor()->create())
            ->get('/dashboard')->assertRedirect(route('editor.dashboard'));

        $this->actingAs(User::factory()->create())
            ->get('/dashboard')->assertRedirect(route('espectador.dashboard'));
    }

    public function test_el_admin_ve_todas_sus_pantallas(): void
    {
        $admin = User::factory()->admin()->create();

        foreach (['admin.dashboard', 'admin.posts', 'admin.categorias', 'admin.comentarios', 'admin.reportes'] as $ruta) {
            $this->actingAs($admin)->get(route($ruta))->assertOk();
        }
    }

    public function test_el_editor_no_puede_entrar_al_panel_admin(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)->get('/admin/dashboard')->assertForbidden();
        $this->actingAs($editor)->get('/admin/reportes')->assertForbidden();
    }

    public function test_el_espectador_no_puede_entrar_al_panel_editor_ni_admin(): void
    {
        $espectador = User::factory()->create();

        $this->actingAs($espectador)->get('/editor/dashboard')->assertForbidden();
        $this->actingAs($espectador)->get('/admin/dashboard')->assertForbidden();
        $this->actingAs($espectador)->get('/espectador/dashboard')->assertOk();
    }

    public function test_el_espectador_no_puede_crear_notas(): void
    {
        $espectador = User::factory()->create();
        $categoria = Category::create(['nombre' => 'Test', 'slug' => 'test']);

        $this->actingAs($espectador)->post('/editor/posts', [
            'titulo' => 'Nota trucha',
            'contenido' => 'no deberia guardarse',
            'category_id' => $categoria->id,
            'estado' => 'publicado',
        ])->assertForbidden();

        $this->assertDatabaseMissing('posts', ['titulo' => 'Nota trucha']);
    }

    public function test_un_editor_no_puede_editar_ni_borrar_la_nota_de_otro_editor(): void
    {
        $autor = User::factory()->editor()->create();
        $otroEditor = User::factory()->editor()->create();
        $categoria = Category::create(['nombre' => 'Test', 'slug' => 'test']);

        $post = $autor->posts()->create([
            'titulo' => 'Nota original',
            'contenido' => 'contenido',
            'category_id' => $categoria->id,
            'estado' => 'publicado',
        ]);

        $this->actingAs($otroEditor)->get("/editor/posts/{$post->id}/edit")->assertForbidden();

        $this->actingAs($otroEditor)->put("/editor/posts/{$post->id}", [
            'titulo' => 'Hackeada',
            'contenido' => 'x',
            'category_id' => $categoria->id,
            'estado' => 'publicado',
        ])->assertForbidden();

        $this->actingAs($otroEditor)->delete("/editor/posts/{$post->id}")->assertForbidden();

        $this->assertDatabaseHas('posts', ['id' => $post->id, 'titulo' => 'Nota original']);
    }

    public function test_un_usuario_nuevo_se_registra_como_espectador(): void
    {
        $this->post('/register', [
            'name' => 'Hincha Nuevo',
            'email' => 'nuevo@mundial.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $this->assertDatabaseHas('users', ['email' => 'nuevo@mundial.com', 'role_id' => 3]);
    }

    public function test_los_borradores_no_se_ven_en_publico(): void
    {
        $editor = User::factory()->editor()->create();
        $categoria = Category::create(['nombre' => 'Test', 'slug' => 'test']);

        $borrador = $editor->posts()->create([
            'titulo' => 'Borrador secreto',
            'contenido' => 'todavia no',
            'category_id' => $categoria->id,
            'estado' => 'borrador',
        ]);

        $this->get('/')->assertDontSee('Borrador secreto');
        $this->get("/posts/{$borrador->id}")->assertNotFound();

        // el autor si la puede previsualizar
        $this->actingAs($editor)->get("/posts/{$borrador->id}")->assertOk();
    }

    public function test_el_admin_puede_cambiar_el_rol_de_un_usuario(): void
    {
        $admin = User::factory()->admin()->create();
        $espectador = User::factory()->create();

        $this->actingAs($admin)
            ->patch("/admin/users/{$espectador->id}/rol", ['role_id' => 2])
            ->assertRedirect();

        $this->assertSame(2, $espectador->fresh()->role_id);
    }

    public function test_el_admin_no_se_puede_borrar_a_si_mismo(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->delete("/admin/users/{$admin->id}");

        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }
}
