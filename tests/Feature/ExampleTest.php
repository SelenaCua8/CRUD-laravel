<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_la_portada_carga_sin_errores(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }
}
