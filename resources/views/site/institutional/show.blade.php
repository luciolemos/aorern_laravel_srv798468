@php
    $link = fn (string $url) => str_starts_with($url, 'http') ? $url : url($url);
@endphp
<x-layouts.site :title="$page['title']" :description="$page['lead'] ?? null">
    <x-page-header :title="$page['title']" :kicker="$page['badge'] ?? 'Institucional'" :lead="$page['lead'] ?? null"
        :crumbs="['Institucional' => route('institutional.index'), $page['title'] => null]">
        @if (! empty($page['hero_highlights']))
            <dl class="mt-8 grid max-w-3xl grid-cols-3 gap-4">
                @foreach ($page['hero_highlights'] as $h)
                    <div class="border-l-2 border-gold-500 pl-3">
                        <dt class="text-xs text-olive-300">{{ $h['label'] }}</dt>
                        <dd class="font-display text-lg font-semibold tracking-wide sm:text-2xl">{{ $h['value'] }}</dd>
                    </div>
                @endforeach
            </dl>
        @endif
    </x-page-header>

    <div class="container-site mt-12 grid gap-12 lg:grid-cols-[1fr_18rem]">
        <div class="min-w-0 space-y-10">
            @if (! empty($page['media']))
                <figure class="card flex flex-col items-center gap-4 p-6 sm:flex-row">
                    <img src="{{ $link($page['media']['src']) }}" alt="{{ $page['media']['alt'] ?? '' }}" class="max-h-80 w-auto max-w-full rounded-lg object-contain sm:max-w-xs">
                    @if (! empty($page['media']['caption']))
                        <figcaption class="text-sm text-stone-600">{{ $page['media']['caption'] }}</figcaption>
                    @endif
                </figure>
            @endif

            @if (! empty($page['audio_url']))
                <div class="card p-6">
                    <p class="font-semibold text-olive-900">{{ $page['audio_label'] ?? 'Ouça' }}</p>
                    <audio controls preload="none" class="mt-3 w-full"><source src="{{ $link($page['audio_url']) }}" type="{{ $page['audio_type'] ?? 'audio/mpeg' }}"></audio>
                </div>
            @endif

            @foreach ($page['sections'] ?? [] as $section)
                <section>
                    <h2 class="font-display text-2xl font-semibold tracking-wide text-olive-900 uppercase">{{ $section['title'] }}</h2>
                    @if (! empty($section['description']))
                        <p class="mt-2 text-stone-600">{{ $section['description'] }}</p>
                    @endif
                    @if (! empty($section['items']))
                        <ul class="mt-4 space-y-2">
                            @foreach ($section['items'] as $item)
                                <li class="flex gap-3 text-stone-700">@svg('heroicon-s-star', 'mt-1 size-3.5 shrink-0 text-gold-500')<span>{{ $item }}</span></li>
                            @endforeach
                        </ul>
                    @endif
                </section>
            @endforeach

            @if (! empty($page['value_cards']))
                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($page['value_cards'] as $card)
                        {{-- Mesmo padrão dos cartões "Frentes de atuação" (Sobre): cantoneiras, ícone e título. --}}
                        <div class="card p-6">
                            @if (! empty($card['icon']))
                                <span class="flex size-11 items-center justify-center rounded-lg bg-olive-100 text-olive-700">@svg($card['icon'], 'size-6')</span>
                            @endif
                            <h3 class="@if (! empty($card['icon'])) mt-4 @endif font-sans text-base font-semibold tracking-normal text-olive-950">{{ $card['title'] }}</h3>
                            <p class="mt-2 text-sm text-stone-600">{{ $card['description'] }}</p>
                        </div>
                    @endforeach
                </div>
            @endif

            @if (! empty($page['timeline']))
                <ol class="relative ms-3 border-s-2 border-olive-200">
                    @foreach ($page['timeline'] as $step)
                        <li class="ms-6 pb-8 last:pb-0">
                            <span class="absolute -start-[9px] mt-1.5 size-4 rounded-full border-2 border-white bg-gold-500"></span>
                            <p class="font-display text-lg font-semibold tracking-wide text-olive-800">{{ $step['label'] }}</p>
                            <p class="text-stone-600">{{ $step['description'] }}</p>
                        </li>
                    @endforeach
                </ol>
            @endif

            @if (! empty($page['lyrics']))
                <section class="card bg-olive-50/50 p-6 sm:p-10">
                    <h2 class="font-display text-2xl font-semibold tracking-wide text-olive-900 uppercase">{{ $page['lyrics_heading'] ?? 'Letra' }}</h2>
                    {{-- Letra em colunas que se leem de cima para baixo (como numa folha de canto), sem quebrar estrofes.
                         O refrão ganha um filete dourado; indicações entre parênteses saem em itálico. --}}
                    <div class="mt-6 gap-12 md:columns-2">
                        @foreach (collect($page['lyrics'])->map(fn ($s) => $s + ['chorus' => str_starts_with(mb_strtolower($s['title'] ?? ''), 'refrão')]) as $stanza)
                            <div @class(['mb-8 break-inside-avoid', 'border-l-2 border-gold-500 pl-5' => $stanza['chorus']])>
                                @if (! empty($stanza['title']))
                                    <p @class(['text-xs font-semibold tracking-[0.2em] uppercase', 'text-gold-700' => $stanza['chorus'], 'text-olive-600' => ! $stanza['chorus']])>{{ $stanza['title'] }}</p>
                                @endif
                                <div @class(['mt-2 leading-relaxed', 'font-medium text-olive-900' => $stanza['chorus'], 'text-stone-800' => ! $stanza['chorus']])>
                                    @foreach ($stanza['lines'] ?? [] as $line)
                                        @if ($line === '')
                                            <div class="h-3"></div>
                                        @elseif (str_starts_with($line, '('))
                                            <p class="text-sm font-normal text-stone-500 italic">{{ $line }}</p>
                                        @else
                                            <p>{{ $line }}</p>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                    @if (! empty($page['download_pdf_url']))
                        <a href="{{ $link($page['download_pdf_url']) }}" class="btn-outline mt-8" download>@svg('heroicon-o-arrow-down-tray', 'size-4') Baixar a letra (PDF)</a>
                    @endif
                </section>
            @endif

            @if (isset($page['link_groups']))
                @include('site.institutional._useful-links', ['groups' => $page['link_groups']])
            @endif

            @if (! empty($page['spotlight']))
                <div class="rounded-xl bg-olive-800 p-8 text-white">
                    <h2 class="font-display text-2xl font-semibold tracking-wide uppercase">{{ $page['spotlight']['title'] }}</h2>
                    <p class="mt-3 text-olive-100">{{ $page['spotlight']['description'] }}</p>
                    @if (! empty($page['spotlight']['chips']))
                        <div class="mt-4 flex flex-wrap gap-2">
                            @foreach ($page['spotlight']['chips'] as $chip)
                                <span class="rounded-full bg-white/10 px-3 py-1 text-xs font-semibold text-gold-300">{{ $chip }}</span>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endif
        </div>

        <aside class="space-y-6 lg:sticky lg:top-28 lg:h-fit">
            <nav class="card p-5" aria-label="{{ $page['group'] }}">
                <p class="text-xs font-semibold tracking-[0.2em] text-olive-600 uppercase">{{ $page['group'] }}</p>
                <ul class="mt-3 grid gap-1 text-sm">
                    @foreach ($siblings as $s => $sibling)
                        <li><a href="{{ \App\Support\InstitutionalMenu::url($s) }}" @class(['block rounded px-2 py-1.5', 'bg-olive-100 font-semibold text-olive-900' => $s === $slug, 'text-stone-700 hover:bg-stone-100' => $s !== $slug])>{{ $sibling['menu'] ?? $sibling['title'] }}</a></li>
                    @endforeach
                </ul>
            </nav>
            @if (! empty($page['resources']))
                <div class="card p-5">
                    <p class="text-xs font-semibold tracking-[0.2em] text-olive-600 uppercase">Veja também</p>
                    <ul class="mt-3 grid gap-3 text-sm">
                        @foreach ($page['resources'] as $r)
                            <li>
                                <a href="{{ $link($r['url']) }}" class="font-medium text-olive-800 hover:underline" @if (! empty($r['external'])) target="_blank" rel="noopener" @endif>{{ $r['label'] }}</a>
                                <span class="block text-xs text-stone-500">{{ $r['type'] ?? '' }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </aside>
    </div>
</x-layouts.site>
