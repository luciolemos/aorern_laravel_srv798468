<?php

namespace Tests\Feature;

use App\Enums\BoardTermStatus;
use App\Models\BoardPosition;
use App\Models\BoardTerm;
use App\Models\Member;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class BoardTermTitleTest extends TestCase
{
    use RefreshDatabase;

    public function test_migracao_apaga_nomes_que_so_repetem_os_anos(): void
    {
        $migration = require database_path('migrations/2026_12_21_000002_board_term_name_is_slate_name.php');
        $migration->down();

        $names = ['Diretoria 2019 - 2020', 'Diretoria 2025–2027', 'Mandato 2021/2022', 'Diretoria 2026', 'AORE/RN unida, jamais será vencida'];
        foreach ($names as $i => $name) {
            DB::table('board_terms')->insert(['name' => $name, 'status' => 'archived', 'starts_on' => (2000 + $i).'-01-01']);
        }

        $migration->up();

        $this->assertSame([null, null, null, null, 'AORE/RN unida, jamais será vencida'], DB::table('board_terms')->orderBy('id')->pluck('name')->all());
    }

    public function test_site_mostra_o_periodo_pelas_datas_e_a_chapa_quando_houver(): void
    {
        $current = BoardTerm::create(['name' => 'AORE/RN unida, jamais será vencida', 'status' => BoardTermStatus::Active, 'starts_on' => '2025-01-01', 'ends_on' => '2026-12-31']);
        BoardTerm::create(['status' => BoardTermStatus::Archived, 'starts_on' => '2023-01-01', 'ends_on' => '2024-12-31']);
        BoardTerm::create(['name' => 'Tradição e camaradagem', 'status' => BoardTermStatus::Archived, 'starts_on' => '2019-01-01', 'ends_on' => '2021-01-15']);
        $member = Member::create(['registration' => '2010-07', 'name' => 'FULANO DE TAL', 'cpf' => '52998224725', 'status' => 'ativo']);
        $current->memberships()->create(['board_position_id' => BoardPosition::create(['name' => 'Presidente'])->id, 'member_id' => $member->id]);

        $this->get(route('board'))->assertOk()
            ->assertSee('Mandato 2025–2026 · Chapa &quot;AORE/RN unida, jamais será vencida&quot;', false)
            ->assertSeeInOrder(['Mandatos anteriores', 'Mandato 2023–2024', 'Mandato 2019–2021', 'Chapa “Tradição e camaradagem”'])
            ->assertDontSee('Diretoria 2025');

        $this->get(route('home'))->assertOk()
            ->assertSee('MANDATO 2025–2026')
            ->assertSee('Chapa “AORE/RN unida, jamais será vencida”', false);
    }

    public function test_periodo_de_um_ano_so_mostra_o_ano(): void
    {
        $this->assertSame('Mandato 2026', (new BoardTerm(['starts_on' => '2026-01-01', 'ends_on' => '2026-12-31']))->title());
        $this->assertSame('Mandato 2026', (new BoardTerm(['starts_on' => '2026-01-01']))->title());
    }
}
