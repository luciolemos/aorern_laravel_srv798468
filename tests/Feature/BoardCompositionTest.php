<?php

namespace Tests\Feature;

use App\Enums\BoardTermStatus;
use App\Enums\UserRole;
use App\Filament\Resources\BoardTerms\Pages\EditBoardTerm;
use App\Filament\Resources\BoardTerms\RelationManagers\MembershipsRelationManager;
use App\Models\BoardPosition;
use App\Models\BoardTerm;
use App\Models\Member;
use App\Models\User;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

/** Composição do mandato: vagas por cargo, um cargo por associado, ordem no site. */
class BoardCompositionTest extends TestCase
{
    use RefreshDatabase;

    private BoardTerm $term;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create(['role' => UserRole::Admin, 'app_authentication_secret' => 'JBSWY3DPEHPK3PXP']));
        $this->term = BoardTerm::create(['name' => 'Diretoria 2025–2027', 'status' => BoardTermStatus::Active, 'starts_on' => '2025-01-01']);
    }

    private function member(string $name, string $cpf): Member
    {
        static $n = 0;

        return Member::create(['registration' => 'X'.++$n, 'name' => $name, 'cpf' => $cpf, 'status' => 'ativo', 'category' => 'efetivo']);
    }

    private function add(BoardPosition $position, Member $member)
    {
        return Livewire::test(MembershipsRelationManager::class, ['ownerRecord' => $this->term, 'pageClass' => EditBoardTerm::class])
            ->callAction(TestAction::make('create')->table(), data: ['board_position_id' => $position->id, 'member_id' => $member->id]);
    }

    /** Opções do campo Cargo, como o formulário as mostra. */
    private function positionOptions(): array
    {
        $manager = Livewire::test(MembershipsRelationManager::class, ['ownerRecord' => $this->term, 'pageClass' => EditBoardTerm::class])->instance();

        return (fn () => $this->positionOptions(null))->call($manager);
    }

    public function test_cargo_com_varias_vagas_aceita_ate_o_limite(): void
    {
        $conselheiro = BoardPosition::create(['name' => 'Conselheiro Fiscal', 'group' => 'Conselho fiscal', 'seats' => 2, 'sort' => 10]);

        $this->add($conselheiro, $this->member('Ana', '52998224725'))->assertHasNoActionErrors();

        $this->assertSame('Conselheiro Fiscal (1 de 2 vagas livres)', $this->positionOptions()['Conselho fiscal'][$conselheiro->id]);

        $this->add($conselheiro, $this->member('Beto', '11144477735'))->assertHasNoActionErrors();

        $this->assertSame('Conselheiro Fiscal (ocupado)', $this->positionOptions()['Conselho fiscal'][$conselheiro->id]);

        $this->add($conselheiro, $this->member('Caio', '39053344705'))->assertHasActionErrors(['board_position_id']);

        $this->assertSame(2, $this->term->memberships()->count());
    }

    public function test_cargo_de_uma_vaga_e_associado_repetido_sao_recusados(): void
    {
        $presidente = BoardPosition::create(['name' => 'Presidente', 'sort' => 1]);
        $secretario = BoardPosition::create(['name' => 'Secretário', 'sort' => 2]);
        $ana = $this->member('Ana', '52998224725');

        $this->add($presidente, $ana)->assertHasNoActionErrors();
        $this->add($presidente, $this->member('Beto', '11144477735'))->assertHasActionErrors(['board_position_id']);
        $this->add($secretario, $ana)->assertHasActionErrors(['member_id']);
    }

    public function test_ordem_segue_o_cargo_mesmo_ao_trocar_de_cargo(): void
    {
        $presidente = BoardPosition::create(['name' => 'Presidente', 'sort' => 1]);
        $tesoureiro = BoardPosition::create(['name' => 'Tesoureiro', 'sort' => 5]);
        $this->add($presidente, $this->member('Ana', '52998224725'))->assertHasNoActionErrors();
        $seat = $this->term->memberships()->sole();
        $this->assertSame(1, $seat->sort);

        Livewire::test(MembershipsRelationManager::class, ['ownerRecord' => $this->term, 'pageClass' => EditBoardTerm::class])
            ->callAction(TestAction::make('edit')->table($seat), data: ['board_position_id' => $tesoureiro->id])
            ->assertHasNoActionErrors();

        $this->assertSame(5, $seat->fresh()->sort);
    }

    public function test_site_avisa_quando_mandato_ainda_nao_tem_composicao(): void
    {
        $this->get('/diretoria')->assertOk()->assertSee('A composição deste mandato será publicada em breve.');
    }
}
