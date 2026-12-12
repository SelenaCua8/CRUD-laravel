<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    // Los roles tienen que existir ANTES que los usuarios por la clave foranea role_id
    public function run(): void
    {
        $roles = [
            Role::ADMIN => 'Administrador',
            Role::EDITOR => 'Editor',
            Role::ESPECTADOR => 'Espectador',
        ];

        foreach ($roles as $id => $nombre) {
            Role::firstOrCreate(['id' => $id], ['nombre' => $nombre]);
        }
    }
}
