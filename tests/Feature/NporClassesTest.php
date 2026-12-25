<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Filament\Resources\NporClasses\Pages\CreateNporClass;
use App\Models\Member;
use App\Models\NporClass;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class NporClassesTest extends TestCase
{
    use RefreshDatabase;

    private function member(string $cpf, string $year, string $status = 'ativo', string $name = 'Fulano de Tal'): Member
    {
        return Member::create(['registration' => 'R'.$cpf, 'name' => $name, 'cpf' => $cpf, 'npor_year' => $year, 'status' => $status]);
    }

    public function test_linha_do_tempo_junta_turmas_cadastradas_e_anos_dos_associados(): void
    {
        NporClass::create(['year' => '2008', 'name' => 'Turma Tiradentes', 'description' => 'Estágio de selva.']);
        NporClass::create(['year' => '1999', 'name' => 'Turma Oculta', 'is_published' => false]);
        $this->member('52998224725', '2008', name: 'Ana Secreta');
        $this->member('11144477735', '2008');
        $this->member('39053344705', '2008', 'desligado');
        $this->member('15350946056', '2019');
        $this->member('29537914806', '1999');

        $this->get(route('npor-classes'))
            ->assertOk()
            ->assertSeeInOrder(['2019', '2008', 'Turma Tiradentes', 'Estágio de selva.'])
            ->assertSee('2 associados')               // 2008: só os ativos
            ->assertSee('1 associado')                // 2019: sem turma cadastrada, só o ano
            ->assertSee('<details class="group" data-turma>', false)  // 2008 tem texto: a linha abre
            ->assertSee('Turma 2019')
            ->assertDontSee('Turma Oculta')
            ->assertDontSee('turma-1999', false)       // despublicada some, mesmo com associado
            ->assertDontSee('Ana Secreta');            // nunca mostra nomes
    }

    public function test_pagina_vazia_e_link_no_menu(): void
    {
        $this->get(route('npor-classes'))->assertOk()->assertSee('As turmas serão publicadas em breve.');
        $this->get(route('home'))->assertSee(route('npor-classes'));
    }

    public function test_painel_cria_turma(): void
    {
        $this->actingAs(User::factory()->create(['role' => UserRole::Admin, 'app_authentication_secret' => 'JBSWY3DPEHPK3PXP']));

        $this->get('/painel/turmas')->assertOk();

        Livewire::test(CreateNporClass::class)
            ->fillForm(['year' => '2015', 'name' => 'Turma Caxias', 'is_published' => true])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('npor_classes', ['year' => '2015', 'name' => 'Turma Caxias']);
    }
}
