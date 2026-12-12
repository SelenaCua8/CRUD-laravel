# Mundial 360 - El Templo del Fútbol

Trabajo final de Producción Web (Laravel 12). Blog de fútbol con tres roles: Administrador, Editor y Espectador.

## Cómo levantarlo

```bash
composer install
cp .env.example .env        # y completar los datos de MySQL
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve
```

> La carpeta `vendor` no viene en la entrega, por eso hay que correr `composer install` primero.

## Usuarios de prueba (los crea el seeder)

| Rol         | Email                   | Contraseña |
|-------------|-------------------------|------------|
| Admin       | admin@mundial.com       | 12345678   |
| Editor      | editor@mundial.com      | 12345678   |
| Espectador  | espectador@mundial.com  | 12345678   |

Cualquiera que se registre desde la web entra como Espectador. El admin le puede cambiar el rol desde "Gestión Usuarios".

## Tests

```bash
php artisan test
```

Usan SQLite en memoria (está configurado en `phpunit.xml`), así que no tocan la base de MySQL.
