@php use App\Enums\DigitalCardStatus; @endphp
<x-layouts.site title="Validação de carteirinha">
    <section class="container-site flex justify-center py-16">
        <div class="w-full max-w-md text-center">
            @if (! $card)
                <span class="mx-auto flex size-16 items-center justify-center rounded-full bg-red-100 text-red-700">@svg('heroicon-o-x-mark', 'size-9')</span>
                <h1 class="mt-4 text-3xl font-semibold text-red-800 uppercase">Carteirinha não encontrada</h1>
                <p class="mt-2 text-stone-600">O código lido não corresponde a nenhuma carteirinha emitida pela AORE/RN.</p>
            @else
                @php($status = $card->effectiveStatus())
                @php($valid = $status === DigitalCardStatus::Ativa)
                <span @class(['mx-auto flex size-16 items-center justify-center rounded-full', 'bg-olive-100 text-olive-700' => $valid, 'bg-red-100 text-red-700' => ! $valid])>@svg($valid ? 'heroicon-o-check-badge' : 'heroicon-o-exclamation-triangle', 'size-9')</span>
                <h1 @class(['mt-4 text-3xl font-semibold uppercase', 'text-olive-800' => $valid, 'text-red-800' => ! $valid])>Carteirinha {{ mb_strtolower($status->getLabel()) }}</h1>
                <div class="card mt-6 p-5 text-left text-sm">
                    <dl class="grid gap-3">
                        <div><dt class="text-stone-500">Associado</dt><dd class="font-semibold">{{ $card->snapshot['display_name'] ?? $card->snapshot['name'] }}</dd></div>
                        <div><dt class="text-stone-500">Matrícula</dt><dd class="font-mono font-semibold">{{ $card->snapshot['registration'] }}</dd></div>
                        <div><dt class="text-stone-500">Categoria</dt><dd class="font-semibold">{{ $card->snapshot['category'] }}</dd></div>
                        <div><dt class="text-stone-500">Validade</dt><dd class="font-semibold">{{ $card->valid_until?->format('d/m/Y') ?? '—' }}</dd></div>
                        <div><dt class="text-stone-500">Nº da carteirinha</dt><dd class="font-mono">{{ $card->code }}</dd></div>
                        @if ($status === DigitalCardStatus::Suspensa)
                            {{-- Sem o motivo (LGPD): a página é pública. O associado vê o motivo na área dele. --}}
                            <div><dt class="text-stone-500">Observação</dt><dd>Situação a regularizar com a secretaria da AORE/RN.</dd></div>
                        @endif
                        @if ($status === DigitalCardStatus::Revogada)
                            <div><dt class="text-stone-500">Revogada em</dt><dd>{{ $card->revoked_at?->format('d/m/Y') }}</dd></div>
                        @endif
                    </dl>
                </div>
            @endif
            <p class="mt-6 text-xs text-stone-500">Consulta oficial da {{ config('site.name') }}. Conferido em {{ now()->format('d/m/Y H:i') }}.</p>
        </div>
    </section>
</x-layouts.site>
