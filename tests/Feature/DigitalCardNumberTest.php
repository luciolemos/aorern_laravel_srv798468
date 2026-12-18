<?php

namespace Tests\Feature;

use App\Enums\DigitalCardStatus;
use App\Models\DigitalCard;
use App\Models\Member;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DigitalCardNumberTest extends TestCase
{
    use RefreshDatabase;

    public function test_cada_emissao_recebe_o_proximo_numero_e_a_revogada_guarda_o_seu(): void
    {
        $ana = Member::create(['registration' => '2010-10', 'name' => 'Ana', 'cpf' => '52998224725', 'category' => 'efetivo', 'status' => 'ativo']);
        $bia = Member::create(['registration' => '2011-05', 'name' => 'Bia', 'cpf' => '11144477735', 'category' => 'efetivo', 'status' => 'ativo']);

        $primeira = DigitalCard::issueFor($ana);
        $outra = DigitalCard::issueFor($bia);
        $segunda = DigitalCard::issueFor($ana);

        $this->assertSame('000001-AORE/RN', $primeira->code);
        $this->assertSame('000002-AORE/RN', $outra->code);
        $this->assertSame('000003-AORE/RN', $segunda->code);
        $this->assertSame(3, $segunda->number);

        $primeira->refresh();
        $this->assertSame(DigitalCardStatus::Revogada, $primeira->status);
        $this->assertSame('000001-AORE/RN', $primeira->code);
    }

    public function test_numero_aparece_na_validacao(): void
    {
        $ana = Member::create(['registration' => '2010-10', 'name' => 'Ana', 'cpf' => '52998224725', 'category' => 'efetivo', 'status' => 'ativo']);
        $card = DigitalCard::issueFor($ana);

        $this->get(route('card.validate', $card->token))->assertOk()->assertSee('Nº da carteirinha')->assertSee('000001-AORE/RN');
    }
}
