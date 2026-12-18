<?php

namespace Tests\Unit;

use App\Models\Member;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UppercasesNamesTest extends TestCase
{
    use RefreshDatabase;

    public function test_nomes_sao_gravados_em_maiusculas(): void
    {
        $member = Member::create([
            'registration' => 'X1', 'cpf' => '11144477735',
            'name' => '  joão  da silva d\'ávila ', 'mother_name' => 'maria das dores',
            'father_name' => '', 'war_name' => 'L. Lemos',
        ])->fresh();

        $this->assertSame('JOÃO DA SILVA D\'ÁVILA', $member->name);
        $this->assertSame('MARIA DAS DORES', $member->mother_name);
        $this->assertNull($member->father_name);
        $this->assertSame('L. LEMOS', $member->war_name);
    }
}
