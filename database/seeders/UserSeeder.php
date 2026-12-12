<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use App\Models\Role;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    // Para cargar todo de cero: php artisan migrate:fresh --seed
    public function run(): void
    {
        // 1. USUARIOS DEL SISTEMA (uno por rol)
        User::create([
            'name' => 'Bruno Admin',
            'email' => 'admin@mundial.com',
            'password' => Hash::make('12345678'),
            'role_id' => Role::ADMIN,
        ]);

        $editor = User::create([
            'name' => 'Selena Editora',
            'email' => 'editor@mundial.com',
            'password' => Hash::make('12345678'),
            'role_id' => Role::EDITOR,
        ]);

        $espectador = User::create([
            'name' => 'Juan Hincha',
            'email' => 'espectador@mundial.com',
            'password' => Hash::make('12345678'),
            'role_id' => Role::ESPECTADOR,
        ]);

        // 2. CATEGORÍAS
        $catSeleccion = Category::create(['nombre' => 'Selección Argentina', 'slug' => 'seleccion-argentina']);
        $catHistorias = Category::create(['nombre' => 'Historias de los Mundiales', 'slug' => 'historias-de-los-mundiales']);
        $catMundial = Category::create(['nombre' => 'Mundial 2026', 'slug' => 'mundial-2026']);

        // 3. ETIQUETAS (despues en cada nota las busco por nombre)
        foreach (['Messi', 'Scaloneta', 'Qatar2022', 'Mundial2026', 'Final', 'Inglaterra', 'España', 'Maradona', 'AFA'] as $nombre) {
            Tag::create(['nombre' => $nombre]);
        }

        // 4. PUBLICACIONES
        // Las fotos están en public/img. La fecha es la del partido / noticia asi la portada queda ordenada.

        $this->nota($editor, $catSeleccion, '2026-09-28 10:00', ['Scaloneta'], [
            'titulo' => 'La Scaloneta se prepara para el próximo desafío',
            'contenido' => 'El cuerpo técnico de la Selección Argentina ya planifica los entrenamientos con el plantel completo enfocado en mantener el nivel competitivo más alto del mundo.',
            'imagen_url' => 'https://images.unsplash.com/photo-1508098682722-e99c43a406b2?w=500',
        ]);

        $qatar = $this->nota($editor, $catHistorias, '2022-12-19 12:00', ['Messi', 'Qatar2022'], [
            'titulo' => 'El día que Messi tocó el cielo en Qatar',
            'contenido' => "Un repaso emocionante por la final del mundo en Lusail, reviviendo los goles y la mística de una tarde que quedará grabada por siempre en la memoria de todos.\n\nArgentina y Francia empataron 3-3 y en los penales ganamos 4-2. La tercera estrella, 36 años después de México 86.",
            'imagen_url' => 'img/campeones-qatar.jpg',
        ]);

        $this->nota($editor, $catHistorias, '2026-06-29 10:00', ['Maradona'], [
            'titulo' => 'México 86: 40 años del día que Diego levantó la Copa',
            'contenido' => "El 29 de junio de 1986, en el Estadio Azteca, Argentina le ganó 3-2 a Alemania Federal y fue campeón del mundo por segunda vez.\n\nLos goles fueron de Brown, Valdano y Burruchaga, este último con un pase de Diego cuando el partido estaba 2-2. La foto de Maradona en andas con la Copa es probablemente la imagen más famosa de la historia del fútbol argentino.",
            'imagen_url' => 'img/maradona-mexico-86.jpg',
        ]);

        $historial = $this->nota($editor, $catHistorias, '2026-07-14 18:00', ['Inglaterra'], [
            'titulo' => 'Argentina vs. Inglaterra: los últimos cinco cruces',
            'contenido' => "Antes de la semifinal en Atlanta, un repaso de los últimos cinco partidos entre los dos:\n\n1986, cuartos de final en México: Argentina 2-1 (el gol con la mano y el gol del siglo de Diego).\n1991, amistoso en Londres: 2-2.\n1998, octavos de final en Saint-Étienne: 2-2 y Argentina pasó 4-3 por penales.\n2002, fase de grupos en Sapporo: Inglaterra 1-0.\n2005, amistoso en Ginebra: Inglaterra 3-2.\n\nBalance: 2 victorias para cada uno y 1 empate. El próximo capítulo se escribe en una semifinal del Mundial.",
            'imagen_url' => 'img/argentina-inglaterra-historial.jpg',
        ]);

        $semi = $this->nota($editor, $catMundial, '2026-07-15 23:00', ['Mundial2026', 'Inglaterra', 'Messi'], [
            'titulo' => 'Argentina 2 - Inglaterra 1: otra remontada para la historia',
            'contenido' => "Argentina le ganó 2-1 a Inglaterra en el Mercedes-Benz Stadium de Atlanta y se metió en la final del Mundial 2026.\n\nInglaterra se puso adelante con un gol de Anthony Gordon a los 56 minutos y el partido parecía perdido. A los 85 empató Enzo Fernández y en el tiempo de descuento (93') Lautaro Martínez lo dio vuelta de cabeza. Messi dio las dos asistencias.\n\nEl que no salta es un inglés.",
            'imagen_url' => 'img/argentina-inglaterra-2-1.jpg',
        ]);

        $this->nota($editor, $catMundial, '2026-07-16 10:00', ['Mundial2026', 'Final'], [
            'titulo' => 'Argentina finalista: el domingo, España en Nueva Jersey',
            'contenido' => "Después de la remontada contra Inglaterra, la Selección ya tiene rival para la final: España, que le ganó 2-0 a Francia en la otra semifinal.\n\nLa final se juega el domingo 19 de julio a las 16 (hora argentina) en el MetLife Stadium de Nueva Jersey. Argentina va por el bicampeonato.",
            'imagen_url' => 'img/argentina-finalista.jpg',
        ]);

        $this->nota($editor, $catMundial, '2026-07-18 12:00', ['Mundial2026', 'Messi', 'España'], [
            'titulo' => 'Messi vs. Lamine Yamal: la final de dos generaciones',
            'contenido' => "La final del domingo también es un duelo de generaciones: del lado argentino, Messi, que juega su sexto Mundial (récord), y del lado español Lamine Yamal, la gran figura joven de La Roja.\n\nLas dos selecciones llegan de semifinales muy distintas: España le ganó con autoridad a Francia y Argentina lo dio vuelta en el final contra Inglaterra.",
            'imagen_url' => 'img/messi-lamine.jpg',
        ]);

        $final = $this->nota($editor, $catMundial, '2026-07-19 20:00', ['Mundial2026', 'Final', 'España'], [
            'titulo' => 'España campeón del mundo: Ferran Torres liquidó la final en el alargue',
            'contenido' => "España le ganó 1-0 a Argentina en la final del Mundial 2026, jugada en el MetLife Stadium de Nueva Jersey, y se quedó con la segunda estrella de su historia.\n\nLos 90 minutos terminaron 0-0, con España manejando la pelota y un Dibu Martínez enorme. A España le anularon un gol a Nico Williams y Argentina se quedó con uno menos por la doble amarilla a Enzo Fernández. En el alargue, a los 106 minutos, apareció Ferran Torres para meter el único gol del partido.\n\nEl equipo de Luis de la Fuente vuelve a ser campeón 16 años después de Sudáfrica 2010.",
            'imagen_url' => 'img/espana-campeon.jpg',
        ]);

        $this->nota($editor, $catSeleccion, '2026-07-19 21:00', ['Messi', 'Mundial2026', 'Final'], [
            'titulo' => 'Messi y su última final: Argentina subcampeón en Nueva Jersey',
            'contenido' => "La imagen de la noche fue la de Messi con la medalla de plata, mirando la Copa que se llevaba España.\n\nEsa misma noche dejó una frase que anticipaba lo que venía: \"Para mí la selección terminó. Ya está, son cuatro finales, lo intenté. Duele no ser campeón\".\n\nFue su sexto Mundial y Argentina se despidió como subcampeón después de un torneo de remontadas. No alcanzó contra España, pero el equipo de Scaloni dejó todo hasta el último minuto.",
            'imagen_url' => 'img/messi-subcampeon.jpg',
        ]);

        $retiro = $this->nota($editor, $catSeleccion, '2026-08-31 12:00', ['Messi'], [
            'titulo' => 'Gracias, Leo: Messi se despidió de la Selección',
            'contenido' => "El 31 de agosto Lionel Messi anunció en sus redes que se retira de la Selección Argentina, a seis semanas de la final con España.\n\n\"Me vacié, ya no tengo más para dar y aparte vienen chicos muy grandes atrás que merecen estar\", escribió.\n\nSe va como el jugador con más partidos (207) y más goles (125) en la historia de la Selección, después de seis Mundiales y con el título de Qatar 2022. Ahora, como él mismo dijo, va a alentar desde afuera como uno más.",
            'imagen_url' => 'img/messi-retiro.jpg',
        ]);

        $this->nota($editor, $catSeleccion, '2026-11-17 23:30', ['Scaloneta'], [
            'titulo' => 'Paliza en el Kempes: Argentina 7 - Costa Rica 0',
            'contenido' => "Después de perder 2-1 con Uruguay en La Bombonera, la Selección se descargó en Córdoba: 7-0 a Costa Rica en el último amistoso del año.\n\nHubo dobletes de Nico Paz, Julián Álvarez y Franco Mastantuono, más un gol de Alexis Mac Allister. Al entretiempo ya ganaba 4-0.",
            'imagen_url' => null,
        ]);

        $this->nota($editor, $catSeleccion, '2026-11-20 10:00', ['AFA'], [
            'titulo' => 'Tapia, en el centro de la polémica después del Mundial',
            'contenido' => "Claudio \"Chiqui\" Tapia, presidente de la AFA, sigue en el centro de la escena fuera de la cancha. La Justicia confirmó su procesamiento y el del tesorero Pablo Toviggino en la causa por retención indebida de aportes. Un procesamiento no es una condena: la causa sigue abierta.\n\nEn el 7-0 a Costa Rica en Córdoba también se escucharon cánticos de los hinchas en su contra. Tapia, por su parte, apuntó contra quienes critican su gestión al frente de la AFA.",
            'imagen_url' => 'img/tapia.jpg',
        ]);

        // un borrador para probar que no se ve en la portada
        $this->nota($editor, $catSeleccion, '2026-12-10 10:00', [], [
            'titulo' => 'Borrador: convocados para la próxima fecha',
            'contenido' => 'Nota a medio escribir, no tiene que aparecer en la portada hasta que se publique.',
            'estado' => 'borrador',
        ]);

        // 5. COMENTARIOS
        $comentarios = [
            [$final, '¡Qué dolor! Pero hay que reconocer que España jugó mejor.'],
            [$semi, '¡Lautaro en el 93! Todavía no lo puedo creer.'],
            [$retiro, 'Gracias por todo, Leo. El más grande.'],
            [$qatar, '¡Qué gran nota! Me volví a emocionar como el primer día.'],
            [$historial, 'Este comentario es cualquiera, insultos varios para probar moderación.'],
        ];

        foreach ($comentarios as [$post, $texto]) {
            $post->comments()->create([
                'contenido' => $texto,
                'user_id' => $espectador->id,
                'estado' => 'aprobado',
            ]);
        }
    }

    // Crea una nota del editor con su categoría, etiquetas y fecha
    private function nota(User $editor, Category $categoria, string $fecha, array $etiquetas, array $datos): Post
    {
        $post = $editor->posts()->create($datos + [
            'estado' => 'publicado',
            'category_id' => $categoria->id,
        ]);

        // created_at no está en el $fillable, por eso lo cargo aparte
        $post->created_at = $fecha;
        $post->updated_at = $fecha;
        $post->save();

        $ids = Tag::whereIn('nombre', $etiquetas)->pluck('id');
        $post->tags()->attach($ids);

        return $post;
    }
}
