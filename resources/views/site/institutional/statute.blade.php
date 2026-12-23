{{-- Estatuto Social (App\Models\StatuteVersion, texto lido por App\Support\StatuteDocument). --}}
@php($dates = collect([$version->approved_on ? 'aprovado em '.$version->approved_on->format('d/m/Y') : null, $version->registered_on ? 'registrado em '.$version->registered_on->format('d/m/Y') : null])->filter()->implode(' e '))
@php($pdf = $version->pdfUrl())
<x-layouts.site title="Estatuto Social" description="Estatuto Social da AORE/RN: texto com sumário, busca por artigo e impressão.">
    <div class="print:hidden">
        <x-page-header title="Estatuto Social" kicker="Institucional" :crumbs="['Institucional' => route('institutional.index'), 'Estatuto Social' => null]"
            :lead="$version->title.($dates ? ', '.$dates : '').'.'">
            <div class="mt-8 flex flex-wrap gap-3">
                <button type="button" onclick="window.print()" class="btn-gold">@svg('heroicon-o-printer', 'size-5') Imprimir ou salvar em PDF</button>
                @if ($pdf)
                    <a href="{{ $pdf }}" class="btn-ghost-light">@svg('heroicon-o-document-arrow-down', 'size-5') PDF registrado</a>
                @endif
            </div>
        </x-page-header>
    </div>

    {{-- Cabeçalho só da impressão --}}
    <header class="hidden print:block">
        <p class="font-mono text-xs tracking-[0.3em] text-olive-700 uppercase">{{ config('site.short_name') }} · {{ config('site.name') }}</p>
        <h1 class="stencil mt-2 text-3xl text-olive-950">Estatuto Social</h1>
        <p class="mt-1 text-sm text-stone-600">{{ $version->title }}{{ $dates ? ', '.$dates : '' }}.</p>
        <p class="mt-1 text-xs text-stone-500">Texto de referência. Vale o Estatuto registrado em cartório. Impresso de {{ route('institutional.statute') }} em {{ now()->format('d/m/Y') }}.</p>
    </header>

    <section class="container-site mt-10 grid gap-8 lg:grid-cols-[18rem_minmax(0,1fr)] print:mt-6 print:block" data-statute>
        {{-- Sumário e busca --}}
        <aside class="print:hidden">
            <div class="card p-4 lg:sticky lg:top-28 lg:flex lg:max-h-[calc(100vh-8rem)] lg:flex-col">
                <label for="statute-search" class="form-label">Buscar no Estatuto</label>
                <div class="relative mt-1">
                    @svg('heroicon-o-magnifying-glass', 'pointer-events-none absolute top-1/2 left-3 size-4 -translate-y-1/2 text-stone-400')
                    <input id="statute-search" type="search" data-statute-search class="form-input pl-9" placeholder="Palavra ou nº do artigo" autocomplete="off">
                </div>
                <p class="mt-2 font-mono text-xs text-stone-500" data-statute-count aria-live="polite">{{ $statute->articleCount() }} artigos</p>

                {{-- Celular: sumário recolhível --}}
                <details class="group mt-3 lg:hidden" data-statute-toc>
                    <summary class="flex cursor-pointer list-none items-center justify-between font-display text-sm font-semibold tracking-wider text-olive-900 uppercase">
                        Sumário
                        @svg('heroicon-o-chevron-down', 'size-4 transition group-open:rotate-180')
                    </summary>
                    <ol class="mt-2 max-h-[60vh] space-y-0.5 overflow-y-auto pr-1 text-sm">
                        @foreach ($statute->chapters as $chapter)
                            <li data-toc-for="{{ $chapter['id'] }}">
                                <a href="#{{ $chapter['id'] }}" class="block rounded-md px-2 py-1.5 text-stone-700 transition hover:bg-stone-100 hover:text-olive-900">
                                    <span class="block font-mono text-[0.65rem] tracking-[0.2em] text-gold-700 uppercase">{{ $chapter['label'] }} · {{ \App\Support\StatuteDocument::range($chapter) }}</span>
                                    <span class="leading-snug">{{ $chapter['title'] }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ol>
                </details>

                {{-- Computador: sumário com rolagem própria, dentro do cartão --}}
                <p class="mt-4 hidden font-display text-sm font-semibold tracking-wider text-olive-900 uppercase lg:block">Sumário</p>
                <ol class="-mr-2 mt-2 hidden min-h-0 flex-1 space-y-0.5 overflow-y-auto overscroll-contain pr-2 text-sm lg:block">
                        @foreach ($statute->chapters as $chapter)
                            <li data-toc-for="{{ $chapter['id'] }}">
                                <a href="#{{ $chapter['id'] }}" class="block rounded-md px-2 py-1.5 text-stone-700 transition hover:bg-stone-100 hover:text-olive-900">
                                    <span class="block font-mono text-[0.65rem] tracking-[0.2em] text-gold-700 uppercase">{{ $chapter['label'] }} · {{ \App\Support\StatuteDocument::range($chapter) }}</span>
                                    <span class="leading-snug">{{ $chapter['title'] }}</span>
                                </a>
                            </li>
                        @endforeach
                </ol>
            </div>
        </aside>

        <div class="min-w-0">
            @if ($preview)
                <div class="mb-6 flex items-start gap-3 rounded-md border border-amber-300 bg-amber-50 p-4 text-sm text-amber-900 print:hidden">
                    @svg('heroicon-o-eye', 'mt-0.5 size-5 shrink-0')
                    <p><strong>Pré-visualização da equipe.</strong> {{ $version->isDraft() ? 'Esta versão é um rascunho e não aparece no site.' : 'Esta é uma versão anterior; no site aparece a versão em vigor.' }}</p>
                </div>
            @endif

            <div class="mb-8 flex items-start gap-3 rounded-md border border-olive-200 bg-olive-50 p-4 text-sm text-olive-900 print:hidden">
                @svg('heroicon-o-scale', 'mt-0.5 size-5 shrink-0 text-olive-700')
                <p>
                    Texto de referência, transcrito do documento registrado. Em caso de divergência, vale o Estatuto registrado em cartório{{ $version->registry ? ' ('.$version->registry.')' : '' }}.
                    @if ($pdf)<a href="{{ $pdf }}" class="font-semibold text-olive-700 underline">Abrir o PDF registrado</a>.@endif
                </p>
            </div>

            <div class="statute-doc max-w-3xl text-[0.97rem] leading-relaxed text-stone-800">
                @foreach ($statute->preamble as $paragraph)
                    <p class="mb-3">{{ $paragraph }}</p>
                @endforeach

                @foreach ($statute->chapters as $chapter)
                    <section data-statute-chapter="{{ $chapter['id'] }}" class="mb-10">
                        @if ($chapter['part'])
                            <p class="mb-6 text-center font-display text-lg font-semibold tracking-[0.2em] text-olive-800 uppercase">{{ $chapter['part'] }}</p>
                        @endif
                        <h2 id="{{ $chapter['id'] }}" class="statute-chapter scroll-mt-4 border-b border-gold-500/40 pb-2">
                            <span class="block font-mono text-xs tracking-[0.3em] text-gold-700 uppercase">{{ $chapter['label'] }}</span>
                            <span class="font-display text-xl font-semibold tracking-wide text-olive-900 uppercase sm:text-2xl">{{ $chapter['title'] }}</span>
                        </h2>
                        @foreach ($chapter['intro'] as $paragraph)
                            <p class="mt-3">{{ $paragraph }}</p>
                        @endforeach

                        @foreach ($chapter['articles'] as $article)
                            <article id="{{ $article['id'] }}" data-statute-article data-number="{{ $article['number'] }}" data-search="{{ $article['text'] }}"
                                class="group relative -mx-3 mt-4 scroll-mt-4 rounded-md px-3 py-1 transition target:bg-gold-300/25 print:mx-0 print:px-0">
                                @foreach ($article['paragraphs'] as $paragraph)
                                    @php($plain = ltrim(strip_tags((string) $paragraph)))
                                    <p @class(['mt-1.5', 'pl-5' => ! $loop->first && ! str_starts_with($plain, '§') && ! str_starts_with($plain, 'Único') && ! str_starts_with($plain, 'A referida')])>{{ $paragraph }}</p>
                                @endforeach
                                <a href="#{{ $article['id'] }}" data-copy-link aria-label="Copiar o link do {{ $article['label'] }}" title="Copiar o link do {{ $article['label'] }}"
                                    class="absolute top-1 -right-8 hidden rounded p-1 text-stone-400 opacity-0 transition group-hover:opacity-100 hover:text-olive-700 focus:opacity-100 sm:block print:hidden">
                                    @svg('heroicon-o-link', 'size-4')
                                </a>
                            </article>
                        @endforeach
                    </section>
                @endforeach

                <p class="hidden rounded-md border border-dashed border-stone-300 p-6 text-center text-stone-500" data-statute-empty>Nenhum artigo com esse termo.</p>

                @if ($statute->closing)
                    <div class="mt-12 border-t border-stone-200 pt-6 text-sm text-stone-600" data-statute-closing>
                        @foreach ($statute->closing as $paragraph)
                            <p class="mt-1.5">{{ $paragraph }}</p>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </section>
</x-layouts.site>
