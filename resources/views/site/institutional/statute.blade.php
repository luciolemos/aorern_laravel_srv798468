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

    {{-- Impressão: capa (página 1) e sumário (página 2). Na tela, não aparecem. --}}
    <section class="statute-cover hidden print:flex" aria-hidden="true">
        <img src="{{ asset('images/brand/kit/01-marca-nominal/aorern-nome-completo-positivo.svg') }}" alt="AORE/RN" class="w-[64mm]">

        <div>
            <p class="font-mono text-[9pt] tracking-[0.35em] text-gold-700 uppercase">// Documento institucional</p>
            <h1 class="stencil mt-[4mm] text-[46pt] leading-[0.95] text-olive-950">Estatuto<br>Social</h1>
            <div class="mt-[6mm] flex items-center"><span class="h-[0.6mm] w-[38mm] bg-gold-500"></span><span class="size-[2.4mm] rotate-45 bg-gold-500"></span></div>
            <p class="mt-[6mm] font-display text-[17pt] font-semibold tracking-wide text-olive-800 uppercase">{{ $version->title }}</p>
            <dl class="mt-[5mm] grid grid-cols-[auto_1fr] gap-x-[5mm] gap-y-[1.5mm] text-[10pt] text-stone-700">
                @if ($version->approved_on)<dt class="font-mono text-[8pt] tracking-[0.2em] text-stone-500 uppercase">Aprovado</dt><dd>em assembleia, {{ $version->approved_on->format('d/m/Y') }}</dd>@endif
                @if ($version->registered_on)<dt class="font-mono text-[8pt] tracking-[0.2em] text-stone-500 uppercase">Registrado</dt><dd>{{ $version->registered_on->format('d/m/Y') }}</dd>@endif
                @if ($version->registry)<dt class="font-mono text-[8pt] tracking-[0.2em] text-stone-500 uppercase">Cartório</dt><dd>{{ $version->registry }}</dd>@endif
            </dl>
        </div>

        <div class="space-y-[6mm]">
            <p class="font-display text-[10pt] tracking-[0.12em] text-olive-800 uppercase">
                Fundada em {{ config('site.founded_on') }} · Filiada ao {{ config('site.affiliation.short') }} · CNPJ {{ config('site.cnpj') }}
            </p>
            <div class="flex items-end gap-[5mm] border-t border-gold-500/50 pt-[5mm]">
                <div class="w-[24mm] shrink-0 [&_svg]:block [&_svg]:size-full">{!! \App\Support\QrCode::svg(route('institutional.statute'), 140) !!}</div>
                <div class="text-[8.5pt] leading-snug text-stone-600">
                    <p class="font-semibold text-olive-900">Versão online, sempre atualizada</p>
                    <p class="font-mono text-[8pt]">{{ preg_replace('#^https?://#', '', route('institutional.statute')) }}</p>
                    <p class="mt-[2mm]">Texto de referência. Em caso de divergência, vale o Estatuto registrado em cartório. Impresso em {{ now()->format('d/m/Y') }}.</p>
                </div>
            </div>
        </div>
    </section>

    <nav class="statute-print-toc hidden print:block" aria-hidden="true">
        <p class="font-mono text-[8pt] tracking-[0.3em] text-gold-700 uppercase">// Estatuto Social · {{ $version->title }}</p>
        <h2 class="stencil mt-[3mm] text-[26pt] text-olive-950">Sumário</h2>
        <div class="mt-[3mm] flex items-center"><span class="h-[0.5mm] w-[24mm] bg-gold-500"></span><span class="size-[1.8mm] rotate-45 bg-gold-500"></span></div>
        <ol class="mt-[8mm] text-[10.5pt]">
            @foreach ($statute->chapters as $chapter)
                <li class="flex items-baseline gap-[3mm] border-b border-dotted border-stone-300 py-[2.2mm]">
                    <span class="w-[30mm] shrink-0 font-mono text-[8pt] tracking-[0.15em] text-gold-700 uppercase">{{ $chapter['label'] }}</span>
                    <span class="flex-1 text-stone-800">{{ $chapter['title'] }}</span>
                    <span class="shrink-0 font-mono text-[8pt] text-stone-500">{{ \App\Support\StatuteDocument::range($chapter) }}</span>
                </li>
            @endforeach
        </ol>
    </nav>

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
