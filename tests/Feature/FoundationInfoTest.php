<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FoundationInfoTest extends TestCase
{
    use RefreshDatabase;

    public function test_sobre_mostra_fundacao_e_filiacao_ao_cnor(): void
    {
        $this->get(route('about'))
            ->assertOk()
            ->assertSee('fundada em 10 de dezembro de 1993', false)
            ->assertSee('Conselho Nacional de Oficiais da Reserva (CNOR)')
            ->assertSee('Fundação e filiação nacional')
            ->assertSee(route('institutional.show', 'cnor'), false);
    }

    public function test_pagina_do_cnor(): void
    {
        $this->get(route('institutional.show', 'cnor'))
            ->assertOk()
            ->assertSee('Conselho Nacional de Oficiais da Reserva')
            ->assertSee('22 de abril de 1997')
            ->assertSee('ENOREx')
            ->assertDontSee('aoregoiania.org.br', false);
    }

    public function test_inicio_e_rodape_mostram_fundacao_e_filiacao(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('10 Dez 1993')
            ->assertSee('fundada em 1993 e filiada ao')
            ->assertSee('>CNOR</a>', false);
    }
}
