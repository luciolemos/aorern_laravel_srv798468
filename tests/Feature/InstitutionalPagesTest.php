<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InstitutionalPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_pagina_do_selo_fica_fora_do_ar_enquanto_a_marca_nao_e_definida(): void
    {
        $this->get('/institucional/selo')->assertRedirect(route('brand'));
        $this->get('/institucional')->assertOk()->assertDontSee('institucional/selo');
        $this->get('/')->assertOk()->assertDontSee('institucional/selo')->assertDontSee('aore1.webp');
    }

    public function test_identidade_visual_tem_uma_pagina_so(): void
    {
        // O endereço do menu institucional leva ao guia completo, o mesmo do rodapé.
        $this->get('/institucional/identidade-visual')->assertStatus(301)->assertRedirect(route('brand'));

        $this->get('/identidade-visual')->assertOk()
            ->assertDontSee('aore1.webp')->assertDontSee('aorern-manual-identidade-visual.pdf')
            // No megamenu, "Identidade visual" fica marcada e aponta para o guia.
            ->assertSee('href="'.route('brand').'" class="-mx-2 block rounded-sm border-l-2 px-2 py-1.5 transition border-gold-500', false);
    }

    public function test_cancoes_continuam_no_ar(): void
    {
        $this->get('/institucional/cancao-aorern')->assertOk()->assertSee('Reserva atenta e forte!');
        $this->get('/institucional/npor-cancao')->assertOk()->assertSee('Afiemos nossa espada!');
    }

    public function test_menu_institucional_no_cabecalho_leva_a_todas_as_paginas(): void
    {
        $html = $this->get('/')->assertOk()
            ->assertSee('id="menu-institucional"', false)
            ->assertSee('aria-controls="menu-institucional"', false)
            ->getContent();

        foreach (['missao', 'valores', 'visao', 'links', 'cancao-aorern', 'npor-historico', 'npor-patrono', 'npor-brasao', 'npor-cancao'] as $slug) {
            $this->assertStringContainsString(route('institutional.show', $slug), $html, $slug);
        }
        $this->assertStringContainsString('href="'.route('brand').'"', $html);
        $this->assertStringNotContainsString(route('institutional.show', 'identidade-visual'), $html);
        $this->assertStringContainsString(route('institutional.documents'), $html);
        $this->assertStringNotContainsString('institucional/selo', $html);
    }

    public function test_pagina_atual_fica_marcada_no_menu(): void
    {
        $this->get('/institucional/npor-patrono')->assertOk()
            ->assertSee('href="'.route('institutional.show', 'npor-patrono').'" class="-mx-2 block rounded-sm border-l-2 px-2 py-1.5 transition border-gold-500', false);
    }

    public function test_manual_de_marca_oferece_kit_e_icone_para_baixar(): void
    {
        $this->get('/identidade-visual')->assertOk()
            ->assertSee('images/brand/aorern-kit-de-marca.zip', false)
            ->assertSee('images/brand/aorern-icone.svg', false);

        $this->assertFileExists(public_path('images/brand/aorern-kit-de-marca.zip'));
        foreach (['favicon.svg', 'favicon.ico', 'apple-touch-icon.png', 'images/brand/kit/02-horizontal/aorern-horizontal-completo-positivo.svg'] as $file) {
            $this->assertFileExists(public_path($file), $file);
        }
        $this->assertStringContainsString('#14180c', file_get_contents(public_path('site.webmanifest')));
    }
}
