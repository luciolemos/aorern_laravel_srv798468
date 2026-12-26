{{-- Galeria: álbuns do ano mais recente para o mais antigo, em "Turmas do NPOR" e "Eventos e acervo",
     com busca e filtros por ano e por grupo (resources/js/app.js, data-link-list). --}}
<x-layouts.site title="Galeria">
    <x-page-header title="Galeria" kicker="Memória" :crumbs="['Galeria' => null]" lead="Fotos das solenidades, encontros de turma, confraternizações, atividades esportivas e demais eventos da AORE/RN e de seus associados." />

    <section class="container-site mt-10">
        @if ($albums->isEmpty())
            <p class="py-16 text-center text-stone-500">Os álbuns serão publicados em breve.</p>
        @else
            @php($years = $albums->map->year()->filter()->unique()->sortDesc()->values())
            <div data-link-list data-link-noun="álbum|álbuns" class="space-y-10">
                <div class="space-y-3">
                    <div class="flex flex-col gap-3 sm:flex-row">
                        <label class="relative block flex-1">
                            <span class="sr-only">Buscar álbum</span>
                            @svg('heroicon-o-magnifying-glass', 'pointer-events-none absolute top-1/2 left-3 size-5 -translate-y-1/2 text-stone-400')
                            <input type="search" data-link-search placeholder="Buscar por turma, evento ou ano" autocomplete="off"
                                class="h-11 w-full rounded-lg border border-stone-300 bg-white py-0 pr-3 pl-10 text-stone-800 focus:border-olive-500 focus:ring-olive-500">
                        </label>
                        @if ($years->count() > 1)
                            <label class="block sm:w-40">
                                <span class="sr-only">Ano</span>
                                <select data-link-select="year" class="h-11 w-full rounded-lg border border-stone-300 bg-white py-0 text-stone-800 focus:border-olive-500 focus:ring-olive-500">
                                    <option value="">Todos os anos</option>
                                    @foreach ($years as $year)
                                        <option value="{{ $year }}">{{ $year }}</option>
                                    @endforeach
                                </select>
                            </label>
                        @endif
                    </div>
                    @if ($groups->count() > 1)
                        <div class="flex flex-wrap gap-2" role="group" aria-label="Filtrar álbuns">
                            <button type="button" data-link-filter="" aria-pressed="true" class="link-chip">Todos</button>
                            @foreach ($groups as $key => [$label])
                                <button type="button" data-link-filter="{{ $key }}" aria-pressed="false" class="link-chip">{{ $label }}</button>
                            @endforeach
                        </div>
                    @endif
                </div>

                @foreach ($groups as $key => [$label, $items])
                    <section data-link-group="{{ $key }}" aria-labelledby="galeria-{{ $key }}">
                        <div class="flex items-baseline gap-3 border-b-2 border-olive-900 pb-2">
                            <h2 id="galeria-{{ $key }}" class="font-display text-xl font-semibold tracking-wider text-olive-900 uppercase">{{ $label }}</h2>
                            <span class="ml-auto font-mono text-xs text-stone-500" data-link-count>{{ $items->count() }} {{ $items->count() === 1 ? 'álbum' : 'álbuns' }}</span>
                        </div>
                        <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                            @foreach ($items as $album)
                                <a href="{{ route('gallery.show', $album) }}" data-link-item data-year="{{ $album->year() }}"
                                    data-search="{{ Str::lower(Str::ascii($album->name.' '.$album->description.' '.$album->year())) }}"
                                    class="card group overflow-hidden transition hover:shadow-md">
                                    <div class="relative aspect-[4/3] overflow-hidden bg-olive-900">
                                        @if ($album->cover)
                                            <img src="{{ $album->cover->url() }}" alt="" class="size-full object-cover transition duration-500 group-hover:scale-105" loading="lazy">
                                        @endif
                                        @if ($album->year())
                                            <span class="absolute top-3 left-3 bg-olive-950/85 px-2 py-0.5 font-mono text-xs tracking-widest text-gold-300">{{ $album->year() }}</span>
                                        @endif
                                    </div>
                                    <div class="p-5">
                                        <h3 class="font-sans text-lg font-semibold tracking-normal text-olive-950">{{ $album->name }}</h3>
                                        <p class="mt-1 text-sm text-stone-500">{{ $album->event_date?->translatedFormat('d \d\e F \d\e Y') }}@if ($album->event_date) · @endif{{ $album->photos_count }} {{ Str::plural('foto', $album->photos_count) }}</p>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </section>
                @endforeach

                <p data-link-empty hidden class="card p-6 text-stone-600">Nenhum álbum encontrado com esses filtros.</p>
            </div>
        @endif
    </section>
</x-layouts.site>
