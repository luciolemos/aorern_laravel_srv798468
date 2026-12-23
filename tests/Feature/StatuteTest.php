<?php

namespace Tests\Feature;

use App\Enums\DocumentVisibility;
use App\Enums\UserRole;
use App\Filament\Resources\StatuteVersions\Pages\EditStatuteVersion;
use App\Filament\Resources\StatuteVersions\Pages\ListStatuteVersions;
use App\Models\AuditLog;
use App\Models\Document;
use App\Models\DocumentFolder;
use App\Models\StatuteVersion;
use App\Models\User;
use App\Support\StatuteDocument;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

/** Estatuto Social em texto: versões no painel (só admin) e página pública com sumário e busca. */
class StatuteTest extends TestCase
{
    use RefreshDatabase;

    private function staff(UserRole $role = UserRole::Admin): User
    {
        return User::factory()->create(['role' => $role, 'app_authentication_secret' => 'JBSWY3DPEHPK3PXP']);
    }

    private function draft(): StatuteVersion
    {
        // A migração já deixa a transcrição de 2015 como rascunho.
        return StatuteVersion::query()->sole();
    }

    public function test_transcricao_de_2015_entra_como_rascunho_com_96_artigos(): void
    {
        $draft = $this->draft();
        $this->assertTrue($draft->isDraft());
        $this->assertSame('2015-08-05', $draft->approved_on->toDateString());

        $doc = $draft->parsed();
        $this->assertCount(19, $doc->chapters);
        $this->assertSame(96, $doc->articleCount());
        $this->assertSame('Dos Objetivos', $doc->chapters[1]['title']);
        $this->assertSame('Arts. 84 a 96', StatuteDocument::range($doc->chapters[18]));
        $this->assertNotEmpty($doc->closing);
    }

    public function test_sem_versao_publicada_a_pagina_leva_aos_documentos(): void
    {
        $this->get(route('institutional.statute'))->assertRedirect(route('institutional.documents'));
        $this->get(route('institutional.index'))->assertDontSee('Estatuto Social</', false);
    }

    public function test_versao_publicada_aparece_com_sumario_artigos_e_aviso(): void
    {
        $this->draft()->update(['published_at' => now()]);

        $this->get(route('institutional.statute'))->assertOk()
            ->assertSee('id="art-96"', false)
            ->assertSee('id="cap-1"', false)
            ->assertSee('Da identificação dos associados')
            ->assertSee('vale o Estatuto registrado em cartório')
            ->assertSee('Imprimir ou salvar em PDF')
            ->assertDontSee('Pré-visualização');

        $this->get(route('institutional.index'))->assertSee(route('institutional.statute'));
        $this->get(route('sitemap'))->assertSee(route('institutional.statute'));
    }

    public function test_rascunho_so_a_equipe_pre_visualiza(): void
    {
        $draft = $this->draft();

        $this->get(route('institutional.statute', ['versao' => $draft->id]))->assertNotFound();

        $this->actingAs(User::factory()->create(['role' => UserRole::Associado]))
            ->get(route('institutional.statute', ['versao' => $draft->id]))->assertNotFound();

        $this->actingAs($this->staff(UserRole::Operador))
            ->get(route('institutional.statute', ['versao' => $draft->id]))->assertOk()
            ->assertSee('Pré-visualização da equipe')
            ->assertSee('rascunho');
    }

    public function test_pdf_registrado_so_aparece_se_o_documento_for_publico(): void
    {
        $folder = DocumentFolder::create(['name' => 'Estatuto']);
        $document = Document::create([
            'title' => 'Estatuto registrado', 'slug' => 'estatuto-registrado', 'document_folder_id' => $folder->id,
            'external_url' => 'https://exemplo.test/estatuto.pdf', 'visibility' => DocumentVisibility::Members,
        ]);
        $version = $this->draft();
        $version->update(['published_at' => now(), 'document_id' => $document->id]);

        $this->get(route('institutional.statute'))->assertOk()->assertDontSee('PDF registrado');

        $document->update(['visibility' => DocumentVisibility::Public]);
        $this->get(route('institutional.statute'))->assertOk()
            ->assertSee('PDF registrado')
            ->assertSee('https://exemplo.test/estatuto.pdf');
    }

    public function test_so_o_administrador_edita_no_painel(): void
    {
        $this->actingAs($this->staff(UserRole::Gerente))->get('/painel/estatuto')->assertForbidden();
        $this->actingAs($this->staff())->get('/painel/estatuto')->assertOk();
    }

    public function test_publicar_coloca_a_versao_no_site_e_registra_no_historico(): void
    {
        $draft = $this->draft();
        $this->actingAs($this->staff());

        Livewire::test(ListStatuteVersions::class)
            ->callAction(TestAction::make('publish')->table($draft))
            ->assertHasNoActionErrors();

        $this->assertTrue($draft->fresh()->isCurrent());
        $this->assertTrue(AuditLog::query()->where('action', 'statute_version.published')->exists());
        $this->get(route('institutional.statute'))->assertOk()->assertSee('Estatuto Social de 2015');
    }

    public function test_nova_versao_a_partir_da_atual_vira_rascunho_e_a_atual_continua(): void
    {
        $current = $this->draft();
        $current->update(['published_at' => now()]);
        $this->actingAs($this->staff());

        Livewire::test(EditStatuteVersion::class, ['record' => $current->getRouteKey()])
            ->callAction('duplicate')
            ->assertHasNoActionErrors();

        $copy = StatuteVersion::query()->latest('id')->first();
        $this->assertNotTrue($copy->is($current));
        $this->assertTrue($copy->isDraft());
        $this->assertSame($current->body, $copy->body);
        $this->assertTrue($current->fresh()->isCurrent());
    }

    public function test_texto_editado_aparece_no_site(): void
    {
        $version = $this->draft();
        $version->update(['published_at' => now()]);
        $this->actingAs($this->staff());

        $body = "## CAPÍTULO I — Do Teste\n**Art. 1º** - Texto alterado pelo painel.\na) Alínea nova;";
        Livewire::test(EditStatuteVersion::class, ['record' => $version->getRouteKey()])
            ->fillForm(['body' => $body])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->get(route('institutional.statute'))->assertOk()
            ->assertSee('Texto alterado pelo painel.')
            ->assertSee('Do Teste')
            ->assertDontSee('id="art-96"', false);
    }
}
