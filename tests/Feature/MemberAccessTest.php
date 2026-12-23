<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Filament\Resources\Members\Pages\EditMember;
use App\Models\Member;
use App\Models\User;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class MemberAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_criar_acesso_cria_a_conta_do_associado(): void
    {
        $this->actingAs(User::factory()->create(['role' => UserRole::Admin, 'app_authentication_secret' => 'JBSWY3DPEHPK3PXP']));
        $member = Member::create(['registration' => 'ASSOC-1', 'name' => 'Fulano de Tal', 'cpf' => '52998224725', 'status' => 'ativo', 'email' => 'fulano@example.com']);

        Livewire::test(EditMember::class, ['record' => $member->getKey()])
            ->mountAction('createAccess')
            ->setActionData(['email' => 'fulano@example.com', 'password' => 'senha-provisoria'])
            ->callMountedAction()
            ->assertHasNoActionErrors()
            ->assertNotified('Acesso criado');

        $user = $member->refresh()->user;
        $this->assertNotNull($user);
        $this->assertSame(UserRole::Associado, $user->role);
        $this->assertFalse($user->canAccessPanel(filament()->getPanel('admin')));
    }

    public function test_criar_acesso_recusa_email_de_outra_conta(): void
    {
        $this->actingAs(User::factory()->create(['role' => UserRole::Admin, 'app_authentication_secret' => 'JBSWY3DPEHPK3PXP']));
        User::factory()->create(['email' => 'ocupado@example.com']);
        $member = Member::create(['registration' => 'ASSOC-1', 'name' => 'Fulano de Tal', 'cpf' => '52998224725', 'status' => 'ativo']);

        Livewire::test(EditMember::class, ['record' => $member->getKey()])
            ->mountAction('createAccess')
            ->setActionData(['email' => 'ocupado@example.com', 'password' => 'senha-provisoria'])
            ->callMountedAction()
            ->assertHasActionErrors(['email' => 'unique']);

        $this->assertNull($member->refresh()->user_id);
    }

    public function test_cidade_de_nascimento_e_do_endereco_seguem_a_uf(): void
    {
        $this->actingAs(User::factory()->create(['role' => UserRole::Admin, 'app_authentication_secret' => 'JBSWY3DPEHPK3PXP']));
        $member = Member::create(['registration' => 'ASSOC-1', 'name' => 'Fulano de Tal', 'cpf' => '52998224725', 'status' => 'ativo', 'category' => 'efetivo',
            'birth_state' => 'RN', 'birth_city' => 'Cidade Digitada', 'state' => 'RN', 'city' => 'Natal']);

        Livewire::test(EditMember::class, ['record' => $member->getKey()])
            ->assertFormFieldExists('birth_city', fn ($field) => array_key_exists('Cidade Digitada', $field->getOptions()) && array_key_exists('Mossoró', $field->getOptions()))
            ->fillForm(['birth_state' => 'PB'])
            ->assertFormSet(['birth_city' => null])
            ->assertFormFieldExists('birth_city', fn ($field) => array_key_exists('Campina Grande', $field->getOptions()) && ! array_key_exists('Mossoró', $field->getOptions()))
            ->fillForm(['birth_city' => 'Campina Grande'])
            ->call('save')
            ->assertHasNoFormErrors();

        $member->refresh();
        $this->assertSame(['PB', 'Campina Grande', 'RN', 'Natal'], [$member->birth_state, $member->birth_city, $member->state, $member->city]);
    }

    public function test_corrigir_ano_do_npor_refaz_a_matricula_e_leva_para_a_turma_certa(): void
    {
        $this->actingAs(User::factory()->create(['role' => UserRole::Admin, 'app_authentication_secret' => 'JBSWY3DPEHPK3PXP']));
        $member = Member::create(['registration' => '1987-09', 'name' => 'Fulano de Tal', 'cpf' => '52998224725', 'status' => 'ativo', 'category' => 'efetivo',
            'npor_year' => '1987', 'military_number' => '9', 'war_name' => 'FULANO', 'rank' => 'Asp Of', 'share_with_members' => true]);

        Livewire::test(EditMember::class, ['record' => $member->getKey()])
            ->fillForm(['npor_year' => '2010'])
            ->call('save')
            ->assertHasNoFormErrors()
            ->assertNotified('Matrícula atualizada: 1987-09 → 2010-09');

        $this->assertSame('2010-09', $member->refresh()->registration);

        $colega = User::factory()->create(['role' => UserRole::Associado]);
        Member::create(['user_id' => $colega->id, 'registration' => '2010-10', 'name' => 'Colega', 'cpf' => '11144477735', 'status' => 'ativo', 'category' => 'efetivo', 'npor_year' => '2010', 'military_number' => '10']);
        $this->actingAs($colega)->get(route('member.classmates'))->assertOk()->assertSee('FULANO');
    }

    public function test_salvar_sem_mudar_ano_nem_numero_nao_mexe_na_matricula(): void
    {
        $this->actingAs(User::factory()->create(['role' => UserRole::Admin, 'app_authentication_secret' => 'JBSWY3DPEHPK3PXP']));
        $member = Member::create(['registration' => '2010-09', 'name' => 'Fulano de Tal', 'cpf' => '52998224725', 'status' => 'ativo', 'category' => 'efetivo', 'npor_year' => '2010', 'military_number' => '9']);

        Livewire::test(EditMember::class, ['record' => $member->getKey()])
            ->fillForm(['war_name' => 'OUTRO'])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame('2010-09', $member->refresh()->registration);
    }
}
