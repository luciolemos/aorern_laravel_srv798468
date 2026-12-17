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

        $this->get(route('news.index'))->assertOk()->assertSee('160905P DEZ 26');
        $this->get(route('news.show', $post->slug))->assertOk()->assertSee('160905P DEZ 26');
    }

    public function test_pagina_404_tatica(): void
    {
        $this->get('/rota-inexistente')
            ->assertNotFound()
            ->assertSee('Fora da área')
            ->assertSee('/rota-inexistente')
            ->assertSee('Retornar à base');
    }
}
