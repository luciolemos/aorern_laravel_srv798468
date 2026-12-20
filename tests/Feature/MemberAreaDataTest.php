<?php

namespace Tests\Feature;

use App\Enums\UserRole;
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
            'cpf' => '52998224725', 'rg' => '1234567', 'cam' => '9876543',
            'birth_date' => '1980-05-17', 'email' => 'cadastro@example.com',
            'mother_name' => 'Maria de Tal', 'father_name' => 'José de Tal',
            'rank' => 'Asp Of', 'war_name' => 'TAL', 'branch' => 'Infantaria',
            'npor_year' => '2010', 'military_number' => '7', 'military_situation' => 'Reserva não remunerada',
            'status' => 'ativo', 'category' => 'efetivo',
        ]);

        $this->actingAs($user)->get(route('member.area'))->assertOk()
            ->assertSee('Dados pessoais')->assertSee('Dados militares')
            ->assertSee('***.982.247-**')
            ->assertSee('data-full="529.982.247-25"', false)
            ->assertSee('•••••67')
            ->assertSee('17/05/1980')
            ->assertSee('cadastro@example.com')->assertSee('acesso@example.com')
            ->assertSee('MARIA DE TAL')->assertSee('JOSÉ DE TAL')
            ->assertSee('Reserva não remunerada');
    }
}
