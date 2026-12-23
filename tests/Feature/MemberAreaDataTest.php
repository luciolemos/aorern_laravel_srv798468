<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\DigitalCard;
use App\Models\Member;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MemberAreaDataTest extends TestCase
{
    use RefreshDatabase;

    public function test_associado_ve_os_proprios_dados_com_documentos_mascarados(): void
    {
        $user = User::factory()->create(['role' => UserRole::Associado, 'email' => 'acesso@example.com']);
        Member::create([
            'user_id' => $user->id, 'registration' => '2010-007', 'name' => 'Fulano de Tal',
            'cpf' => '52998224725', 'rg' => '1234567',
            'birth_date' => '1980-05-17', 'birth_state' => 'PB', 'birth_city' => 'Campina Grande', 'email' => 'cadastro@example.com',
            'mother_name' => 'Maria de Tal', 'father_name' => 'José de Tal',
            'rank' => 'Asp Of', 'war_name' => 'TAL', 'branch' => 'Infantaria',
            'npor_year' => '2010', 'military_number' => '7', 'military_situation' => 'Reserva não remunerada',
            'status' => 'ativo', 'category' => 'efetivo',
        ]);

        $this->actingAs($user)->get(route('member.profile'))->assertOk()
            ->assertSee('Dados pessoais')->assertSee('Dados da formação')
            ->assertSee('***.982.247-**')
            ->assertSee('data-full="529.982.247-25"', false)
            ->assertSee('•••••67')
            ->assertSee('17/05/1980')->assertSee('Campina Grande/PB')
            ->assertSee('cadastro@example.com')->assertSee('acesso@example.com')
            ->assertSee('MARIA DE TAL')->assertSee('JOSÉ DE TAL')
            ->assertSee('Reserva não remunerada')
            ->assertSeeInOrder(['Dados pessoais', 'Dados da formação', 'Plano de chamada']);
    }

    private function memberWithUser(): Member
    {
        $user = User::factory()->create(['role' => UserRole::Associado]);

        return Member::create([
            'user_id' => $user->id, 'registration' => '2010-008', 'name' => 'Beltrano',
            'cpf' => '11144477735', 'status' => 'ativo', 'category' => 'efetivo',
        ]);
    }

    public function test_quadro_da_carteirinha_mostra_numero_expedicao_e_validade(): void
    {
        $member = $this->memberWithUser();
        $member->digitalCards()->delete();
        $card = DigitalCard::issueFor($member, now()->addYear());

        $this->actingAs($member->user)->get(route('member.card'))->assertOk()
            ->assertSee($card->code)
            ->assertSee($card->issued_at->format('d/m/Y'))
            ->assertSee($card->valid_until->format('d/m/Y'))
            ->assertSee('Imprimir');
        $this->get(route('member.area'))->assertOk()->assertSee('Nº '.$card->code);
    }

    public function test_carteirinha_revogada_aparece_com_a_situacao_e_sem_botao(): void
    {
        $member = $this->memberWithUser();
        $member->digitalCards()->delete();
        $card = DigitalCard::issueFor($member);
        $card->revoke('Teste.');

        $this->actingAs($member->user)->get(route('member.card'))->assertOk()
            ->assertSee($card->code)
            ->assertSee('Revogada em '.now()->format('d/m/Y'))
            ->assertSee('Esta carteirinha não vale mais')
            ->assertDontSee('Imprimir');
    }

    public function test_associado_atualiza_o_proprio_endereco(): void
    {
        $member = $this->memberWithUser();

        $this->actingAs($member->user)->put(route('member.update'), [
            'phone' => '(84) 98888-7777', 'postal_code' => '59064-740', 'street' => 'Rua Exemplo',
            'address_number' => '10', 'address_complement' => '', 'district' => 'Centro', 'city' => 'Natal', 'state' => 'RN',
        ])->assertSessionHasNoErrors();

        $member->refresh();
        $this->assertSame(['84988887777', '59064740', 'Rua Exemplo', '10', null, 'Centro'], [$member->phone, $member->postal_code, $member->street, $member->address_number, $member->address_complement, $member->district]);
        $this->get(route('member.profile'))->assertSee('value="59064-740"', false);
    }

    public function test_consulta_de_cep_no_viacep(): void
    {
        \Illuminate\Support\Facades\Http::fake([
            'viacep.com.br/ws/59064740/*' => ['logradouro' => 'Rua Exemplo', 'bairro' => 'Centro', 'localidade' => 'Natal', 'uf' => 'RN'],
            'viacep.com.br/ws/00000000/*' => ['erro' => 'true'],
        ]);

        $this->assertSame(['street' => 'Rua Exemplo', 'district' => 'Centro', 'city' => 'Natal', 'state' => 'RN'], \App\Support\Address::lookup('59064-740'));
        $this->assertNull(\App\Support\Address::lookup('00000-000'));
        $this->assertNull(\App\Support\Address::lookup('123'));
    }
}
