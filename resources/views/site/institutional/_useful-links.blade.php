{{-- Links úteis: lista agrupada, com busca e filtro por grupo (resources/js/app.js, data-link-list). --}}
@if ($groups->isEmpty())
    <p class="card p-6 text-stone-600">Nenhum link publicado no momento.</p>
@else
    <div data-link-list class="space-y-8">
        <div class="space-y-3">
            <label class="relative block">
                <span class="sr-only">Buscar link</span>
                @svg('heroicon-o-magnifying-glass', 'pointer-events-none absolute top-1/2 left-3 size-5 -translate-y-1/2 text-stone-400')
                <input type="search" data-link-search placeholder="Buscar por nome, cidade ou endereço" autocomplete="off"
                    class="w-full rounded-lg border border-stone-300 bg-white h-11 py-0 pr-3 pl-10 text-stone-800 focus:border-olive-500 focus:ring-olive-500">
            </label>
            @if ($groups->count() > 1)
                <div class="flex flex-wrap gap-2" role="group" aria-label="Filtrar por grupo">
                    <button type="button" data-link-filter="" aria-pressed="true" class="link-chip">Todos</button>
                    @foreach ($groups as $group)
                        <button type="button" data-link-filter="{{ $group->id }}" aria-pressed="false" class="link-chip">{{ $group->name }}</button>
                    @endforeach
                </div>
            @endif
        </div>

        @foreach ($groups as $group)
            <section data-link-group="{{ $group->id }}" aria-labelledby="grupo-links-{{ $group->id }}">
                <div class="flex items-baseline gap-3 border-b-2 border-olive-900 pb-2">
                    <h2 id="grupo-links-{{ $group->id }}" class="font-display text-xl font-semibold tracking-wider text-olive-900 uppercase">{{ $group->name }}</h2>
                    <span class="ml-auto font-mono text-xs text-stone-500" data-link-count>{{ $group->links->count() }} {{ $group->links->count() === 1 ? 'link' : 'links' }}</span>
                </div>
                <ul class="divide-y divide-stone-200">
                    @foreach ($group->links as $item)
                        <li data-link-item data-search="{{ Str::lower(Str::ascii($item->title.' '.$item->description.' '.$item->domain())) }}">
                            <a href="{{ $item->href() }}" @if ($item->isExternal()) target="_blank" rel="noopener" @endif
                                class="group flex items-start gap-4 py-3.5 transition hover:bg-olive-50/60 sm:px-2">
                                <span class="min-w-0 flex-1">
                                    <span class="block font-semibold text-olive-950 group-hover:underline">{{ $item->title }}</span>
                                    @if (filled($item->description))
                                        <span class="mt-0.5 block text-sm text-stone-600">{{ $item->description }}</span>
                                    @endif
                                    <span class="mt-1 block font-mono text-xs break-all text-olive-600 sm:hidden">{{ $item->domain() }}</span>
                                </span>
                                <span class="hidden shrink-0 pt-0.5 font-mono text-xs text-olive-600 sm:block">{{ $item->domain() }}</span>
                                @svg($item->isExternal() ? 'heroicon-m-arrow-top-right-on-square' : 'heroicon-m-arrow-right', 'mt-0.5 size-4 shrink-0 text-stone-400 group-hover:text-olive-700')
                            </a>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endforeach

        <p data-link-empty hidden class="card p-6 text-stone-600">Nenhum link encontrado para essa busca.</p>
    </div>
@endif
