@php
    $s = $card?->snapshot ?? [];
    $validUntil = $card?->valid_until;
@endphp
<x-layouts.member title="Carteirinha" current="card" lead="Identificação de associado da AORE/RN. Toque no cartão para ver o verso; quem ler o QR code confere a validade na página oficial.">
    @if ($cardAlert && $card)
        <x-member-alert :tone="$cardAlert['tone']" :href="route('contact')" action="Falar com a secretaria">{{ $cardAlert['text'] }}</x-member-alert>
    @endif

    @if (! $card)
        @include('site.member._card-box', ['cardAlert' => null])
    @else
    <section class="flex flex-col items-center">

        @include('site.member._card-visual', ['s' => $s, 'code' => $card->code, 'issuedAt' => $card->issued_at, 'validUntil' => $validUntil, 'qrUrl' => $card->validationUrl()])

        <div class="mt-6 flex w-full max-w-[480px] flex-col gap-3 sm:w-auto sm:flex-row print:hidden">
            <button type="button" data-card-flip class="btn-outline">@svg('heroicon-o-arrow-path', 'size-4') Virar</button>
            <button type="button" onclick="window.print()" class="btn-outline">@svg('heroicon-o-printer', 'size-4') Imprimir</button>
        </div>

        <div class="card mt-8 w-full max-w-[480px] p-5 print:hidden">
            @include('site.member._card-data', ['card' => $card])
        </div>
    </section>
    @endif
</x-layouts.member>
