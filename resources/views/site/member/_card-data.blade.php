{{-- Dados da carteirinha no quadro lateral: número, expedição, validade e situação. --}}
<dl class="grid grid-cols-2 gap-x-4 gap-y-3 text-sm">
    <div class="col-span-2"><dt class="text-stone-500">Número</dt><dd class="font-mono font-semibold tracking-wide">{{ $card->code }}</dd></div>
    <div><dt class="text-stone-500">Expedição</dt><dd class="font-semibold">{{ $card->issued_at?->format('d/m/Y') ?? '—' }}</dd></div>
    <div><dt class="text-stone-500">Validade</dt><dd class="font-semibold">{{ $card->valid_until?->format('d/m/Y') ?? 'Sem validade' }}</dd></div>
    <div class="col-span-2"><dt class="text-stone-500">Situação</dt>
        <dd @class(['font-semibold', 'text-olive-700' => $card->effectiveStatus() === \App\Enums\DigitalCardStatus::Ativa, 'text-red-700' => $card->effectiveStatus() !== \App\Enums\DigitalCardStatus::Ativa])>
            {{ $card->effectiveStatus()->getLabel() }}@if ($card->revoked_at) em {{ $card->revoked_at->format('d/m/Y') }}@endif
        </dd>
    </div>
</dl>
