<?php

namespace Tests\Feature;

use App\Models\Member;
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
}
