@php($a = $application)
@php($preheader = match ($type) {
    'received' => 'Recebemos sua solicitação. A secretaria vai conferir os dados e os documentos e responder por este e-mail.',
    'complement' => 'A secretaria precisa de uma complementação: '.$a->admin_notes,
    'approved' => 'Sua filiação foi aprovada como '.$a->category?->getLabel().'.',
    'rejected' => 'A diretoria analisou sua solicitação de filiação.',
    'new' => $a->name.' ('.trim($a->rank.' '.$a->war_name).', NPOR '.$a->npor_year.') pediu filiação.',
    'complemented' => $a->name.' respondeu ao pedido de complementação.',
    default => null,
})
<x-mail::message :preheader="$preheader">
@switch($type)
@case('received')
# Olá, {{ $a->war_name ?: strtok($a->name, ' ') }}

Recebemos sua solicitação de filiação à **AORE/RN**. A secretaria vai conferir os dados e os documentos enviados e você receberá a resposta por este e-mail.

Você pode acompanhar a situação do pedido a qualquer momento:

<x-mail::button :url="route('membership.status')">Acompanhar minha filiação</x-mail::button>
@break

@case('complement')
# Olá, {{ $a->war_name ?: strtok($a->name, ' ') }}

A secretaria analisou sua solicitação e precisa de uma complementação:

<x-mail::panel>
{{ $a->admin_notes }}
</x-mail::panel>

Acesse o acompanhamento com seu e-mail e CPF para enviar o que falta:

<x-mail::button :url="route('membership.status')">Complementar minha filiação</x-mail::button>
@break

@case('approved')
# Bem-vindo à AORE/RN!

Sua filiação foi **aprovada** como **{{ $a->category->getLabel() }}**.

@if ($a->member)
Sua matrícula: **{{ $a->member->registration }}**
@endif

Entre na área do associado com o e-mail **{{ $a->email }}** e a senha que você escolheu no cadastro.

@if (filled($a->admin_notes))
<x-mail::panel>
{{ $a->admin_notes }}
</x-mail::panel>
@endif

<x-mail::button :url="route('login')">Entrar na área do associado</x-mail::button>
@break

@case('rejected')
# Olá, {{ $a->war_name ?: strtok($a->name, ' ') }}

Após análise, a diretoria não pôde aprovar sua solicitação de filiação neste momento.

@if (filled($a->admin_notes))
<x-mail::panel>
{{ $a->admin_notes }}
</x-mail::panel>
@endif

Se tiver dúvidas, responda este e-mail ou fale com a secretaria pelo site.
@break

@case('new')
# Nova solicitação de filiação

**{{ $a->name }}** ({{ $a->rank }} {{ $a->war_name }}, NPOR {{ $a->npor_year }}) pediu filiação.

<x-mail::button :url="\App\Filament\Resources\MembershipApplications\MembershipApplicationResource::getUrl('view', ['record' => $a], panel: 'admin')">Analisar no painel</x-mail::button>
@break

@case('complemented')
# Filiação complementada

**{{ $a->name }}** respondeu ao pedido de complementação. O pedido voltou para a fila como pendente.

<x-mail::button :url="\App\Filament\Resources\MembershipApplications\MembershipApplicationResource::getUrl('view', ['record' => $a], panel: 'admin')">Analisar no painel</x-mail::button>
@break
@endswitch

Atenciosamente,<br>
Secretaria da AORE/RN
</x-mail::message>
