<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BrandPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_visual_identity_page_is_public_and_complete(): void
    {
        $this->get(route('brand'))
            ->assertOk()
            ->assertSee('Identidade')
            ->assertSee('#435325')
            ->assertSee('Saira Stencil One')
            ->assertSee('Faça e não faça');
    }
}
