@php($pix = config('site.annual_fee.pix_key'))
@php($pixName = config('site.annual_fee.pix_name'))
<x-mail::message :preheader="'A anuidade de '.$year.' da AORE/RN vence em '.$due->format('d/m/Y').'.'">
# Olá, {{ $member->war_name ?: strtok((string) $member->name, ' ') }}

A sua anuidade de **{{ $year }}** vence em **{{ $due->format('d/m/Y') }}**.

<x-mail::panel>
**Valor:** {{ \App\Enums\AnnualFee::amountText() }}
@if (filled($pix))

**Chave PIX:** {{ $pix }}@if (filled($pixName)) ({{ $pixName }})@endif
@endif
</x-mail::panel>

Depois de pagar, envie o comprovante pela área do associado. A tesouraria confere e você recebe a confirmação por e-mail.

<x-mail::button :url="route('member.area').'#anuidade'">Enviar o comprovante</x-mail::button>

Pelo estatuto, o sócio efetivo vota, é votado e participa das assembleias estando em dia com a anuidade; quem não paga até o vencimento fica suspenso até regularizar.

Se você já pagou e enviou o comprovante, desconsidere este aviso.
</x-mail::message>
