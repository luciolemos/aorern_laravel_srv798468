<?php

namespace Tests\Feature;

use App\Enums\PostStatus;
use App\Enums\UserRole;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class PanelNotificationsTest extends TestCase
{
    use RefreshDatabase;

    private function user(UserRole $role): User
    {
        return User::factory()->create(['role' => $role, 'app_authentication_secret' => 'JBSWY3DPEHPK3PXP']);
    }

    private function titles(User $user): array
    {
        return $user->fresh()->notifications->map(fn ($n) => $n->data['title'] ?? null)->all();
    }

    public function test_contact_message_notifies_all_staff_but_not_members(): void
    {
        Mail::fake();
        $admin = $this->user(UserRole::Admin);
        $operador = $this->user(UserRole::Operador);
        $associado = $this->user(UserRole::Associado);

        $this->post(route('contact.store'), [
            'name' => 'Maria', 'email' => 'maria@x.com', 'subject' => 'Evento de dezembro',
            'message' => 'Gostaria de saber a data do evento.', 'consent' => '1',
        ])->assertRedirect();

        $this->assertSame(['Nova mensagem pelo site'], $this->titles($admin));
        $this->assertSame(['Nova mensagem pelo site'], $this->titles($operador));
        $this->assertSame([], $this->titles($associado));
    }

    public function test_post_review_flow_notifies_managers_then_author(): void
    {
        $gerente = $this->user(UserRole::Gerente);
        $operador = $this->user(UserRole::Operador);

        $this->actingAs($operador);
        $post = Post::create(['title' => 'Formatura', 'slug' => 'formatura', 'body' => '<p>x</p>', 'author_id' => $operador->id]);
        $this->assertSame([], $this->titles($gerente), 'Rascunho não avisa ninguém.');

        $post->update(['status' => PostStatus::InReview]);
        $this->assertSame(['Notícia para revisão'], $this->titles($gerente));
        $this->assertSame([], $this->titles($operador), 'Quem fez a ação não é avisado.');

        $this->actingAs($gerente);
        $post->update(['status' => PostStatus::Rejected, 'review_note' => 'Inclua a data.']);
        $post->update(['status' => PostStatus::Published]);
        $this->assertEqualsCanonicalizing(['Sua notícia foi devolvida', 'Sua notícia foi publicada'], $this->titles($operador));
    }

    public function test_user_menu_shows_name_and_role(): void
    {
        $this->actingAs(User::factory()->create(['name' => 'Lúcio Teste', 'role' => UserRole::Gerente, 'app_authentication_secret' => 'JBSWY3DPEHPK3PXP']));

        $this->get('/painel')->assertOk()->assertSee('aore-um-name', false)->assertSee('Lúcio Teste')->assertSee('Gerente');
    }

    public function test_bell_is_rendered_in_panel(): void
    {
        $this->actingAs($this->user(UserRole::Admin));

        $this->get('/painel')->assertOk()->assertSee('database-notifications', false);
    }
}
