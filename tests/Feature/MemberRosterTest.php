<?php

namespace Tests\Feature;

use App\Enums\BoardTermStatus;
use App\Enums\UserRole;
use App\Filament\Resources\Members\Pages\EditMember;
use App\Models\BoardPosition;
use App\Models\BoardTerm;
use App\Models\Member;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Livewire\Livewire;
use Tests\TestCase;

class MemberRosterTest extends TestCase
{
    use RefreshDatabase;

    private int $n = 0;

    private function member(array $attrs = [], bool $withUser = false): Member
    {
        $user = $withUser ? User::factory()->create(['role' => UserRole::Associado]) : null;

        return Member::create($attrs + [
            'user_id' => $user?->id,
            'registration' => 'R'.(++$this->n),
            'name' => 'Associado '.$this->n,
            'cpf' => str_pad((string) $this->n, 11, '0', STR_PAD_LEFT),
            'status' => 'ativo',
            'category' => 'efetivo',
            'npor_year' => '2010',
        ]);
    }

    public function test_visitante_vai_para_o_login(): void
    {
        $this->get(route('member.roster'))->assertRedirect(route('login'));
    }

    public function test_so_associado_ativo_ve_o_carometro(): void
    {
        $inactive = $this->member(['status' => 'desligado'], withUser: true);
        $this->actingAs($inactive->user)->get(route('member.roster'))->assertForbidden();

        $active = $this->member(withUser: true);
        $this->actingAs($active->user)->get(route('member.roster'))->assertOk()
            ->assertSee('Você não aparece no carômetro')
            ->assertSee('Nenhum associado aparece no carômetro ainda');
    }

    public function test_mostra_so_quem_autorizou_por_turma_e_numero_de_aluno(): void
    {
        $viewer = $this->member(['war_name' => 'LEMOS', 'rank' => 'Cap', 'military_number' => '12', 'share_with_members' => true], withUser: true);
        $this->member(['war_name' => 'SOUZA', 'rank' => 'Ten', 'military_number' => '3', 'branch' => 'Artilharia', 'share_with_members' => true]);
        $this->member(['war_name' => 'NOVATO', 'rank' => 'Asp', 'npor_year' => '2015', 'military_number' => '40', 'share_with_members' => true]);
        $this->member(['war_name' => 'ANTIGO', 'rank' => 'Ten', 'npor_year' => '1995', 'share_with_members' => true]);
        $this->member(['war_name' => 'SEMANO', 'rank' => 'Ten', 'npor_year' => null, 'share_with_members' => true]);
        $this->member(['war_name' => 'OCULTO', 'rank' => 'Ten', 'share_with_members' => false]);
        $this->member(['war_name' => 'DESLIGADO', 'rank' => 'Ten', 'status' => 'desligado', 'share_with_members' => true]);

        $this->actingAs($viewer->user)->get(route('member.roster'))->assertOk()
            ->assertSeeInOrder(['Turma NPOR 2015', 'NOVATO', 'Turma NPOR 2010', 'MINHA TURMA', 'SOUZA', 'LEMOS', 'Turma NPOR 1995', 'ANTIGO', 'Turma não informada', 'SEMANO'])
            ->assertSee('NPOR 2010 (minha turma)')
            ->assertSee('VOCÊ')
            ->assertDontSee('OCULTO')->assertDontSee('DESLIGADO')
            ->assertDontSee('Você não aparece no carômetro');
    }

