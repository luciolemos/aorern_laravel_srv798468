<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Filament\Resources\LinkGroups\Pages\ManageLinkGroups;
use App\Filament\Resources\UsefulLinks\Pages\ManageUsefulLinks;
use App\Models\AuditLog;
use App\Models\LinkGroup;
use App\Models\UsefulLink;
use App\Models\User;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class UsefulLinksTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => UserRole::Admin, 'app_authentication_secret' => 'JBSWY3DPEHPK3PXP']);
    }

    public function test_migracao_traz_os_links_que_ja_existiam(): void
    {
        $this->assertSame(['AORE/RN', 'Exército e Defesa', 'Governo e serviços'], LinkGroup::orderBy('sort')->pluck('name')->all());
        $this->assertSame(6, UsefulLink::count());
    }

    public function test_pagina_lista_os_links_agrupados_na_ordem_do_painel(): void
    {
        $group = LinkGroup::create(['name' => 'AOREs do Brasil']);
        UsefulLink::create(['link_group_id' => $group->id, 'title' => 'AORE/PE · Recife', 'url' => 'https://www.exemplo.org.br/aorepe', 'description' => 'Associação de Pernambuco.']);
        UsefulLink::create(['link_group_id' => $group->id, 'title' => 'Link escondido', 'url' => 'https://escondido.exemplo.org', 'is_active' => false]);
        $empty = LinkGroup::create(['name' => 'Grupo sem links']);

        $this->get(route('institutional.show', 'links'))
            ->assertOk()
            ->assertSeeInOrder(['AORE/RN', 'Exército e Defesa', 'Governo e serviços', 'AOREs do Brasil'])
            ->assertSee('AORE/PE · Recife')
            ->assertSee('exemplo.org.br')
            ->assertSee('@16bimtz · instagram.com')
            ->assertSee('gov.br/defesa')
            ->assertSee('data-link-search', false)
            ->assertSee('>07<', false) // total de links visíveis no destaque do topo
            ->assertDontSee('Link escondido')
            ->assertDontSee($empty->name);
    }

    public function test_painel_cadastra_link_no_fim_da_lista(): void
    {
        $this->actingAs($this->admin());
        $group = LinkGroup::create(['name' => 'AOREs do Brasil']);

        Livewire::test(ManageUsefulLinks::class)
            ->callAction('create', ['title' => 'AORE/PB', 'link_group_id' => $group->id, 'url' => 'https://aorepb.exemplo.org', 'is_active' => true])
            ->assertHasNoActionErrors();

        $link = UsefulLink::where('title', 'AORE/PB')->firstOrFail();
        $this->assertSame(7, $link->sort); // entra no fim da lista
        $this->assertTrue(AuditLog::where('action', 'useful_link.created')->exists());
    }

    public function test_painel_recusa_endereco_invalido(): void
    {
        $this->actingAs($this->admin());

        Livewire::test(ManageUsefulLinks::class)
            ->callAction('create', ['title' => 'Ruim', 'link_group_id' => LinkGroup::first()->id, 'url' => 'javascript:alert(1)'])
            ->assertHasActionErrors(['url' => 'regex']);

        Livewire::test(ManageUsefulLinks::class)
            ->callAction('create', ['title' => 'Interno', 'link_group_id' => LinkGroup::first()->id, 'url' => '/contato'])
            ->assertHasNoActionErrors();

        $this->assertSame(url('/contato'), UsefulLink::where('title', 'Interno')->first()->href());
    }

    public function test_grupo_com_links_nao_e_excluido(): void
    {
        $this->actingAs($this->admin());
        $group = LinkGroup::where('name', 'AORE/RN')->first();

        Livewire::test(ManageLinkGroups::class)
            ->callAction(TestAction::make('delete')->table($group));

        $this->assertModelExists($group);

        $empty = LinkGroup::create(['name' => 'Vazio']);
        Livewire::test(ManageLinkGroups::class)
            ->callAction(TestAction::make('delete')->table($empty));

        $this->assertModelMissing($empty);
    }
}
