<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Filament\Resources\Members\MemberResource;
use App\Filament\Resources\Members\Pages\ListMembers;
use App\Models\DigitalCard;
use App\Models\Member;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class MemberListCardTest extends TestCase
{
    use RefreshDatabase;

    private function member(string $name, string $cpf): Member
    {
        static $n = 0;

        return Member::create(['registration' => 'T-'.++$n, 'name' => $name, 'cpf' => $cpf, 'status' => 'ativo', 'category' => 'efetivo',
            'phone' => '84900000000', 'email' => strtolower(strtok($name, ' ')).'@example.com']);
    }

    public function test_lista_mostra_contato_e_situacao_da_carteirinha(): void
    {
        $this->actingAs(User::factory()->create(['role' => UserRole::Admin, 'app_authentication_secret' => 'JBSWY3DPEHPK3PXP']));

        $valida = $this->member('Ana Válida', '52998224725');
        DigitalCard::issueFor($valida, today()->addYear());
        $vencendo = $this->member('Bruno Vencendo', '11144477735');
        DigitalCard::issueFor($vencendo, today()->addDays(20));
        $vencida = $this->member('Carla Vencida', '39053344705');
        DigitalCard::issueFor($vencida, today()->subDay());
        $revogada = $this->member('Davi Revogado', '86288366757');
        DigitalCard::issueFor($revogada, today()->addYear())->revoke('Teste');
        $sem = $this->member('Eva Sem', '28625587887');

        $this->assertSame('Válida', MemberResource::cardSummary($valida->fresh())['label']);
        $this->assertSame('Vence em breve', MemberResource::cardSummary($vencendo->fresh())['label']);
        $this->assertSame('Vencida', MemberResource::cardSummary($vencida->fresh())['label']);
        $this->assertSame('Revogada', MemberResource::cardSummary($revogada->fresh())['label']);
        $this->assertSame('Sem carteirinha', MemberResource::cardSummary($sem->fresh())['label']);

        // Nova emissão revoga a anterior: a lista mostra a nova, válida.
        DigitalCard::issueFor($revogada, today()->addYear());
        $this->assertSame('Válida', MemberResource::cardSummary($revogada->fresh())['label']);

        Livewire::test(ListMembers::class)
            ->assertSee('ana@example.com')
            ->assertSee('(84) 90000-0000')
            ->assertSee('Vence em breve')
            ->filterTable('card', 'expiring')->assertCanSeeTableRecords([$vencendo])->assertCanNotSeeTableRecords([$valida, $vencida, $sem])
            ->filterTable('card', 'expired')->assertCanSeeTableRecords([$vencida])->assertCanNotSeeTableRecords([$valida, $vencendo])
            ->filterTable('card', 'none')->assertCanSeeTableRecords([$sem])->assertCanNotSeeTableRecords([$valida])
            ->filterTable('card', 'valid')->assertCanSeeTableRecords([$valida, $revogada])->assertCanNotSeeTableRecords([$vencendo, $vencida, $sem]);
    }

    public function test_filtro_revogada_so_traz_quem_ficou_sem_carteirinha_valida(): void
    {
        $this->actingAs(User::factory()->create(['role' => UserRole::Admin, 'app_authentication_secret' => 'JBSWY3DPEHPK3PXP']));

        $soRevogada = $this->member('Davi Revogado', '86288366757');
        DigitalCard::issueFor($soRevogada, today()->addYear())->revoke('Teste');
        $reemitida = $this->member('Ana Reemitida', '52998224725');
        DigitalCard::issueFor($reemitida, today()->addYear());
        DigitalCard::issueFor($reemitida, today()->addYear());

        Livewire::test(ListMembers::class)
            ->filterTable('card', 'revoked')
            ->assertCanSeeTableRecords([$soRevogada])
            ->assertCanNotSeeTableRecords([$reemitida]);
    }

    public function test_anuidade_de_quem_nao_esta_ativo_nao_aparece_como_cobrada(): void
    {
        $this->actingAs(User::factory()->create(['role' => UserRole::Admin, 'app_authentication_secret' => 'JBSWY3DPEHPK3PXP']));

        $ativo = $this->member('Ana Ativa', '52998224725');
        $falecido = $this->member('Bruno Falecido', '11144477735');
        $falecido->update(['status' => 'falecido']);
        $licenciado = $this->member('Carla Licenciada', '39053344705');
        $licenciado->update(['status' => 'licenciado', 'status_since' => '2026-05-10']);

        $this->assertSame('Não se aplica', MemberResource::inactiveFee($falecido->fresh()->status, null)['label']);
        $this->assertStringContainsString('desde 10/05/2026', MemberResource::inactiveFee($licenciado->fresh()->status, $licenciado->fresh()->status_since)['tooltip']);

        Livewire::test(ListMembers::class)
            ->assertTableColumnStateNotSet('annual_fee', 'Não se aplica', $ativo)
            ->filterTable('status', 'falecido')->assertTableColumnStateSet('annual_fee', 'Não se aplica', $falecido)
            ->filterTable('status', 'licenciado')->assertTableColumnStateSet('annual_fee', 'Sem cobrança', $licenciado);
    }
}
