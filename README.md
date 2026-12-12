# ⚽ Mundial 360 — Blog de fútbol con roles
 
Blog de noticias de fútbol hecho con **Laravel 12**. Tiene tres roles (**Administrador**, **Editor** y **Espectador**) y cada uno tiene su propio panel y sus permisos.
 
Lo hice como trabajo final de la materia Producción Web (Analista de Sistemas).
 
![Portada](docs/capturas/portada.jpg)
 
## Funcionalidades
 
| Rol | Qué puede hacer |
| --- | --- |
| **Visitante** | Leer las crónicas, filtrarlas por categoría y ver los comentarios |
| **Espectador** | Comentar las notas y ver sus comentarios en "Mi Espacio" |
| **Editor** | CRUD de **sus** notas (con borradores, imagen y etiquetas), alta y baja de categorías y etiquetas, y moderación de los comentarios de sus notas |
| **Administrador** | Gestión de usuarios y roles, supervisión de todas las notas y comentarios, categorías y reportes con estadísticas |
 
Además:
- Login, registro, recuperación de contraseña y perfil (Laravel Breeze, adaptado a Bootstrap).
- Todo el que se registra entra como Espectador. El admin puede pasarlo a Editor.
- Las notas en borrador solo las ven su autor y el admin.
- Portada con paginación y categorías dinámicas en el navbar.
 
## Tecnologías
 
- **Backend:** PHP 8.2+, Laravel 12, Eloquent ORM
- **Frontend:** Blade, Bootstrap 5.3, Bootstrap Icons
- **Base de datos:** MySQL
- **Auth:** Laravel Breeze
- **Tests:** PHPUnit (49 tests)
 
## Cómo está armado
 
- **Roles:** el middleware `ControlRoles` (alias `rol`) protege cada grupo de rutas (`rol:1`, `rol:2`, `rol:3`) y responde 403 si no tenés permiso.
- **Permisos por nota:** `PostPolicy` hace que un editor solo pueda editar o borrar sus notas, aunque cambie el id en la URL.
- **Validación:** `PostRequest` (Form Request) y reglas `exists` / `unique` en todos los formularios.
- **Modelos y relaciones:** `User`, `Role`, `Post`, `Category`, `Tag` y `Comment`, con relaciones `belongsTo`, `hasMany` y `belongsToMany` (notas ↔ etiquetas mediante `post_tag`).
- **Vistas:** dos layouts (`layouts.public` y `layouts.panel`) y partials para los menús laterales de cada rol.
 
```
app/
├── Http/Controllers/    Public, Post (editor), Admin, Comment, Espectador
├── Http/Middleware/     ControlRoles
├── Http/Requests/       PostRequest
├── Models/              User, Role, Post, Category, Tag, Comment
└── Policies/            PostPolicy
database/
├── migrations/          roles, users, categories, tags, posts, comments, post_tag
└── seeders/             RoleSeeder, UserSeeder (usuarios + notas de ejemplo)
resources/views/         layouts, partials, admin, editor, espectador, public
tests/Feature/           RolesYPermisosTest, CrudBlogTest
```
 
## Instalación
 
```bash
git clone https://github.com/SelenaCua8/blog-futbol.git
cd blog-futbol
composer install
cp .env.example .env
php artisan key:generate
```
 
Creá una base vacía en MySQL (por ejemplo `laravel`), completá los datos en el `.env` y después corré:
 
```bash
php artisan migrate:fresh --seed
php artisan serve
```
 
Entrá a `http://127.0.0.1:8000`.
 
### Usuarios de prueba
 
| Rol | Email | Contraseña |
| --- | --- | --- |
| Admin | admin@mundial.com | 12345678 |
| Editor | editor@mundial.com | 12345678 |
| Espectador | espectador@mundial.com | 12345678 |
 
### Tests
 
```bash
php artisan test
```
 
Los tests usan SQLite en memoria, así que no tocan tu base.
 
## Capturas
 
| Panel Admin | Reportes |
| --- | --- |
| ![Admin](docs/capturas/admin-usuarios.jpg) | ![Reportes](docs/capturas/admin-reportes.jpg) |
 
| Panel Editor | Panel Espectador |
| --- | --- |
| ![Editor](docs/capturas/editor-publicaciones.jpg) | ![Espectador](docs/capturas/espectador.jpg) |
 
| Crónicas | Nota con comentarios |
| --- | --- |
| ![Crónicas](docs/capturas/cronicas.jpg) | ![Detalle](docs/capturas/detalle-comentarios.jpg) |
 
## Contenido de ejemplo
 
El seeder carga 12 notas publicadas y 1 borrador, con datos del Mundial 2026 y la historia de la Selección. Las fotos están en `public/img/`. El editor también puede usarlas poniendo `img/nombre.jpg` en el campo de imagen.
 
| | | |
| --- | --- | --- |
| ![España campeón](public/img/espana-campeon.jpg) | ![Messi subcampeón](public/img/messi-subcampeon.jpg) | ![Messi y Lamine Yamal](public/img/messi-lamine.jpg) |
| **España campeón del mundo**<br>Ferran Torres en el alargue | **Messi y su última final**<br>Argentina subcampeón | **Messi vs. Lamine Yamal**<br>La final de dos generaciones |
| ![Argentina 2 - Inglaterra 1](public/img/argentina-inglaterra-2-1.jpg) | ![Argentina finalista](public/img/argentina-finalista.jpg) | ![Historial vs Inglaterra](public/img/argentina-inglaterra-historial.jpg) |
| **Argentina 2 - Inglaterra 1**<br>Remontada en Atlanta | **Argentina finalista**<br>Rumbo a Nueva Jersey | **Argentina vs. Inglaterra**<br>Los últimos cinco cruces |
| ![Messi se retira](public/img/messi-retiro.jpg) | ![Qatar 2022](public/img/campeones-qatar.jpg) | ![México 86](public/img/maradona-mexico-86.jpg) |
| **Gracias, Leo**<br>Messi deja la Selección | **Qatar 2022**<br>La tercera estrella | **México 86**<br>Diego levanta la Copa |
 
Categorías: *Selección Argentina*, *Mundial 2026* e *Historias de los Mundiales*. Etiquetas: #Messi, #Scaloneta, #Qatar2022, #Mundial2026, #Final, #Inglaterra, #España, #Maradona y #AFA.
 
---
 
Hecho por **Selena Cuadra** · [GitHub](https://github.com/SelenaCua8)
 
