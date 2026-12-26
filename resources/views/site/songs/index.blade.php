{{-- Hinos e canções: lista única, hinos primeiro, com filtro por grupo e busca por título, autor ou trecho da letra
     (SongController::index; filtro em resources/js/app.js, data-link-list; ?grupo= no endereço). --}}
<x-layouts.site title="Hinos e canções" description="Hinos nacionais e canções militares, com letra e áudio, reunidos pela AORE/RN.">
    <x-page-header title="Hinos e canções" kicker="Símbolos" :crumbs="['Institucional' => route('institutional.index'), 'Hinos e canções' => null]"
        lead="Hinos nacionais e canções militares, com a letra e, quando houver, o áudio para ouvir e acompanhar." />

    <section class="container-site mt-10 max-w-4xl">
        @if ($songs->isEmpty())
            <p class="py-16 text-center text-stone-500">Em breve.</p>
        @else
            <div data-link-list data-link-noun="canção|canções" data-link-param="grupo" class="space-y-6">
                <div class="space-y-3">
                    <label class="relative block">
                        <span class="sr-only">Buscar hino ou canção</span>
                        @svg('heroicon-o-magnifying-glass', 'pointer-events-none absolute top-1/2 left-3 size-5 -translate-y-1/2 text-stone-400')
                        <input type="search" data-link-search placeholder="Buscar por título, autor ou trecho da letra" autocomplete="off"
                            class="h-11 w-full rounded-lg border border-stone-300 bg-white py-0 pr-3 pl-10 text-stone-800 focus:border-olive-500 focus:ring-olive-500">
                    </label>
                    @if ($groups->count() > 1)
                        <div class="flex flex-wrap gap-2" role="group" aria-label="Filtrar por grupo">
                            <button type="button" data-link-filter="" aria-pressed="true" class="link-chip">Todas ({{ $songs->count() }})</button>
                            @foreach ($groups as $key => $group)
                                <button type="button" data-link-filter="{{ $key }}" aria-pressed="false" class="link-chip">{{ $group['label'] }} ({{ $group['count'] }})</button>
                            @endforeach
                        </div>
                    @endif
                </div>

                <section data-link-group="" aria-label="Hinos e canções">
                    <div class="flex items-baseline border-b-2 border-olive-900 pb-2">
                        <span class="ml-auto font-mono text-xs text-stone-500" data-link-count>{{ $songs->count() }} {{ $songs->count() === 1 ? 'canção' : 'canções' }}</span>
                    </div>
                    <ul class="divide-y divide-stone-200">
                        @foreach ($songs as $song)
                            <li data-link-item data-group="{{ $song->group->value }}"
                                data-search="{{ Str::lower(Str::ascii($song->title.' '.$song->lyrics_by.' '.$song->music_by.' '.$song->lyrics)) }}">
                                <a href="{{ route('institutional.songs.show', $song) }}" class="group flex items-center gap-4 py-4">
                                    <span class="min-w-0 flex-1">
                                        <span class="block font-display text-lg font-semibold tracking-wide text-olive-900 uppercase group-hover:text-olive-700">{{ $song->title }}</span>
                                        @if ($song->credits())
                                            <span class="mt-0.5 block text-sm text-stone-600">{{ $song->credits() }}</span>
                                        @endif
                                    </span>
                                    <span class="hidden shrink-0 rounded-sm border border-olive-200 bg-olive-50 px-2 py-0.5 font-mono text-[0.7rem] tracking-[0.15em] text-olive-800 uppercase sm:inline">{{ $song->group->singular() }}</span>
                                    @if ($song->audio)
                                        <span class="shrink-0 text-gold-600" title="Com áudio">@svg('heroicon-o-speaker-wave', 'size-5')<span class="sr-only">Com áudio</span></span>
                                    @endif
                                    @svg('heroicon-m-chevron-right', 'size-5 shrink-0 text-gold-600 transition group-hover:translate-x-0.5')
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </section>

                <p data-link-empty hidden class="card p-6 text-stone-600">Nenhuma canção encontrada. Tente outra palavra ou outro trecho da letra.</p>
            </div>
        @endif
    </section>
</x-layouts.site>
