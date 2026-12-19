<?php

namespace Tests\Feature;

use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PostPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_titulo_principal_colado_no_texto_vira_subtitulo(): void
    {
        $post = Post::create(['title' => 'Formatura', 'slug' => 'formatura', 'body' => '<h1 class="x">Título colado</h1><p>Texto.</p>']);

        $this->assertSame('<h2 class="x">Título colado</h2><p>Texto.</p>', $post->fresh()->body);
    }

    public function test_noticia_se_apresenta_como_artigo_ao_compartilhar(): void
    {
        Post::create(['title' => 'Formatura', 'slug' => 'formatura', 'body' => '<p>Texto.</p>', 'status' => 'published']);

        $this->get('/noticias/formatura')->assertOk()
            ->assertSee('<meta property="og:type" content="article">', false)
            ->assertSee('property="article:published_time"', false)
            ->assertSee('Publicada em');

        $this->get('/')->assertSee('<meta property="og:type" content="website">', false);
    }

    public function test_navegacao_anterior_proxima_e_leia_tambem(): void
    {
        $make = fn (string $slug, string $at) => Post::create(['title' => ucfirst($slug), 'slug' => $slug, 'body' => '<p>x</p>', 'status' => 'published', 'published_at' => $at]);
        $make('primeira', '2026-12-01 10:00');
        $make('segunda', '2026-12-05 10:00');
        $make('terceira', '2026-12-10 10:00');

        $this->get('/noticias/segunda')->assertOk()
            ->assertSeeInOrder(['Anterior', 'Primeira', 'Próxima', 'Terceira'])
            ->assertSee('Leia também')->assertSee('Todas as notícias');

        $this->get('/noticias/primeira')->assertOk()->assertDontSee('Anterior')->assertSee('Próxima');
        $this->get('/noticias/terceira')->assertOk()->assertSee('Anterior')->assertDontSee('Próxima');
    }
}
