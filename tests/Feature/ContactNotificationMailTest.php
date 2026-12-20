<?php

namespace Tests\Feature;

use App\Mail\NewContactMessage;
use App\Models\ContactMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactNotificationMailTest extends TestCase
{
    use RefreshDatabase;

    public function test_formulario_avisa_a_secretaria_com_o_email_formatado(): void
    {
        Mail::fake();

        $this->post(route('contact.store'), [
            'name' => 'Maria Exemplo', 'email' => 'maria@example.com', 'phone' => '(84) 90000-0000',
            'subject' => 'Filiação', 'message' => 'Gostaria de saber como me filiar.', 'consent' => '1',
        ])->assertRedirect();

        Mail::assertSent(NewContactMessage::class, fn (NewContactMessage $mail) => $mail->hasTo(config('site.contact_email'))
            && $mail->hasReplyTo('maria@example.com', 'Maria Exemplo')
            && $mail->hasSubject('Contato pelo site: Filiação'));
    }

    public function test_email_mostra_os_dados_e_escapa_o_texto(): void
    {
        $message = ContactMessage::create([
            'name' => 'Maria <b>Exemplo</b>', 'email' => 'maria@example.com', 'phone' => '(84) 90000-0000',
            'subject' => 'Filiação', 'message' => "Linha um\n<script>alert(1)</script>",
        ]);

        $html = (new NewContactMessage($message))->render();

        $this->assertStringContainsString('Nova mensagem pelo site', $html);
        $this->assertStringContainsString('href="tel:+5584900000000"', $html);
        $this->assertStringContainsString('Responder pelo painel', $html);
        $this->assertStringContainsString('/painel/mensagens', $html);
        $this->assertStringContainsString('Linha um<br', $html);
        $this->assertStringNotContainsString('<script>alert(1)</script>', $html);
        $this->assertStringNotContainsString('<b>Exemplo</b>', $html);
    }

    public function test_telefone_com_55_na_frente_e_gravado_so_com_ddd_e_numero(): void
    {
        Mail::fake();

        $this->post(route('contact.store'), [
            'name' => 'Maria Exemplo', 'email' => 'maria@example.com', 'phone' => '+55 84 90000-1234',
            'subject' => 'Filiação', 'message' => 'Gostaria de saber como me filiar.', 'consent' => '1',
        ])->assertRedirect();

        $this->assertSame('(84) 90000-1234', ContactMessage::sole()->phone);
    }
}
