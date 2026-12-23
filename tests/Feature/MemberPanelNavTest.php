<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Member;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

/** Painel do associado: menu lateral, páginas por assunto e o que cada situação enxerga. */
class MemberPanelNavTest extends TestCase
{
    use RefreshDatabase;

    private function member(array $attrs = []): Member
    {
        $user = User::factory()->create(['role' => UserRole::Associado]);

        return Member::create($attrs + [
            'user_id' => $user->id, 'registration' => '2010-0'.$user->id, 'name' => 'ASSOCIADO '.$user->id,
            'cpf' => str_pad((string) $user->id, 11, '0', STR_PAD_LEFT),
            'status' => 'ativo', 'category' => 'efetivo', 'joined_on' => '2026-01-10', 'npor_year' => '2010',
        ]);
    }

    public function test_ativo_abre_todas_as_paginas_do_menu(): void
    {
        $member = $this->member();
        $this->actingAs($member->user);

        $pages = ['member.area', 'member.profile', 'member.card', 'member.fee', 'member.accounts', 'member.documents', 'member.roster', 'member.classmates', 'member.account'];
        $menu = $this->get(route('member.area'))->assertOk();
        foreach ($pages as $page) {
            $menu->assertSee(route($page), false);
            $this->get(route($page))->assertOk()->assertSee('Menu da área');
        }
        $menu->assertSeeInOrder(['Meu cadastro', 'Associação', 'Entre associados', 'Conta']);
    }

    public function test_licenciado_ve_so_o_que_e_dele(): void
    {
        $member = $this->member(['status' => 'licenciado']);
        $this->actingAs($member->user);

        $this->get(route('member.area'))->assertOk()
            ->assertSee(route('member.profile'))->assertSee(route('member.card'))->assertSee(route('member.account'))
            ->assertDontSee(route('member.fee'))->assertDontSee(route('member.accounts'))->assertDontSee(route('member.roster'));

        foreach (['member.fee', 'member.accounts', 'member.documents', 'member.roster', 'member.classmates'] as $page) {
            $this->get(route($page))->assertForbidden();
        }
    }

    public function test_conta_sem_cadastro_ve_inicio_e_senha(): void
    {
        $user = User::factory()->create(['role' => UserRole::Associado]);
        $this->actingAs($user)->get(route('member.area'))->assertOk()->assertSee('Sua conta ainda não está ligada');
        $this->get(route('member.account'))->assertOk()->assertSee('Trocar senha');
        $this->get(route('member.profile'))->assertNotFound();
    }

    public function test_inicio_avisa_anuidade_vencida_e_o_menu_marca(): void
    {
        config(['site.annual_fee.start_year' => 2027]);
        Carbon::setTestNow('2027-04-10 10:00');
        $member = $this->member();

        $this->actingAs($member->user)->get(route('member.area'))->assertOk()
            ->assertSee('Anuidade de 2027 vencida sem pagamento')
            ->assertSee('Pagar a anuidade')
            ->assertSee('Em atraso');

        Carbon::setTestNow();
    }

    public function test_endereco_antigo_com_ancora_leva_a_pagina_nova(): void
    {
        $this->actingAs($this->member()->user)->get(route('member.area'))->assertOk()
            ->assertSee("'#anuidade': ".json_encode(route('member.fee')), false);
    }
}
