<x-layouts.site title="Institucional">
    <x-page-header title="Institucional" kicker="AORE/RN" :crumbs="['Institucional' => null]"
        lead="Missão, valores, símbolos e referências que orientam a atuação associativa da AORE/RN e a memória do NPOR." />

    {{-- Índice compacto: um quadro por grupo, páginas em lista (os mesmos itens do menu "Institucional"). --}}
    <div class="container-site mt-12 grid items-start gap-6 lg:grid-cols-3">
        @foreach ($groups as $group => $items)
            <section class="card p-6" aria-labelledby="grupo-{{ $loop->index }}">
                <h2 id="grupo-{{ $loop->index }}" class="section-title text-2xl">{{ $group }}</h2>
                <div class="gold-rule mt-3"></div>
                <ul class="mt-3 divide-y divide-stone-200">
                    @foreach ($items as $item)
                        <li>
                            <a href="{{ $item['url'] }}" class="group flex items-start gap-3 py-3.5">
                                <span class="min-w-0 flex-1">
                                    <span class="block font-display text-lg font-semibold tracking-wide text-olive-900 uppercase group-hover:text-olive-700">{{ $item['label'] }}</span>
                                    <span class="mt-0.5 block text-sm text-stone-600">{{ $item['tagline'] }}</span>
                                </span>
                                @svg('heroicon-m-chevron-right', 'mt-1 size-5 shrink-0 text-gold-600 transition group-hover:translate-x-0.5')
                            </a>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endforeach
    </div>
</x-layouts.site>
