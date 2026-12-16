<x-layouts.site title="Institucional">
    <x-page-header title="Institucional" kicker="AORE/RN" :crumbs="['Institucional' => null]"
        lead="Missão, valores, símbolos e referências que orientam a atuação associativa da AORE/RN e a memória do NPOR." />

    <div class="container-site mt-12 grid gap-14">
        @foreach ($groups as $group => $pages)
            <section>
                <h2 class="section-title text-2xl sm:text-3xl">{{ $group }}</h2>
                <div class="gold-rule mt-3"></div>
                <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($pages as $slug => $page)
                        <a href="{{ route('institutional.show', $slug) }}" class="card group flex flex-col p-6 transition hover:border-olive-300 hover:shadow-md">
                            <p class="kicker">{{ $page['badge'] ?? $group }}</p>
                            <h3 class="mt-2 font-display text-xl font-semibold tracking-wide text-olive-900 uppercase">{{ $page['title'] }}</h3>
                            <p class="mt-2 flex-1 text-sm text-stone-600">{{ $page['tagline'] ?? '' }}</p>
                            <span class="mt-4 inline-flex items-center gap-1 text-sm font-semibold text-olive-700 group-hover:underline">Abrir @svg('heroicon-m-arrow-right', 'size-4')</span>
                        </a>
                    @endforeach
                    @if ($group === 'Símbolos')
                        <a href="{{ route('institutional.documents') }}" class="card group flex flex-col bg-olive-50 p-6 transition hover:border-olive-300 hover:shadow-md">
                            <p class="kicker">Acervo</p>
                            <h3 class="mt-2 font-display text-xl font-semibold tracking-wide text-olive-900 uppercase">Documentos oficiais</h3>
                            <p class="mt-2 flex-1 text-sm text-stone-600">Estatuto, atas, formulários e arquivos da marca.</p>
                            <span class="mt-4 inline-flex items-center gap-1 text-sm font-semibold text-olive-700 group-hover:underline">Abrir @svg('heroicon-m-arrow-right', 'size-4')</span>
                        </a>
                    @endif
                </div>
            </section>
        @endforeach
    </div>
</x-layouts.site>
