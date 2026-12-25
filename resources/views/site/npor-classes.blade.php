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

        {{-- Lista compacta: uma linha por turma; a que tem foto, texto ou álbum abre (details) e mostra o resto.
             As fotos ficam dentro do details fechado e só carregam quando a turma é aberta. --}}
        <section class="container-site mt-12">
            @foreach ($decades as $decade => $items)
                <h2 id="decada-{{ $decade }}" class="scroll-mt-24 font-mono text-xs tracking-[0.3em] text-gold-600 uppercase @if (! $loop->first) mt-12 @endif">// Década de {{ $decade }}</h2>

                <ul class="mt-4 divide-y divide-sand-200 border-y border-sand-200 bg-white">
                    @foreach ($items as $t)
                        @php($class = $t['class'])
                        @php($album = $class?->album?->is_published ? $class->album : null)
                        @php($expandable = $class?->photoUrl() || filled($class?->description) || $album)
                        <li id="turma-{{ $t['year'] }}" class="scroll-mt-24">
                            @if ($expandable)
                                <details class="group" data-turma>
                                    <summary class="flex cursor-pointer list-none items-center gap-4 px-4 py-4 transition hover:bg-olive-50/60 sm:gap-6 sm:px-6 [&::-webkit-details-marker]:hidden">
                                        @include('site._npor-class-row')
                                        @svg('heroicon-m-chevron-down', 'size-5 shrink-0 text-olive-600 transition group-open:rotate-180')
                                    </summary>
                                    <div class="grid gap-5 border-t border-sand-200 bg-sand-50/60 px-4 py-5 sm:px-6 md:grid-cols-[minmax(0,22rem)_1fr] md:gap-8">
                                        @if ($class?->photoUrl())
                                            <a href="{{ $class->photoUrl() }}" target="_blank" rel="noopener" class="block ring-1 ring-olive-950/10 transition hover:ring-gold-500" title="Abrir a foto em tamanho cheio">
                                                <img src="{{ $class->photoUrl() }}" alt="Foto da turma {{ $t['year'] }} do NPOR" class="aspect-[4/3] w-full object-cover" loading="lazy">
                                            </a>
                                        @endif
                                        <div @class(['md:col-span-2' => ! $class?->photoUrl()])>
                                            @if (filled($class?->description))
                                                <p class="leading-relaxed text-stone-700">{{ $class->description }}</p>
                                            @endif
                                            @if ($album)
                                                <a href="{{ route('gallery.show', $album) }}" @class(['btn-outline', 'mt-4' => filled($class?->description)])>
                                                    @svg('heroicon-o-photo', 'size-4') Fotos da turma
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </details>
                            @else
                                <div class="flex items-center gap-4 px-4 py-4 sm:gap-6 sm:px-6">
                                    @include('site._npor-class-row')
                                    <span class="size-5 shrink-0" aria-hidden="true"></span>
                                </div>
                            @endif
                        </li>
                    @endforeach
                </ul>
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
