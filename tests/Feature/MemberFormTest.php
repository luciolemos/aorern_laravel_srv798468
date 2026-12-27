<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Filament\Resources\Members\Pages\CreateMember;
use App\Filament\Resources\Members\Pages\ListMembers;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

/** Ficha cadastral em branco: a secretaria imprime, colhe os dados à mão e cadastra no painel. */
class MemberFormTest extends TestCase
{
    use RefreshDatabase;

    public function test_equipe_imprime_a_ficha_em_branco(): void
    {
        $this->get(route('panel.member-form'))->assertRedirect();
        $this->actingAs(User::factory()->create(['role' => UserRole::Associado]))->get(route('panel.member-form'))->assertForbidden();

        $this->actingAs(User::factory()->create(['role' => UserRole::Operador, 'app_authentication_secret' => 'JBSWY3DPEHPK3PXP']));
        $this->get(route('panel.member-form'))->assertOk()
            ->assertSeeInOrder(['Ficha cadastral de associado', 'Dados pessoais', 'Nome completo', 'CPF', 'E-mail', 'Endereço', 'Formação', 'Número de aluno',
                'Situação militar', 'Reserva de 2ª Classe (R/2)', 'Documentos entregues', 'Anuidade e declaração', 'Assinatura do associado', 'Uso da secretaria'])
            ->assertSee('Imprimir ficha cadastral')
            ->assertDontSee('Senha');

        // Os botões: na lista de associados e na tela de cadastro (quem cadastra é a gerência).
        $this->actingAs(User::factory()->create(['role' => UserRole::Gerente, 'app_authentication_secret' => 'JBSWY3DPEHPK3PXP']));
        Filament::setCurrentPanel(Filament::getPanel('admin'));
        Livewire::test(ListMembers::class)->assertActionHasUrl('memberForm', route('panel.member-form'));
        Livewire::test(CreateMember::class)->assertActionHasUrl('memberForm', route('panel.member-form'));
    }
}
