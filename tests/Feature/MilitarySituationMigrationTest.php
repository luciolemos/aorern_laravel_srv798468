<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class MilitarySituationMigrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_migracao_leva_os_textos_livres_para_a_lista(): void
    {
        $values = ['RESERVA DE 2ª CLASSE', 'Reserva não remunerada', 'R/2', 'Convocado como OCT', 'BAIXA EM CAMPANHA', null];
        foreach ($values as $i => $value) {
            DB::table('members')->insert(['registration' => 'X'.$i, 'name' => 'A'.$i, 'cpf' => (string) (10000000000 + $i), 'military_situation' => $value, 'notes' => $i === 4 ? 'Nota antiga.' : null]);
        }

        (require database_path('migrations/2026_12_22_000000_normalize_member_military_situation.php'))->up();

        $members = DB::table('members')->orderBy('id')->get();
        $this->assertSame([
            'Reserva de 2ª Classe (R/2)', 'Reserva de 2ª Classe (R/2)', 'Reserva de 2ª Classe (R/2)',
            'Oficial Combatente Temporário (OCT), em serviço ativo', 'Outra situação', null,
        ], $members->pluck('military_situation')->all());
        $this->assertSame("Nota antiga.\n\nSituação militar informada antes da lista de opções: BAIXA EM CAMPANHA", $members[4]->notes);
    }
}
