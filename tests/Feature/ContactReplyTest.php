<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Filament\Resources\ContactMessages\Pages\ManageContactMessages;
use App\Mail\ContactReply;
use App\Models\AuditLog;
use App\Models\ContactMessage;
use App\Models\User;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;
use RuntimeException;
use Tests\TestCase;

class ContactReplyTest extends TestCase
{
    use RefreshDatabase;

    private function message(): ContactMessage
    {
        return ContactMessage::create([
            'name' => 'Fulano de Tal', 'email' => 'fulano@example.com',
            'subject' => 'Dúvida sobre filiação', 'message' => "Olá,\nquero saber como me filiar.",
        ]);
    }

    private function admin(): User
    {
        return User::factory()->create(['name' => 'Secretário Teste', 'role' => UserRole::Admin, 'app_authentication_secret' => 'JBSWY3DPEHPK3PXP']);
    }

    public function test_resposta_sai_pelo_site_e_fica_registrada(): void
    {
        Mail::fake();
        $admin = $this->admin();
        $this->actingAs($admin);
        $message = $this->message();

        Livewire::test(ManageContactMessages::class)
            ->mountAction(TestAction::make('view')->table($message))
            ->mountAction(TestAction::make('reply')->table($message))
            ->assertSchemaStateSet(['subject' => 'Re: Dúvida sobre filiação'])
            ->setActionData(['body' => "Olá, Fulano.\n\nBasta preencher o formulário de filiação."])
            ->callMountedAction()
            ->assertHasNoFormErrors()
            ->assertNotified('Resposta enviada para fulano@example.com')
            // Enviada a resposta, fecham as duas janelas (a resposta e a mensagem).
            ->assertSet('mountedActions', []);

        Mail::assertSent(ContactReply::class, function (ContactReply $mail) {
            $html = $mail->render();

            return $mail->hasTo('fulano@example.com')
                && $mail->replySubject === 'Re: Dúvida sobre filiação'
                && str_contains($html, 'Basta preencher o formulário de filiação.')
                && str_contains($html, 'quero saber como me filiar.');
        });

        $message->refresh();
        $this->assertNotNull($message->replied_at);
        $this->assertNotNull($message->read_at);
        $this->assertSame($admin->id, $message->replied_by);
        $this->assertStringContainsString('Basta preencher', $message->reply_body);

        $log = AuditLog::where('action', 'contact_message.replied')->sole();
        $this->assertSame($admin->id, $log->user_id);
        $this->assertSame('Respondeu a mensagem do site', $log->label());
    }

    public function test_falha_no_envio_nao_marca_como_respondida(): void
    {
        Mail::shouldReceive('to')->andThrow(new RuntimeException('SMTP recusou'));
        $this->actingAs($this->admin());
        $message = $this->message();

        Livewire::test(ManageContactMessages::class)
            ->mountAction(TestAction::make('view')->table($message))
            ->mountAction(TestAction::make('reply')->table($message))
            ->setActionData(['body' => 'Resposta qualquer'])
            ->callMountedAction()
            ->assertNotified('A resposta não foi enviada')
            // Com falha, a janela da resposta continua aberta, com o texto.
            ->assertCount('mountedActions', 2);

        $this->assertNull($message->refresh()->replied_at);
        $this->assertFalse(AuditLog::where('action', 'contact_message.replied')->exists());
    }

    public function test_mensagem_aparece_como_conversa(): void
    {
        $this->actingAs($this->admin());
        $message = $this->message();

        Livewire::test(ManageContactMessages::class)
            ->mountAction(TestAction::make('view')->table($message))
            ->assertMountedActionModalSee('Mensagem recebida')
            ->assertMountedActionModalSee('De Fulano de Tal')
            ->assertMountedActionModalSee('Ainda sem resposta');

        $message->update(['reply_body' => 'Obrigado pelo contato.', 'replied_at' => now()]);

        Livewire::test(ManageContactMessages::class)
            ->mountAction(TestAction::make('view')->table($message))
            ->assertMountedActionModalSee('Resposta enviada')
            ->assertMountedActionModalSee('Obrigado pelo contato.')
            ->assertMountedActionModalDontSee('Ainda sem resposta');
    }
}
