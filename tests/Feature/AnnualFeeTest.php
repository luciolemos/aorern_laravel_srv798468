<?php

namespace Tests\Feature;

use App\Enums\AnnualFee;
use App\Enums\MemberCategory;
use App\Enums\UserRole;
use App\Filament\Resources\Members\Pages\EditMember;
use App\Models\Member;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

/** Anuidade e situação seguindo o Estatuto Social (Art. 9, 10, 11, 23 e 46). */
class AnnualFeeTest extends TestCase
{
    use RefreshDatabase;

    private function member(array $attrs = []): Member
    {
        $user = User::factory()->create(['role' => UserRole::Associado]);

        return Member::create($attrs + [
            'user_id' => $user->id, 'registration' => 'R1', 'name' => 'Associado', 'cpf' => '52998224725',
            'status' => 'ativo', 'category' => 'efetivo', 'joined_on' => '2026-01-10',
        ]);
    }

    public function test_anuidade_e_voto_seguem_a_categoria_do_estatuto(): void
    {
        $this->assertSame(AnnualFee::Obrigatoria, MemberCategory::Efetivo->annualFee());
        $this->assertSame(AnnualFee::Obrigatoria, MemberCategory::Benemerito->annualFee());
        $this->assertSame(AnnualFee::Facultativa, MemberCategory::Fundador->annualFee());
        $this->assertSame(AnnualFee::Facultativa, MemberCategory::Honorario->annualFee());
        $this->assertSame(AnnualFee::Isenta, MemberCategory::Aluno->annualFee());

        $this->assertTrue(MemberCategory::Fundador->canVote());
        $this->assertTrue(MemberCategory::Efetivo->canVote());
        $this->assertFalse(MemberCategory::Honorario->canVote());
        $this->assertFalse(MemberCategory::Aluno->canVote());
    }

    public function test_valor_e_um_decimo_do_salario_minimo_sem_centavos(): void
    {
        config(['site.annual_fee.minimum_wage' => null]);
        $this->assertNull(AnnualFee::amount());
        $this->assertSame('1/10 do salário mínimo vigente', AnnualFee::amountText());

        config(['site.annual_fee.minimum_wage' => '1627']);
        $this->assertSame(162, AnnualFee::amount());
        $this->assertSame('R$ 162 (1/10 do salário mínimo)', AnnualFee::amountText());
    }

    public function test_formulario_exige_a_ciencia_da_anuidade(): void
    {
        Storage::fake('site');
        Storage::fake('private');
        Mail::fake();
        config(['site.annual_fee.minimum_wage' => '1627']);

        $this->get(route('membership.create'))->assertOk()
            ->assertSee('name="annual_fee"', false)
            ->assertSee('R$ 162 (1/10 do salário mínimo)')
            ->assertSee('31 de março de cada ano');

        $this->post(route('membership.store'), [
            'name' => 'João da Silva', 'email' => 'joao@exemplo.com', 'password' => 'Senha12345', 'password_confirmation' => 'Senha12345',
            'cpf' => '529.982.247-25', 'rg' => '1', 'birth_date' => '1990-05-10', 'birth_state' => 'RN', 'birth_city' => 'Mossoró',
            'phone' => '(84) 99999-1234', 'npor_year' => 2010, 'military_number' => '7', 'war_name' => 'Silva', 'rank' => 'Asp Of',
            'branch' => 'Infantaria', 'military_situation' => 'Reserva de 2ª Classe (R/2)',
            'photo' => UploadedFile::fake()->image('foto.jpg', 600, 600),
            'npor_proof' => [UploadedFile::fake()->create('cert.pdf', 200, 'application/pdf')],
            'npor_16bi' => '1', 'terms' => '1',
        ])->assertSessionHasErrors('annual_fee');
    }

    public function test_area_do_associado_mostra_a_anuidade_da_categoria(): void
    {
        $member = $this->member(['category' => 'fundador']);

        $this->actingAs($member->user)->get(route('member.profile'))->assertOk()
            ->assertSee('Anuidade')
            ->assertSee('Facultativa');
        $this->get(route('member.fee'))->assertOk()->assertSee('Para sócio fundador a anuidade é facultativa');
    }

    public function test_situacao_guarda_desde_quando(): void
    {
        $member = $this->member();
        $this->assertSame('2026-01-10', $member->fresh()->status_since->toDateString());

        $this->travel(3)->days();
        $member->update(['status' => 'licenciado']);
        $this->assertTrue($member->fresh()->status_since->isToday());

        $member->update(['status' => 'ativo', 'status_since' => '2026-02-01']);
        $this->assertSame('2026-02-01', $member->fresh()->status_since->toDateString());
    }

    public function test_ficha_do_painel_mostra_anuidade_e_data_da_situacao(): void
    {
        $this->actingAs(User::factory()->create(['role' => UserRole::Admin, 'app_authentication_secret' => 'JBSWY3DPEHPK3PXP']));
        $member = $this->member(['category' => 'aluno']);

        Livewire::test(EditMember::class, ['record' => $member->getKey()])
            ->assertFormFieldExists('status_since')
            ->assertSee('Alunos não pagam até a declaração de Aspirante')
            ->fillForm(['status_since' => '2026-03-01'])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame('2026-03-01', $member->fresh()->status_since->toDateString());
    }

    public function test_provisorio_e_veterano_sairam_da_escolha_de_categoria(): void
    {
        $this->assertSame(['efetivo', 'fundador', 'honorario', 'benemerito', 'aluno'], array_keys(MemberCategory::statutoryOptions()));
        $this->assertTrue(MemberCategory::Veterano->isLegacy());
        $this->assertNotContains(MemberCategory::Veterano, MemberCategory::Efetivo->allowedNext());

        $this->actingAs(User::factory()->create(['role' => UserRole::Admin, 'app_authentication_secret' => 'JBSWY3DPEHPK3PXP']));
        $member = $this->member(['category' => 'provisorio']);

        // Cadastro antigo: o campo abre vazio e exige uma categoria do estatuto.
        Livewire::test(EditMember::class, ['record' => $member->getKey()])
            ->assertFormSet(['category' => null])
            ->assertSee('categoria que não existe no estatuto')
            ->call('save')
            ->assertHasFormErrors(['category' => 'required'])
            ->fillForm(['category' => 'efetivo'])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame(MemberCategory::Efetivo, $member->fresh()->category);
    }
}
