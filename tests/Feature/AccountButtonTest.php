<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Member;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccountButtonTest extends TestCase
{
    use RefreshDatabase;

    private function associado(?string $photo): User
    {
        $user = User::factory()->create(['role' => UserRole::Associado]);
        Member::create(['user_id' => $user->id, 'registration' => '2010-10', 'name' => 'Ana', 'cpf' => '52998224725', 'status' => 'ativo', 'photo' => $photo]);

        return $user;
    }

    public function test_associado_com_foto_ve_a_foto_no_botao_minha_area(): void
    {
        $this->actingAs($this->associado('uploads/associados/ana.webp'))
            ->get(route('home'))->assertOk()
            ->assertSee('Minha área')
            ->assertSee('uploads/associados/ana.webp');
    }

    public function test_associado_sem_foto_ve_o_icone(): void
    {
        $html = $this->actingAs($this->associado(null))->get(route('home'))->assertOk()->assertSee('Minha área')->getContent();

        $this->assertStringNotContainsString('rounded-full object-cover ring-2', $html);
    }

    public function test_equipe_ve_o_botao_painel_sem_foto(): void
    {
        $this->actingAs(User::factory()->create(['role' => UserRole::Admin]))
            ->get(route('home'))->assertOk()->assertSee('Painel')->assertDontSee('Minha área');
    }
}
