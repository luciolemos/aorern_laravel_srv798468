{{-- Um hino ou canção: áudio, letra (estrofes de Song::stanzas, estribilho com filete dourado) e impressão. --}}
<x-layouts.site :title="$song->title" :description="trim($song->title.'. '.$song->credits().'. Letra'.($song->audio ? ' e áudio' : '').'.')">
    <x-page-header :title="$song->title" :kicker="$song->group->getLabel()" :lead="$song->credits() ?: null"
        :crumbs="['Institucional' => route('institutional.index'), 'Hinos e canções' => route('institutional.songs'), $song->title => null]" />

    <div class="container-site mt-12 grid gap-12 lg:grid-cols-[1fr_18rem]">
        <div class="min-w-0 space-y-10">
            @if ($song->description)
                <div class="max-w-3xl space-y-3 text-stone-700">
                    @foreach (preg_split('/\n\s*\n/', trim($song->description)) as $paragraph)
                        <p>{!! nl2br(e($paragraph)) !!}</p>
                    @endforeach
                </div>
            @endif

            @if ($song->audioUrl() || $song->video_url)
                <div class="card p-6">
                    @if ($song->audioUrl())
                        <p class="font-semibold text-olive-900">Ouça {{ str_starts_with(mb_strtolower($song->title), 'hino') ? 'o' : 'a' }} {{ $song->title }}</p>
                        <audio controls preload="none" class="mt-3 w-full"><source src="{{ $song->audioUrl() }}" type="audio/mpeg"></audio>
                        @if ($song->audio_credit)
                            <p class="mt-2 text-xs text-stone-500">{{ $song->audio_credit }}</p>
                        @endif
                    @endif
                    @if ($song->video_url)
                        <a href="{{ $song->video_url }}" target="_blank" rel="noopener" @class(['btn-outline', 'mt-4' => $song->audioUrl()])>@svg('heroicon-o-play-circle', 'size-5') Assistir à gravação</a>
                    @endif
                </div>
            @endif

            <section class="card bg-olive-50/50 p-6 sm:p-10">
                <h2 class="font-display text-2xl font-semibold tracking-wide text-olive-900 uppercase">Letra</h2>
                <div class="mt-6 gap-12 md:columns-2">
                    @foreach ($song->stanzas() as $stanza)
                        <div @class(['mb-8 break-inside-avoid', 'border-l-2 border-gold-500 pl-5' => $stanza['chorus']])>
                            @if ($stanza['title'])
                                <p @class(['text-xs font-semibold tracking-[0.2em] uppercase', 'text-gold-700' => $stanza['chorus'], 'text-olive-600' => ! $stanza['chorus']])>{{ $stanza['title'] }}</p>
                            @endif
                            <div @class(['leading-relaxed', 'mt-2' => $stanza['title'], 'font-medium text-olive-900' => $stanza['chorus'], 'text-stone-800' => ! $stanza['chorus']])>
                                @foreach ($stanza['lines'] as $line)
                                    @if (str_starts_with($line, '(') && str_ends_with($line, ')'))
                                        <p class="text-sm font-normal text-stone-500 italic">{{ $line }}</p>
                                    @else
                                        <p>{{ $line }}</p>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
                <a href="{{ route('institutional.songs.print', $song) }}" target="_blank" class="btn-outline mt-2">@svg('heroicon-o-printer', 'size-4') Imprimir a letra</a>
            </section>

            @if ($song->source)
                <p class="text-sm text-stone-500">
                    Fonte da letra:
                    @if ($song->sourceUrl())
                        <a href="{{ $song->sourceUrl() }}" target="_blank" rel="noopener" class="underline underline-offset-2 hover:text-olive-800">{{ parse_url($song->sourceUrl(), PHP_URL_HOST) }}</a>
                    @else
                        {{ $song->source }}
                    @endif
                </p>
            @endif
        </div>

        <aside class="space-y-6 lg:sticky lg:top-28 lg:h-fit">
            <nav class="card p-5" aria-label="{{ $song->group->getLabel() }}">
                <p class="text-xs font-semibold tracking-[0.2em] text-olive-600 uppercase">{{ $song->group->getLabel() }}</p>
                <ul class="mt-3 grid gap-1 text-sm">
                    @foreach ($siblings as $sibling)
                        @if ($sibling->slug === $song->slug)
                            <li><span class="block rounded bg-olive-100 px-2 py-1.5 font-semibold text-olive-900" aria-current="page">{{ $sibling->title }}</span></li>
                        @else
                            <li><a href="{{ route('institutional.songs.show', $sibling) }}" class="block rounded px-2 py-1.5 text-stone-700 hover:bg-stone-100">{{ $sibling->title }}</a></li>
                        @endif
                    @endforeach
                </ul>
                <a href="{{ route('institutional.songs') }}" class="mt-4 inline-flex items-center gap-1 text-sm font-semibold text-olive-800 hover:underline">Todos os hinos e canções @svg('heroicon-m-arrow-right', 'size-4')</a>
            </nav>
        </aside>
    </div>
</x-layouts.site>
