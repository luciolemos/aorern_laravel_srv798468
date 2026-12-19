<x-layouts.site title="Turmas do NPOR" description="As turmas de oficiais R/2 formadas pelo NPOR do 16º BI Mtz, em Natal, ano a ano.">
    <x-page-header title="Turmas do NPOR" kicker="Origem" :crumbs="['Turmas do NPOR' => null]"
        lead="Do NPOR do 16º BI Mtz para a reserva: as turmas de oficiais R/2 formadas em Natal, ano a ano." />

    @if ($turmas->isEmpty())
        <section class="container-site mt-16 text-center">
            <p class="text-stone-500">As turmas serão publicadas em breve.</p>
        </section>
    @else
        {{-- Resumo e atalhos por década --}}
        <section class="container-site mt-10">
            <dl class="grid grid-cols-3 divide-x divide-sand-200 border-y border-sand-200 bg-white text-center">
                <div class="px-2 py-5">
                    <dt class="font-mono text-[0.65rem] tracking-[0.2em] text-stone-500 uppercase">Turmas</dt>
                    <dd class="mt-1 font-stencil text-3xl text-olive-900">{{ $turmas->count() }}</dd>
                </div>
                <div class="px-2 py-5">
                    <dt class="font-mono text-[0.65rem] tracking-[0.2em] text-stone-500 uppercase">Associados</dt>
                    <dd class="mt-1 font-stencil text-3xl text-olive-900">{{ $totalMembers }}</dd>
                </div>
                <div class="px-2 py-5">
                    <dt class="font-mono text-[0.65rem] tracking-[0.2em] text-stone-500 uppercase">Desde</dt>
                    <dd class="mt-1 font-stencil text-3xl text-olive-900">{{ $turmas->last()['year'] }}</dd>
                </div>
            </dl>
            @if ($decades->count() > 1)
                <nav class="mt-6 flex flex-wrap gap-2" aria-label="Décadas">
                    @foreach ($decades as $decade => $items)
                        <a href="#decada-{{ $decade }}" class="border border-olive-300 px-3 py-1 font-mono text-xs tracking-[0.15em] text-olive-800 uppercase hover:border-gold-500 hover:bg-gold-500 hover:text-olive-950">// Anos {{ $decade }}</a>
                    @endforeach
                </nav>
            @endif
        </section>

        {{-- Linha do tempo --}}
        <section class="container-site mt-12">
            @foreach ($decades as $decade => $items)
                <h2 id="decada-{{ $decade }}" class="scroll-mt-24 font-mono text-xs tracking-[0.3em] text-gold-600 uppercase @if (! $loop->first) mt-14 @endif">// Década de {{ $decade }}</h2>

                <ol class="relative mt-6 border-l-2 border-olive-200 pl-6 sm:pl-10">
                    @foreach ($items as $t)
                        @php($class = $t['class'])
                        <li id="turma-{{ $t['year'] }}" class="relative scroll-mt-24 pb-10 last:pb-0">
                            {{-- marco na linha --}}
                            <span class="absolute top-2 -left-[calc(1.5rem+7px)] size-3 rotate-45 bg-gold-500 ring-4 ring-sand-50 sm:-left-[calc(2.5rem+7px)]" aria-hidden="true"></span>

                            <div class="grid gap-5 md:grid-cols-[9rem_1fr] md:gap-8">
                                <div>
                                    <p class="font-stencil text-5xl leading-none text-olive-900">{{ $t['year'] }}</p>
                                    @if ($class?->name)
                                        <p class="mt-2 font-display text-sm font-semibold tracking-[0.12em] text-gold-700 uppercase">{{ $class->name }}</p>
                                    @endif
                                </div>

                                <article class="card overflow-hidden">
                                    @if ($class?->photoUrl())
                                        <img src="{{ $class->photoUrl() }}" alt="Foto da turma {{ $t['year'] }} do NPOR" class="aspect-[16/9] w-full object-cover md:aspect-[21/9]" loading="lazy">
                                    @endif
                                    <div class="p-5 sm:p-6">
                                        @if ($class?->description)
                                            <p class="text-stone-700">{{ $class->description }}</p>
                                        @endif
                                        <div @class(['flex flex-wrap items-center justify-between gap-3', 'mt-4 border-t border-sand-200 pt-4' => $class?->description])>
                                            <p class="flex items-center gap-2 font-mono text-xs tracking-[0.15em] text-olive-700 uppercase">
                                                @svg('heroicon-o-user-group', 'size-4 text-gold-600')
                                                @if ($t['members'] > 0)
                                                    {{ $t['members'] }} {{ $t['members'] === 1 ? 'associado' : 'associados' }} na AORE/RN
                                                @else
                                                    Nenhum associado ainda
                                                @endif
                                            </p>
                                            @if ($class?->album?->is_published)
                                                <a href="{{ route('gallery.show', $class->album) }}" class="inline-flex items-center gap-1.5 font-display text-sm font-semibold tracking-[0.1em] text-olive-700 uppercase hover:text-gold-700">
                                                    @svg('heroicon-o-photo', 'size-4') Fotos da turma
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </article>
                            </div>
                        </li>
                    @endforeach
                </ol>
            @endforeach
        </section>
    @endif

    {{-- Chamada para filiação --}}
    <section class="container-site mt-16">
        <div class="relative overflow-hidden bg-olive-950 px-6 py-10 text-center text-white sm:px-10">
            <div class="bg-tactical-grid pointer-events-none absolute inset-0"></div>
            <div class="relative">
                <p class="font-mono text-xs tracking-[0.25em] text-gold-300 uppercase">// Sua turma não está aqui?</p>
                <p class="stencil mt-3 text-2xl sm:text-3xl">Apresente-se e traga a sua turma</p>
                <p class="mx-auto mt-3 max-w-xl text-sand-200">Formado pelo NPOR do 16º BI Mtz? Filie-se à AORE/RN e ajude a reunir os companheiros do seu ano.</p>
                <div class="mt-6 flex flex-col justify-center gap-3 sm:flex-row">
                    <a href="{{ route('membership.create') }}" class="btn-gold px-6 py-3 text-base"><x-icon.mira class="size-5" /> Quero me filiar</a>
                    <a href="{{ route('contact') }}" class="btn-ghost-light px-6 py-3 text-base">Enviar foto da turma</a>
                </div>
            </div>
        </div>
    </section>
</x-layouts.site>
