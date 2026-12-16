@php($s = $card->snapshot)
<x-layouts.site title="Carteirinha digital">
    <section class="container-site flex flex-col items-center py-12">
        <div class="w-full max-w-md overflow-hidden rounded-2xl bg-white shadow-xl ring-1 ring-stone-200 print:shadow-none">
            <div class="flex items-center gap-3 bg-olive-900 px-5 py-4 text-white">
                <img src="{{ asset('images/brand/medalhao-800.webp') }}" alt="" class="size-12">
                <div class="leading-tight">
                    <p class="font-display text-lg font-semibold tracking-wider">AORE/RN</p>
                    <p class="text-[0.6rem] tracking-wide text-olive-200 uppercase">Associação dos Oficiais da Reserva do Exército · RN</p>
                </div>
            </div>
            <div class="h-1 bg-gradient-to-r from-olive-600 via-gold-500 to-olive-600"></div>
            <div class="flex gap-5 p-5">
                <div class="h-36 w-28 shrink-0 overflow-hidden rounded-lg bg-olive-100 ring-1 ring-stone-200">
                    @if (! empty($s['photo']))<img src="{{ Storage::disk('site')->url($s['photo']) }}" alt="" class="size-full object-cover">@endif
                </div>
                <dl class="grid content-start gap-2 text-sm">
                    <div><dt class="text-[0.65rem] tracking-wider text-stone-500 uppercase">Nome</dt><dd class="leading-tight font-semibold">{{ $s['name'] }}</dd></div>
                    <div><dt class="text-[0.65rem] tracking-wider text-stone-500 uppercase">Matrícula</dt><dd class="font-mono font-semibold">{{ $s['registration'] }}</dd></div>
                    <div><dt class="text-[0.65rem] tracking-wider text-stone-500 uppercase">Categoria</dt><dd class="font-semibold text-olive-700">{{ $s['category'] }}</dd></div>
                    @if (! empty($s['npor_year']))<div><dt class="text-[0.65rem] tracking-wider text-stone-500 uppercase">NPOR</dt><dd class="font-semibold">{{ $s['npor_year'] }}@if (! empty($s['branch'])) · {{ $s['branch'] }}@endif</dd></div>@endif
                </dl>
            </div>
            <div class="flex items-center justify-between gap-4 border-t border-stone-200 bg-stone-50 px-5 py-4">
                <div class="text-xs text-stone-600">
                    <p>Emitida em {{ $card->issued_at->format('d/m/Y') }}</p>
                    <p>Válida até <strong>{{ $card->valid_until?->format('d/m/Y') ?? '—' }}</strong></p>
                    <p class="mt-1 font-mono text-[0.65rem] text-stone-400">{{ $card->code }}</p>
                </div>
                <div class="size-24 shrink-0 [&_svg]:size-full" aria-label="QR code de validação">{!! \App\Support\QrCode::svg($card->validationUrl(), 160) !!}</div>
            </div>
        </div>
        <p class="mt-6 max-w-md text-center text-sm text-stone-500">Quem ler o QR code confere a validade na página oficial da AORE/RN.</p>
        <div class="mt-4 flex gap-3 print:hidden">
            <button onclick="window.print()" class="btn-outline">@svg('heroicon-o-printer', 'size-4') Imprimir</button>
            <a href="{{ route('member.area') }}" class="btn-primary">Voltar</a>
        </div>
    </section>
</x-layouts.site>
