<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\DigitalCard;
use App\Models\Member;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class MemberCommunityTest extends TestCase
{
    use RefreshDatabase;

    private int $cpf = 0;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow('2026-03-10 09:00:00');
    }

    private function member(array $attrs = [], bool $withUser = false): Member
    {
        $user = $withUser ? User::factory()->create(['role' => UserRole::Associado]) : null;

        return Member::create($attrs + [
            'user_id' => $user?->id,
            'registration' => 'R'.(++$this->cpf),
            'name' => 'Associado '.$this->cpf,
            'cpf' => str_pad((string) $this->cpf, 11, '0', STR_PAD_LEFT),
            'status' => 'ativo',
            'category' => 'efetivo',
            'npor_year' => '2010',
        ]);
    }

    public function test_listas_mostram_so_quem_autorizou_e_sem_o_ano_de_nascimento(): void
    {
        $viewer = $this->member(['war_name' => 'LEMOS', 'rank' => 'Cap'], withUser: true);
        $this->member(['war_name' => 'SOUZA', 'rank' => 'Ten', 'birth_date' => '1988-03-23', 'military_number' => '7', 'branch' => 'Artilharia', 'share_with_members' => true]);
        $this->member(['war_name' => 'OCULTO', 'rank' => 'Ten', 'birth_date' => '1989-03-15', 'share_with_members' => false]);
        $this->member(['war_name' => 'OUTRATURMA', 'rank' => 'Ten', 'birth_date' => '1990-03-05', 'npor_year' => '2011', 'share_with_members' => true]);
        $this->member(['war_name' => 'DESLIGADO', 'rank' => 'Ten', 'birth_date' => '1990-03-06', 'status' => 'desligado', 'share_with_members' => true]);

        $this->actingAs($viewer->user)->get(route('member.area'))->assertOk()
            ->assertSee('Aniversariantes de março')
            ->assertSeeInOrder(['OUTRATURMA', '05/03', 'SOUZA', '23/03'])
            ->assertSee('Nº 7')->assertSee('Artilharia')
            ->assertDontSee('OCULTO')->assertDontSee('DESLIGADO')
            ->assertDontSee('1988')
            ->assertSee('Você não aparece nestas listas');
    }

    public function test_minha_turma_so_tem_colegas_do_mesmo_ano(): void
    {
        $viewer = $this->member(withUser: true);
        $this->member(['war_name' => 'OUTRATURMA', 'rank' => 'Ten', 'npor_year' => '2011', 'share_with_members' => true]);

        $this->actingAs($viewer->user)->get(route('member.area'))->assertOk()
            ->assertSee('Nenhum colega da turma de 2010 aparece aqui ainda');
    }

    public function test_associado_liga_e_desliga_a_participacao(): void
    {
        $viewer = $this->member(withUser: true);

        $this->actingAs($viewer->user)->put(route('member.privacy'), ['share_with_members' => '1'])->assertRedirect();
        $viewer->refresh();
        $this->assertTrue($viewer->share_with_members);
        $this->assertSame('2026-03-10', $viewer->share_with_members_at->toDateString());

        $this->actingAs($viewer->user)->put(route('member.privacy'), ['share_with_members' => '0']);
        $viewer->refresh();
        $this->assertFalse($viewer->share_with_members);
        $this->assertNull($viewer->share_with_members_at);
    }

    public function test_associado_inativo_nao_ve_as_listas(): void
    {
        $viewer = $this->member(['status' => 'licenciado'], withUser: true);

        $this->actingAs($viewer->user)->get(route('member.area'))->assertOk()->assertDontSee('Aniversariantes de');
    }

    public function test_parabens_no_dia_do_aniversario(): void
    {
        $viewer = $this->member(['war_name' => 'LEMOS', 'rank' => 'Cap', 'birth_date' => '1985-03-10'], withUser: true);

        $this->actingAs($viewer->user)->get(route('member.area'))->assertOk()->assertSee('Feliz aniversário, Cap LEMOS!');
    }

    public function test_aviso_de_carteirinha_a_vencer_e_vencida(): void
    {
        $viewer = $this->member(withUser: true);

        DigitalCard::issueFor($viewer, Carbon::parse('2026-04-30'));
        $this->actingAs($viewer->user)->get(route('member.area'))->assertSee('Sua carteirinha vence em 51 dias.');

        DigitalCard::issueFor($viewer, Carbon::parse('2026-07-30'));
        $this->actingAs($viewer->user)->get(route('member.area'))->assertDontSee('Sua carteirinha vence');

        $viewer->digitalCards()->latest('id')->first()->update(['valid_until' => '2026-03-01']);
        $this->actingAs($viewer->user)->get(route('member.area'))->assertSee('Sua carteirinha venceu em 01/03/2026.');
    }
}
