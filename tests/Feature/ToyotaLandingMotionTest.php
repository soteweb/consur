<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ToyotaLandingMotionTest extends TestCase
{
    use RefreshDatabase;

    public function test_toyota_page_loads_motion_config_for_all_perfil90_models_and_toyotawebar_is_removed(): void
    {
        $response = $this->get('/toyota');

        $response->assertStatus(200);
        $response->assertSee('toyota-motion-config', false);
        $response->assertSee('/images/vehicles/perfil-90/hilux.webp', false);
        $response->assertSee('/images/vehicles/perfil-90/hiace.webp', false);
        $response->assertSee('/images/vehicles/perfil-90/rav4.webp', false);
        $response->assertSee('initToyotaRollStage', false);

        $this->get('/toyotawebar')->assertStatus(404);
    }
}