    public function test_mostra_cargo_na_diretoria_em_exercicio_e_whatsapp_so_se_autorizado(): void
    {
        $viewer = $this->member(withUser: true);
        $chefe = $this->member(['war_name' => 'CHEFE', 'rank' => 'Maj', 'share_with_members' => true, 'share_phone_with_members' => true, 'phone' => '(84) 99999-0001']);
        $calado = $this->member(['war_name' => 'CALADO', 'rank' => 'Ten', 'share_with_members' => true, 'share_phone_with_members' => false, 'phone' => '(84) 99999-0002']);

        $current = BoardTerm::create(['status' => BoardTermStatus::Active, 'starts_on' => '2025-01-01']);
        $old = BoardTerm::create(['status' => BoardTermStatus::Archived, 'starts_on' => '2019-01-01', 'ends_on' => '2021-12-31']);
        $current->memberships()->create(['board_position_id' => BoardPosition::create(['name' => 'Presidente'])->id, 'member_id' => $chefe->id]);
        $old->memberships()->create(['board_position_id' => BoardPosition::create(['name' => 'Tesoureiro'])->id, 'member_id' => $calado->id]);

        $this->actingAs($viewer->user)->get(route('member.roster'))->assertOk()
            ->assertSee('Presidente')->assertDontSee('Tesoureiro')
            ->assertSee('Chamar Maj CHEFE no WhatsApp')
            ->assertDontSee('Chamar Ten CALADO no WhatsApp')
            ->assertDontSee('99999-0002');
    }

    public function test_area_do_associado_tem_o_link_do_carometro(): void
    {
        $viewer = $this->member(withUser: true);

        $this->actingAs($viewer->user)->get(route('member.area'))->assertOk()->assertSee(route('member.roster'));
        $this->get(route('member.classmates'))->assertOk()->assertSee('Você não aparece nestas listas nem no carômetro');
    }

    public function test_falecido_segue_no_carometro_in_memoriam(): void
    {
        Carbon::setTestNow('2026-03-10 09:00:00');
        $viewer = $this->member(withUser: true);
        $this->member(['war_name' => 'SAUDOSO', 'rank' => 'Cap', 'military_number' => '9', 'branch' => 'Cavalaria', 'status' => 'falecido', 'birth_date' => '1960-03-20',
            'share_with_members' => true, 'share_phone_with_members' => true, 'phone' => '(84) 99999-0003']);
        $this->member(['war_name' => 'SEMAUTORIZACAO', 'rank' => 'Ten', 'status' => 'falecido']);
        $this->member(['war_name' => 'FAMILIAAUTORIZOU', 'rank' => 'Ten', 'status' => 'falecido', 'memorial_consent' => true]);
        $this->member(['war_name' => 'LICENCIADO', 'rank' => 'Ten', 'status' => 'licenciado', 'share_with_members' => true, 'memorial_consent' => true]);

        $this->actingAs($viewer->user)->get(route('member.roster'))->assertOk()
            ->assertSee('Cap SAUDOSO')->assertSee('IN MEMORIAM')->assertSeeInOrder(['Nº 9 · ', 'Cavalaria'])
            ->assertSee('Ten FAMILIAAUTORIZOU')
            ->assertDontSee('SEMAUTORIZACAO')->assertDontSee('LICENCIADO')
            ->assertDontSee('Chamar Cap SAUDOSO no WhatsApp');

        // Fora dos aniversariantes e de Minha turma.
        $this->actingAs($viewer->user)->get(route('member.classmates'))->assertOk()->assertDontSee('SAUDOSO');
    }

    public function test_secretaria_marca_o_consentimento_da_familia_so_para_falecido(): void
    {
        $this->actingAs(User::factory()->create(['role' => UserRole::Admin, 'app_authentication_secret' => 'JBSWY3DPEHPK3PXP']));
        $member = $this->member(['cpf' => '52998224725', 'status' => 'ativo', 'birth_state' => 'RN', 'birth_city' => 'Natal', 'state' => 'RN', 'city' => 'Natal']);

        Livewire::test(EditMember::class, ['record' => $member->getKey()])
            ->assertFormFieldHidden('memorial_consent')
            ->fillForm(['status' => 'falecido'])
            ->assertFormFieldVisible('memorial_consent')
            ->fillForm(['memorial_consent' => true])
            ->call('save')
            ->assertHasNoFormErrors();

        $member->refresh();
        $this->assertTrue($member->memorial_consent);
        $this->assertNotNull($member->memorial_consent_at);
    }
}
