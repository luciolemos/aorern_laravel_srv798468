<?php

namespace Tests\Feature;

use App\Enums\PostStatus;
use App\Models\Post;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MilitaryTouchesTest extends TestCase
{
    use RefreshDatabase;

    public function test_noticias_mostram_data_hora_grupo(): void
    {
        $post = Post::create([
            'title' => 'Formatura da turma',
            'slug' => 'formatura-da-turma',
            'body' => '<p>Texto</p>',
            'status' => PostStatus::Published,
            'published_at' => CarbonImmutable::parse('2026-12-16 09:05', 'America/Fortaleza'),
        ]);

        // DTG nos cards da lista; na página da notícia, só a data por extenso (sem repetir a mesma data).
        $this->get(route('news.index'))->assertOk()->assertSee('160905P DEZ 26');
        $this->get(route('news.show', $post->slug))->assertOk()
            ->assertSee('Publicada em')->assertSee('16 de dezembro de 2026, às 09h05')
            ->assertDontSee('160905P DEZ 26');
    }

    public function test_pagina_404_tatica(): void
    {
        $this->get('/rota-inexistente')
            ->assertNotFound()
            ->assertSee('Fora da área')
            ->assertSee('/rota-inexistente')
            ->assertSee('Retornar à base');
    }

    public function test_inicio_mostra_proximas_datas_militares(): void
    {
        $this->travelTo(CarbonImmutable::parse('2027-04-19 08:00', 'America/Fortaleza'));

        $this->get(route('home'))->assertOk()
            ->assertSee('Datas militares')
            ->assertSee('Dia do Exército')
            ->assertSee('HOJE')
            ->assertSee('D-2');
    }
}
