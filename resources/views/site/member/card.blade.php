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

        {{-- Cartão no formato ISO ID-1 (85,6 × 54 mm, o de cartão de crédito). Frente e verso viram com um clique.
             Tamanhos em cqw: tudo escala junto com a largura do cartão. --}}
        <div class="@container w-full max-w-[480px] [perspective:1600px] print:mt-0">
            <div id="carteirinha" data-card
                class="relative aspect-[85.6/53.98] w-full cursor-pointer transition-transform duration-700 [transform-style:preserve-3d] data-[flipped]:[transform:rotateY(180deg)] motion-reduce:transition-none print:aspect-auto print:cursor-auto print:![transform:none]"
                role="button" tabindex="0" aria-pressed="false" aria-label="Carteirinha digital. Clique para ver o verso.">

                {{-- FRENTE --}}
                <div class="absolute inset-0 overflow-hidden rounded-[4.5cqw] bg-olive-950 text-white shadow-[0_18px_40px_-12px_rgb(20_24_12/0.55)] ring-1 ring-gold-500/30 [backface-visibility:hidden] print:relative print:aspect-[85.6/53.98] print:shadow-none">
                    <div class="bg-topo absolute inset-0 opacity-70"></div>
                    <div class="bg-tactical-grid absolute inset-0"></div>
                    <div class="absolute inset-0 bg-[radial-gradient(120%_90%_at_100%_0%,rgb(212_173_47/0.18),transparent_55%)]"></div>

                    <div class="relative flex h-full flex-col p-[5cqw]">
                        {{-- Cabeçalho --}}
                        {{-- Sem medalhão por enquanto: a marca gráfica ainda não foi definida. --}}
                        <div class="text-center leading-none">
                            <p class="font-display text-[3.5cqw] font-bold tracking-[0.1em] text-white uppercase">Associação dos Oficiais da Reserva do Exército</p>
                            <p class="mt-[1.4cqw] pl-[0.4em] font-mono text-[2.3cqw] tracking-[0.4em] text-gold-400 uppercase">Rio Grande do Norte</p>
                        </div>

                        {{-- Corpo, logo abaixo do cabeçalho: foto, chip (à direita), matrícula e nome --}}
                        <div class="mt-[4.5cqw] flex items-start gap-[4cqw]">
                            <div class="relative h-[30cqw] w-[23cqw] shrink-0 overflow-hidden rounded-[1.2cqw] bg-olive-800 ring-[0.4cqw] ring-sand-200/80">
                                @if (! empty($s['photo']))
                                    <img src="{{ Storage::disk('site')->url($s['photo']) }}" alt="Foto de {{ $s['name'] }}" class="size-full object-cover">
                                @else
                                    <span class="flex size-full items-center justify-center text-sand-300">@svg('heroicon-o-user', 'size-[12cqw]')</span>
                                @endif
                            </div>

                            <div class="min-w-0 flex-1">
                                {{-- "Chip" dourado, como num cartão, à direita --}}
                                <svg viewBox="0 0 48 36" class="ml-auto block w-[10.5cqw]" aria-hidden="true">
                                    <defs>
                                        <linearGradient id="chip" x1="0" y1="0" x2="1" y2="1">
                                            <stop offset="0" stop-color="#f3d77a"/><stop offset=".5" stop-color="#c9a227"/><stop offset="1" stop-color="#8f7016"/>
                                        </linearGradient>
                                    </defs>
                                    <rect x=".5" y=".5" width="47" height="35" rx="6" fill="url(#chip)" stroke="#7a5f12"/>
                                    <path d="M16 .5v35M32 .5v35M.5 12h15.5M32 12h15.5M.5 24h15.5M32 24h15.5M16 18h16" stroke="#7a5f12" stroke-width="1.2" fill="none"/>
                                </svg>

                                <p class="mt-[2.4cqw] font-mono text-[4.6cqw] leading-none tracking-[0.16em] text-sand-50 [text-shadow:0_1px_0_rgb(0_0_0/0.5)]">{{ $s['registration'] }}</p>

                                <p class="mt-[2.2cqw] font-display text-[3cqw] leading-tight font-semibold tracking-[0.08em] text-white uppercase">{{ $s['name'] }}</p>

                                <span class="mt-[2.4cqw] inline-block rounded-[0.8cqw] bg-gold-500 px-[1.6cqw] py-[0.6cqw] font-display text-[2.1cqw] font-bold tracking-[0.14em] text-olive-950 uppercase">{{ $s['category'] }}</span>
                            </div>
                        </div>

                        {{-- Nº da carteirinha e validade fixos no canto inferior direito, como num cartão --}}
                        <p class="absolute right-[5cqw] bottom-[5cqw] text-right leading-none">
                            <span class="mb-[2.4cqw] block font-mono text-[1.9cqw] tracking-[0.14em] text-sand-300">Nº {{ $card->code }}</span>
                            <span class="block font-mono text-[1.8cqw] tracking-[0.2em] text-sand-300 uppercase">Válida até</span>
                            <span class="mt-[0.6cqw] block font-mono text-[3cqw] tracking-[0.12em] text-white">{{ $validUntil?->format('m/y') ?? '—' }}</span>
                        </p>
                    </div>
                </div>

                {{-- VERSO --}}
                <div class="absolute inset-0 overflow-hidden rounded-[4.5cqw] bg-sand-50 text-olive-950 shadow-[0_18px_40px_-12px_rgb(20_24_12/0.55)] ring-1 ring-sand-200 [backface-visibility:hidden] [transform:rotateY(180deg)] print:relative print:mt-6 print:aspect-[85.6/53.98] print:shadow-none print:[transform:none]">
                    {{-- Tarja, como a magnética --}}
                    <div class="mt-[6cqw] h-[10cqw] bg-olive-950">
                        <div class="h-full bg-[repeating-linear-gradient(90deg,transparent_0_6px,rgb(255_255_255/0.04)_6px_7px)]"></div>
                    </div>

                    <div class="flex gap-[4cqw] px-[5cqw] pt-[4cqw]">
                        <dl class="grid min-w-0 flex-1 content-start gap-[1.8cqw]">
                            @if (! empty($s['npor_year']))
                                <div>
                                    <dt class="font-mono text-[1.9cqw] tracking-[0.2em] text-stone-500 uppercase">Turma NPOR · 16º BI Mtz</dt>
                                    <dd class="font-display text-[3cqw] leading-tight font-bold tracking-[0.08em] uppercase">{{ $s['npor_year'] }}@if (! empty($s['branch'])) · {{ $s['branch'] }}@endif</dd>
                                </div>
                            @endif
                            <div class="flex gap-[4cqw]">
                                <div>
                                    <dt class="font-mono text-[1.9cqw] tracking-[0.2em] text-stone-500 uppercase">Emissão</dt>
                                    <dd class="font-mono text-[2.6cqw]">{{ $card->issued_at->format('d/m/Y') }}</dd>
                                </div>
                                <div>
                                    <dt class="font-mono text-[1.9cqw] tracking-[0.2em] text-stone-500 uppercase">Validade</dt>
                                    <dd class="font-mono text-[2.6cqw] font-bold">{{ $validUntil?->format('d/m/Y') ?? '—' }}</dd>
                                </div>
                            </div>
                            <div>
                                <dt class="font-mono text-[1.9cqw] tracking-[0.2em] text-stone-500 uppercase">Nº da carteirinha</dt>
                                <dd class="font-mono text-[2.4cqw] tracking-[0.1em]">{{ $card->code }}</dd>
                            </div>
                        </dl>
                        <div class="w-[25cqw] shrink-0 bg-white p-[1.2cqw] ring-1 ring-sand-200 [&_svg]:block [&_svg]:size-full" aria-label="QR code de validação">{!! \App\Support\QrCode::svg($card->validationUrl(), 160) !!}</div>
                    </div>

                    <p class="absolute inset-x-[5cqw] bottom-[3.6cqw] text-[2.1cqw] leading-snug text-stone-600">
                        Identificação de associado da AORE/RN. Não substitui documento oficial de identidade.
                        Confira a validade lendo o QR code.
                    </p>
                </div>
            </div>
        </div>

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
