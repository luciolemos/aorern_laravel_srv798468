<?php

namespace Tests\Feature;

use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Cartão de notícia: "Ler notícia" como sinal visual, com um só link (o cartão inteiro) por notícia. */
class PostCardTest extends TestCase
{
    use RefreshDatabase;

    public function test_cartao_mostra_ler_noticia_sem_link_a_mais(): void
    {
        Post::create(['title' => 'Encontro de turma', 'slug' => 'encontro-de-turma', 'body' => '<p>x</p>', 'status' => 'published', 'published_at' => now()->subDay()]);

        foreach ([route('home'), route('news.index')] as $url) {
            $html = $this->get($url)->assertOk()->assertSee('Ler notícia')->getContent();
            $card = str($html)->betweenFirst('<article class="card group', '</article>');
            $this->assertStringContainsString('aria-hidden="true">'."\n".'            Ler notícia', (string) $card);
            $this->assertSame(2, substr_count($card, 'href="'.route('news.show', 'encontro-de-turma').'"'));
        }
    }
}
