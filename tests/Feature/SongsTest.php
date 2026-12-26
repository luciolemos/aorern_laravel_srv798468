<?php

namespace Tests\Feature;

use App\Enums\SongGroup;
use App\Enums\UserRole;
use App\Filament\Resources\Songs\Pages\CreateSong;
use App\Models\AuditLog;
use App\Models\Song;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

/** Hinos e canções: página do site, letra em estrofes, impressão e cadastro no painel. */
class SongsTest extends TestCase
{
    use RefreshDatabase;

    public function test_os_quatro_hinos_nacionais_ja_vem_cadastrados(): void
    {
        $this->assertSame(
            ['Hino Nacional Brasileiro', 'Hino à Bandeira Nacional', 'Hino da Independência do Brasil', 'Hino da Proclamação da República'],
            Song::where('group', 'nacional')->orderBy('sort')->pluck('title')->all(),
        );

        $hino = Song::where('slug', 'hino-nacional-brasileiro')->first();
        $this->assertStringContainsString('gov.br/planalto', $hino->source);
        $this->assertSame(['Parte I', 'Parte II'], array_values(array_filter(array_column($hino->stanzas(), 'title'))));
        $this->assertSame('Ouviram do Ipiranga as margens plácidas', $hino->stanzas()[0]['lines'][0]);
    }

    public function test_letra_vira_estrofes_com_titulo_e_estribilho(): void
    {
        $song = new Song(['lyrics' => "Primeira linha\r\nSegunda linha\r\n\r\n\r\n[Estribilho]\nCoro um\n(bis)\n\n[Parte II]\nTerceira"]);

        $this->assertSame([
            ['title' => null, 'lines' => ['Primeira linha', 'Segunda linha'], 'chorus' => false],
            ['title' => 'Estribilho', 'lines' => ['Coro um', '(bis)'], 'chorus' => true],
            ['title' => 'Parte II', 'lines' => ['Terceira'], 'chorus' => false],
        ], $song->stanzas());
    }

    public function test_pagina_lista_por_grupo(): void
    {
        Song::create(['title' => 'Canção de Teste', 'group' => SongGroup::Military, 'lyrics' => "Verso de teste\n\n[Refrão]\nRefrão de teste", 'lyrics_by' => 'Autor Fictício']);
        Song::create(['title' => 'Canção Rascunho', 'group' => SongGroup::Military, 'lyrics' => 'x', 'is_published' => false]);

        $this->get(route('institutional.songs'))->assertOk()
            ->assertSeeInOrder(['Todas (5)', 'Hinos (4)', 'Canções militares (1)', 'Hino Nacional Brasileiro', 'Hino da Proclamação da República', 'Canção de Teste'])
            ->assertSee('data-group="militar"', false)->assertSee('verso de teste', false)
            ->assertDontSee('Canções do NPOR e da AORE/RN')->assertDontSee('Hinos nacionais</h2>', false)
            ->assertSee('Letra: Autor Fictício')
            ->assertDontSee('Canção Rascunho');

        $this->get(route('institutional.songs.show', 'cancao-de-teste'))->assertOk()
            ->assertSee('Verso de teste')->assertSee('Refrão de teste')->assertSee('Imprimir a letra');
        $this->get(route('institutional.songs.print', 'cancao-de-teste'))->assertOk()->assertSee('Refrão de teste');
        $this->get(route('institutional.songs.show', 'cancao-rascunho'))->assertNotFound();
        $this->get(route('institutional.songs.print', 'cancao-rascunho'))->assertNotFound();

        // Menu institucional e sitemap
        $this->get(route('institutional.index'))->assertSee('Hinos e canções');
        $this->get(route('sitemap'))->assertSee(route('institutional.songs.show', 'cancao-de-teste'))->assertDontSee('cancao-rascunho');
    }

    public function test_cadastro_pelo_painel_gera_o_endereco(): void
    {
        $this->actingAs(User::factory()->create(['role' => UserRole::Operador, 'app_authentication_secret' => 'JBSWY3DPEHPK3PXP']));
        $this->get('/painel/hinos-e-cancoes')->assertOk()->assertSee('Hino Nacional Brasileiro');

        Livewire::test(CreateSong::class)
            ->fillForm(['title' => 'Canção da Infantaria', 'group' => 'militar', 'lyrics' => "Verso\n\nOutro verso", 'is_published' => true])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('songs', ['slug' => 'cancao-da-infantaria', 'group' => 'militar']);
        $this->assertSame('cancao-da-infantaria-2', Song::create(['title' => 'Canção da Infantaria', 'group' => 'militar', 'lyrics' => 'x'])->slug);
        $this->assertTrue(AuditLog::where('action', 'song.created')->exists());
    }
}
