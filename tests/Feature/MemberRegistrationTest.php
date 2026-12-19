<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Filament\Resources\Members\Pages\CreateMember;
use App\Filament\Resources\Members\Pages\EditMember;
use App\Models\Member;
use App\Models\User;
use Livewire\Livewire;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MemberRegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_matricula_usa_ano_e_numero_sem_sigla_de_categoria(): void
    {
        $this->assertSame('2010-10', Member::nextRegistration('2010', '10'));
        $this->assertSame('2010-07', Member::nextRegistration('2010', '7'));
    }

    public function test_matricula_repetida_ganha_sufixo(): void
    {
        Member::create(['registration' => '2010-10', 'name' => 'Ana', 'cpf' => '52998224725', 'category' => 'efetivo', 'status' => 'ativo']);

        $this->assertSame('2010-10/2', Member::nextRegistration('2010', '10'));
    }

    public function test_sem_dados_do_npor_usa_sequencia_assoc(): void
    {
        $this->assertSame('ASSOC-'.now()->format('Y').'-0001', Member::nextRegistration(null, null));
    }

    private function admin(): void
    {
        $this->actingAs(User::factory()->create(['role' => UserRole::Admin, 'app_authentication_secret' => 'JBSWY3DPEHPK3PXP']));
    }

    public function test_cadastro_no_painel_gera_a_matricula_do_ano_e_numero(): void
    {
        $this->admin();

        Livewire::test(CreateMember::class)
            ->fillForm(['name' => 'Ana Lima', 'cpf' => '529.982.247-25', 'npor_year' => '2010', 'military_number' => '10', 'category' => 'efetivo', 'status' => 'ativo'])
            ->assertSee('2010-10')
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertSame('2010-10', Member::sole()->registration);
    }

    public function test_numero_de_aluno_so_aceita_digitos(): void
    {
        $this->admin();

        Livewire::test(CreateMember::class)
            ->fillForm(['name' => 'Ana Lima', 'cpf' => '529.982.247-25', 'npor_year' => '2010', 'military_number' => '10A', 'category' => 'efetivo', 'status' => 'ativo'])
            ->call('create')
            ->assertHasFormErrors(['military_number' => 'regex']);
    }

    public function test_refazer_matricula_depois_de_corrigir_o_numero(): void
    {
        $this->admin();
        $member = Member::create(['registration' => '2010-01', 'name' => 'Ana', 'cpf' => '52998224725', 'npor_year' => '2010', 'military_number' => '10', 'category' => 'efetivo', 'status' => 'ativo']);
        $this->assertTrue($member->registrationIsOutdated());

        Livewire::test(EditMember::class, ['record' => $member->getRouteKey()])
            ->assertActionVisible('refreshRegistration')
            ->callAction('refreshRegistration');

        $this->assertSame('2010-10', $member->fresh()->registration);
        $this->assertFalse($member->fresh()->registrationIsOutdated());

        Livewire::test(EditMember::class, ['record' => $member->getRouteKey()])->assertActionHidden('refreshRegistration');
    }

    public function test_matricula_com_sufixo_nao_e_tida_como_desatualizada(): void
    {
        $member = new Member(['registration' => '2010-10/2', 'npor_year' => '2010', 'military_number' => '10']);
        $this->assertFalse($member->registrationIsOutdated());
    }
}
