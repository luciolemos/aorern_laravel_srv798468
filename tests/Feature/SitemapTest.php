<?php

namespace Tests\Feature;

use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SitemapTest extends TestCase
{
    use RefreshDatabase;

    public function test_sitemap_lista_as_paginas_publicas_e_as_noticias_publicadas(): void
    {
        $published = Post::create(['title' => 'Publicada', 'slug' => 'noticia-publicada', 'body' => '<p>x</p>', 'status' => 'published', 'published_at' => now()->subDay()]);
        Post::create(['title' => 'Rascunho', 'slug' => 'rascunho-secreto', 'body' => '<p>x</p>', 'status' => 'draft']);

        $response = $this->get('/sitemap.xml')->assertOk();

        $this->assertStringContainsString('application/xml', $response->headers->get('Content-Type'));
        $xml = $response->getContent();
        $this->assertStringStartsWith('<?xml version="1.0" encoding="UTF-8"?>', $xml);
        $this->assertNotFalse(simplexml_load_string($xml));

        foreach (['home', 'about', 'board', 'news.index', 'gallery.index', 'membership.create', 'contact', 'privacy', 'brand'] as $name) {
            $this->assertStringContainsString('<loc>'.route($name).'</loc>', $xml, $name);
        }
        $this->assertStringContainsString('<loc>'.route('institutional.show', 'missao').'</loc>', $xml);
        $this->assertStringContainsString('<loc>'.route('news.show', $published->slug).'</loc>', $xml);

        $this->assertStringNotContainsString('rascunho-secreto', $xml);
        $this->assertStringNotContainsString('/associado', $xml);
        $this->assertStringNotContainsString('/entrar', $xml);
        $this->assertStringNotContainsString('/painel', $xml);
        $this->assertStringNotContainsString('institucional/selo', $xml);
        $this->assertSame(substr_count($xml, '<loc>'), count(array_unique(preg_match_all('#<loc>(.*?)</loc>#', $xml, $m) ? $m[1] : [])));
    }

    public function test_robots_aponta_o_sitemap_e_bloqueia_as_areas_restritas(): void
    {
        $robots = file_get_contents(public_path('robots.txt'));

        $this->assertStringContainsString('Sitemap: https://aorern.org/sitemap.xml', $robots);
        $this->assertStringContainsString('Disallow: /painel', $robots);
        $this->assertStringContainsString('Disallow: /associado', $robots);
    }
}
