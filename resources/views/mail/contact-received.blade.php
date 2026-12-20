@php($m = $contactMessage)
@php($phone = preg_replace('/\D/', '', (string) $m->phone))
<x-mail::message :preheader="$m->name.' escreveu: '.$m->message">
# Nova mensagem pelo site

Recebida em {{ $m->created_at->format('d/m/Y \à\s H:i') }}, pelo formulário de contato.

<table class="details" width="100%" cellpadding="0" cellspacing="0" role="presentation">
<tr><th>Nome</th><td>{{ $m->name }}</td></tr>
<tr><th>E-mail</th><td><a href="mailto:{{ $m->email }}">{{ $m->email }}</a></td></tr>
@if ($phone !== '')
<tr><th>Telefone</th><td><a href="tel:+{{ strlen($phone) <= 11 ? '55'.$phone : $phone }}">{{ $m->phone }}</a></td></tr>
@endif
<tr><th>Assunto</th><td><strong>{{ $m->subject }}</strong></td></tr>
</table>

<x-mail::panel>
{!! nl2br(e(trim($m->message))) !!}
</x-mail::panel>

<x-mail::button :url="url('/painel/mensagens')">Responder pelo painel</x-mail::button>

<x-mail::subcopy>
Responda pelo painel para a resposta sair pelo e-mail do site e ficar registrada junto da mensagem. Se usar o "Responder" deste e-mail, a resposta também chega a {{ $m->name }}, mas não fica no painel.
</x-mail::subcopy>
</x-mail::message>
