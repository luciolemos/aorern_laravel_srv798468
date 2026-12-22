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

    public function test_kit_do_perfil_do_google_tem_capa_textos_e_whatsapp(): void
    {
        config(['site.contact.whatsapp' => '5584999031906']);

        $this->get(route('brand'))->assertOk()
            ->assertSee('id="perfil-google"', false)
            ->assertSee('images/brand/google/aorern-capa-google-2048x1152.jpg', false)
            ->assertSee('Organização sem fins lucrativos')
            ->assertSee('https://aorern.org/?utm_source=google&amp;utm_medium=perfil-empresa', false)
            ->assertSee('https://wa.me/5584999031906?text=Ol%C3%A1%21%20Vi%20a%20AORE%2FRN%20no%20Google', false)
            ->assertSee('Segunda a sexta, das 8h às 17h')
            ->assertSee('data-copy="#perfil-google-3"', false);

        $this->assertFileExists(public_path('images/brand/google/aorern-capa-google-2048x1152.jpg'));
    }
}
