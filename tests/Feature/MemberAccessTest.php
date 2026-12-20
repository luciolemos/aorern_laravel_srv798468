<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Filament\Resources\Members\Pages\EditMember;
use App\Models\Member;
use App\Models\User;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class MemberAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_criar_acesso_cria_a_conta_do_associado(): void
    {
        $this->actingAs(User::factory()->create(['role' => UserRole::Admin, 'app_authentication_secret' => 'JBSWY3DPEHPK3PXP']));
        $member = Member::create(['registration' => 'ASSOC-1', 'name' => 'Fulano de Tal', 'cpf' => '52998224725', 'status' => 'ativo', 'email' => 'fulano@example.com']);

        Livewire::test(EditMember::class, ['record' => $member->getKey()])
            ->mountAction('createAccess')
            ->setActionData(['email' => 'fulano@example.com', 'password' => 'senha-provisoria'])
            ->callMountedAction()
            ->assertHasNoActionErrors()
            ->assertNotified('Acesso criado');

        $user = $member->refresh()->user;
        $this->assertNotNull($user);
        $this->assertSame(UserRole::Associado, $user->role);
        $this->assertFalse($user->canAccessPanel(filament()->getPanel('admin')));
    }

    public function test_criar_acesso_recusa_email_de_outra_conta(): void
    {
        $this->actingAs(User::factory()->create(['role' => UserRole::Admin, 'app_authentication_secret' => 'JBSWY3DPEHPK3PXP']));
        User::factory()->create(['email' => 'ocupado@example.com']);
        $member = Member::create(['registration' => 'ASSOC-1', 'name' => 'Fulano de Tal', 'cpf' => '52998224725', 'status' => 'ativo']);

        Livewire::test(EditMember::class, ['record' => $member->getKey()])
            ->mountAction('createAccess')
            ->setActionData(['email' => 'ocupado@example.com', 'password' => 'senha-provisoria'])
            ->callMountedAction()
            ->assertHasActionErrors(['email' => 'unique']);

        $this->assertNull($member->refresh()->user_id);
    }
}
