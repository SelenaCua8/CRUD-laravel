<?php

namespace Tests;

use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    // Cada test arranca con los 3 roles cargados, sino falla la clave foranea role_id de users
    protected $seed = true;

    protected $seeder = RoleSeeder::class;
}
