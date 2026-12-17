<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Support\PanelNotifier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Throwable;

class ContactController extends Controller
{
    public function create(): View
    {
        return view('site.contact');
    }

    public function store(Request $request): RedirectResponse
    {
        // Campo escondido: robôs preenchem, pessoas não.
        if (filled($request->input('website'))) {
            return to_route('contact')->with('status', 'Mensagem enviada. Obrigado!');
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'email' => ['required', 'email', 'max:160'],
            'phone' => ['nullable', 'string', 'max:32'],
            'subject' => ['required', 'string', 'max:160'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
            'consent' => ['accepted'],
        ], [], [
            'name' => 'nome', 'phone' => 'telefone', 'subject' => 'assunto', 'message' => 'mensagem', 'consent' => 'autorização',
        ]);

        unset($data['consent']);
        $message = ContactMessage::create($data + ['ip' => $request->ip()]);
        PanelNotifier::newContactMessage($message);

        try {
            Mail::raw(
                "Nova mensagem pelo site\n\nDe: {$message->name} <{$message->email}>\nTelefone: ".($message->phone ?: '—')."\nAssunto: {$message->subject}\n\n{$message->message}\n\nResponda pelo painel: ".url('/painel/mensagens'),
                fn ($mail) => $mail->to(config('site.contact_email'))->replyTo($message->email, $message->name)->subject('Contato pelo site: '.$message->subject),
            );
        } catch (Throwable $e) {
            Log::warning('Contato: aviso por e-mail não enviado: '.$e->getMessage());
        }

        return to_route('contact')->with('status', 'Mensagem enviada. A secretaria responde pelo e-mail informado.');
    }
}
