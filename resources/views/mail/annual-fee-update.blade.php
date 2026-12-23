@php($p = $payment)
@php($m = $p->member)
@php($preheader = match ($type) {
    'confirmed' => 'A tesouraria confirmou o pagamento da anuidade de '.$p->year.'.',
    'refused' => 'A tesouraria não pôde confirmar o comprovante da anuidade de '.$p->year.'.',
    'sent' => ($m?->name ?? 'Um associado').' enviou o comprovante da anuidade de '.$p->year.'.',
    default => null,
})
<x-mail::message :preheader="$preheader">
@switch($type)
@case('confirmed')
# Olá, {{ $m?->war_name ?: strtok((string) $m?->name, ' ') }}

A tesouraria **confirmou** o pagamento da sua anuidade de **{{ $p->year }}** ({{ $p->amountText() }}, pago em {{ $p->paid_on->format('d/m/Y') }}).

Obrigado por manter a AORE/RN em dia.

<x-mail::button :url="route('member.fee')">Ver minha anuidade</x-mail::button>
@break

@case('refused')
# Olá, {{ $m?->war_name ?: strtok((string) $m?->name, ' ') }}

A tesouraria não pôde confirmar o comprovante da anuidade de **{{ $p->year }}**:

<x-mail::panel>
{{ $p->review_note }}
</x-mail::panel>

Você pode enviar outro comprovante pela área do associado.

<x-mail::button :url="route('member.fee')">Enviar outro comprovante</x-mail::button>
@break

@case('sent')
# Comprovante de anuidade

**{{ $m?->name }}** (matrícula {{ $m?->registration }}) enviou o comprovante da anuidade de **{{ $p->year }}**: {{ $p->amountText() }}, pago em {{ $p->paid_on->format('d/m/Y') }} por {{ $p->method->getLabel() }}.

<x-mail::button :url="\App\Filament\Resources\AnnualFeePayments\AnnualFeePaymentResource::getUrl('index', panel: 'admin')">Conferir no painel</x-mail::button>
@break
@endswitch
</x-mail::message>
