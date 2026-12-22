{{--
    Documentos agrupados por pasta, com busca e filtros por pasta, formato e ano (resources/js/app.js, data-link-list).
    Recebe $folders (Document::grouped(...)) e, opcionalmente, $empty (texto quando não há documento).
--}}
@php($all = $folders->flatMap->documents)
@php($years = $all->pluck('published_on')->filter()->map->format('Y')->unique()->sortDesc()->values())
@php($formats = $all->map->format()->unique()->sort()->values())
@php($prefix = 'pasta-'.Str::random(4))

@if ($folders->isEmpty())
    <p class="card p-6 text-stone-600">{{ $empty ?? 'Nenhum documento publicado no momento.' }}</p>
@else
    <div data-link-list data-link-noun="documento|documentos" class="space-y-8">
        <div class="space-y-3">
            <div class="flex flex-col gap-3 sm:flex-row">
                <label class="relative block flex-1">
                    <span class="sr-only">Buscar documento</span>
                    @svg('heroicon-o-magnifying-glass', 'pointer-events-none absolute top-1/2 left-3 size-5 -translate-y-1/2 text-stone-400')
                    <input type="search" data-link-search placeholder="Buscar por título ou assunto" autocomplete="off"
                        class="w-full rounded-lg border border-stone-300 bg-white h-11 py-0 pr-3 pl-10 text-stone-800 focus:border-olive-500 focus:ring-olive-500">
                </label>
                @if ($formats->count() > 1)
                    <label class="block sm:w-40">
                        <span class="sr-only">Formato</span>
                        <select data-link-select="format" class="w-full rounded-lg border border-stone-300 bg-white h-11 py-0 text-stone-800 focus:border-olive-500 focus:ring-olive-500">
                            <option value="">Todos os formatos</option>
                            @foreach ($formats as $format)
                                <option value="{{ $format }}">{{ $format }}</option>
                            @endforeach
                        </select>
                    </label>
                @endif
                @if ($years->count() > 1)
                    <label class="block sm:w-36">
                        <span class="sr-only">Ano</span>
                        <select data-link-select="year" class="w-full rounded-lg border border-stone-300 bg-white h-11 py-0 text-stone-800 focus:border-olive-500 focus:ring-olive-500">
                            <option value="">Todos os anos</option>
                            @foreach ($years as $year)
                                <option value="{{ $year }}">{{ $year }}</option>
                            @endforeach
                        </select>
                    </label>
                @endif
            </div>
            @if ($folders->count() > 1)
                <div class="flex flex-wrap gap-2" role="group" aria-label="Filtrar por pasta">
                    <button type="button" data-link-filter="" aria-pressed="true" class="link-chip">Todas</button>
                    @foreach ($folders as $folder)
                        <button type="button" data-link-filter="{{ $folder->id }}" aria-pressed="false" class="link-chip">{{ $folder->name }}</button>
                    @endforeach
                </div>
            @endif
        </div>

        @foreach ($folders as $folder)
            <section data-link-group="{{ $folder->id }}" aria-labelledby="{{ $prefix }}-{{ $folder->id }}">
                <div class="flex items-baseline gap-3 border-b-2 border-olive-900 pb-2">
                    <h2 id="{{ $prefix }}-{{ $folder->id }}" class="font-display text-xl font-semibold tracking-wider text-olive-900 uppercase">{{ $folder->name }}</h2>
                    <span class="ml-auto font-mono text-xs text-stone-500" data-link-count>{{ $folder->documents->count() }} {{ $folder->documents->count() === 1 ? 'documento' : 'documentos' }}</span>
                </div>
                <ul class="divide-y divide-stone-200">
                    @foreach ($folder->documents as $doc)
                        <li data-link-item data-format="{{ $doc->format() }}" data-year="{{ $doc->published_on?->format('Y') }}"
                            data-search="{{ Str::lower(Str::ascii($doc->title.' '.$doc->summary.' '.$folder->name.' '.$doc->format())) }}">
                            <a href="{{ $doc->url() }}" target="_blank" rel="noopener"
                                class="group flex items-start gap-4 py-3.5 transition hover:bg-olive-50/60 sm:px-2">
                                <span class="flex size-10 shrink-0 items-center justify-center rounded-lg bg-olive-100 text-olive-700">@svg($doc->icon(), 'size-5')</span>
                                <span class="min-w-0 flex-1">
                                    <span class="block font-semibold text-olive-950 group-hover:underline">{{ $doc->title }}</span>
                                    @if (filled($doc->summary))
                                        <span class="mt-0.5 block text-sm text-stone-600">{{ $doc->summary }}</span>
                                    @endif
                                    <span class="mt-1 block font-mono text-xs text-olive-600">{{ collect([$doc->format(), $doc->humanSize(), $doc->published_on?->format('d/m/Y')])->filter()->implode(' · ') }}</span>
                                </span>
                                @svg($doc->isExternal() ? 'heroicon-m-arrow-top-right-on-square' : 'heroicon-m-arrow-down-tray', 'mt-0.5 size-4 shrink-0 text-stone-400 group-hover:text-olive-700')
                            </a>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endforeach

        <p data-link-empty hidden class="card p-6 text-stone-600">Nenhum documento encontrado com esses filtros.</p>
    </div>
@endif
