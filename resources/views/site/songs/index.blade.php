{{-- Hinos e canções: hinos nacionais, canções militares e as da casa (SongController::index). --}}
<x-layouts.site title="Hinos e canções" description="Hinos nacionais e canções militares, com letra e áudio, reunidos pela AORE/RN.">
    <x-page-header title="Hinos e canções" kicker="Símbolos" :crumbs="['Institucional' => route('institutional.index'), 'Hinos e canções' => null]"
        lead="Hinos nacionais e canções militares, com a letra e, quando houver, o áudio para ouvir e acompanhar." />

    <div class="container-site mt-12 grid items-start gap-6 lg:grid-cols-3">
        @forelse ($groups as $group => $items)
            <section class="card p-6" aria-labelledby="grupo-{{ $loop->index }}">
                <h2 id="grupo-{{ $loop->index }}" class="section-title text-2xl">{{ $group }}</h2>
                <div class="gold-rule mt-3"></div>
                <ul class="mt-3 divide-y divide-stone-200">
                    @foreach ($items as $item)
                        <li>
                            <a href="{{ $item['url'] }}" class="group flex items-start gap-3 py-3.5">
                                <span class="min-w-0 flex-1">
                                    <span class="block font-display text-lg font-semibold tracking-wide text-olive-900 uppercase group-hover:text-olive-700">{{ $item['title'] }}</span>
                                    @if ($item['credits'])
                                        <span class="mt-0.5 block text-sm text-stone-600">{{ $item['credits'] }}</span>
                                    @endif
                                </span>
                                @if ($item['audio'])
                                    <span class="mt-1 shrink-0 text-gold-600" title="Com áudio">@svg('heroicon-o-speaker-wave', 'size-5')<span class="sr-only">Com áudio</span></span>
                                @endif
                                @svg('heroicon-m-chevron-right', 'mt-1 size-5 shrink-0 text-gold-600 transition group-hover:translate-x-0.5')
                            </a>
                        </li>
                    @endforeach
                </ul>
            </section>
        @empty
            <p class="text-stone-600">Em breve.</p>
        @endforelse
    </div>
</x-layouts.site>
