<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // El orden importa: primero roles, despues usuarios y contenido
        $this->call([
            RoleSeeder::class,
            UserSeeder::class,
        ]);
    }
}
