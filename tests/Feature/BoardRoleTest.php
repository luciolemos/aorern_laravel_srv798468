<?php

namespace Tests\Feature;

use App\Enums\BoardTermStatus;
use App\Enums\UserRole;
use App\Models\BoardPosition;
use App\Models\BoardTerm;
use App\Models\Member;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BoardRoleTest extends TestCase
{
    use RefreshDatabase;

    public function test_board_seat_grants_and_removes_panel_role(): void
    {
        $user = User::factory()->create(['role' => UserRole::Associado]);
        $member = Member::create(['user_id' => $user->id, 'registration' => 'X1', 'name' => 'Ana', 'cpf' => '52998224725']);
        $term = BoardTerm::create(['name' => 'Diretoria 2026', 'status' => BoardTermStatus::Active, 'starts_on' => '2026-01-01']);
        $position = BoardPosition::create(['name' => 'Secretário']);

        $seat = $term->memberships()->create(['board_position_id' => $position->id, 'member_id' => $member->id, 'panel_role' => UserRole::Gerente]);
        $this->assertSame(UserRole::Gerente, $user->fresh()->role);

        $term->update(['status' => BoardTermStatus::Archived]);
        $this->assertSame(UserRole::Associado, $user->fresh()->role);

        $term->update(['status' => BoardTermStatus::Active]);
        $seat->delete();
        $this->assertSame(UserRole::Associado, $user->fresh()->role);
    }

    public function test_admin_is_never_downgraded_and_only_one_active_term(): void
    {
        $user = User::factory()->create(['role' => UserRole::Admin]);
        $member = Member::create(['user_id' => $user->id, 'registration' => 'X2', 'name' => 'Beto', 'cpf' => '11144477735']);
        $old = BoardTerm::create(['name' => 'Antiga', 'status' => BoardTermStatus::Active, 'starts_on' => '2022-01-01']);
        $old->memberships()->create(['board_position_id' => BoardPosition::create(['name' => 'Presidente'])->id, 'member_id' => $member->id, 'panel_role' => UserRole::Operador]);

        $new = BoardTerm::create(['name' => 'Nova', 'status' => BoardTermStatus::Active, 'starts_on' => '2026-01-01']);

        $this->assertSame(BoardTermStatus::Archived, $old->fresh()->status);
        $this->assertSame(BoardTermStatus::Active, $new->fresh()->status);
        $this->assertSame(UserRole::Admin, $user->fresh()->role);
    }
}
