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

    public function test_pagina_identidade_visual_nao_mostra_o_selo(): void
    {
        $this->get('/institucional/identidade-visual')->assertOk()
            ->assertSee('Sem selo por enquanto')
            ->assertDontSee('aore1.webp')->assertDontSee('aorern-manual-identidade-visual.pdf');
    }

    public function test_cancoes_continuam_no_ar(): void
    {
        $this->get('/institucional/cancao-aorern')->assertOk()->assertSee('Reserva atenta e forte!');
        $this->get('/institucional/npor-cancao')->assertOk()->assertSee('Afiemos nossa espada!');
    }
}
