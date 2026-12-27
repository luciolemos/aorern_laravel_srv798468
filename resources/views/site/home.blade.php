<x-layouts.site>
    {{-- Topo --}}
    <section class="relative overflow-hidden bg-olive-950 text-white">
        <img src="{{ asset('images/om-1600.webp') }}" alt="" class="absolute inset-0 size-full object-cover opacity-30 grayscale-[60%] sepia-[25%]" fetchpriority="high">
        <div class="absolute inset-0 bg-gradient-to-r from-olive-950 via-olive-950/90 to-olive-900/40"></div>
        {{-- Carta de Muriú alinhada pelo PCot 62: com background-position igual à posição do ponto na carta (em %),
             o ponto cai no mesmo % da seção em qualquer tela. O ponto é um topo real de ~61 m (relevo SRTM), em
             -5.5576, -35.2723: tools/carta-topografica/muriu. --}}
        <div class="bg-topo pointer-events-none absolute inset-0 lg:[background-position:52.1%_30.4%]"></div>
        <div class="bg-tactical-grid pointer-events-none absolute inset-0"></div>
        {{-- PCot 62 com pulso de radar (computador): o ponto onde era feito o exercício de defensiva do NPOR.
             Os anéis começam depois que a ficha termina de se digitar (data-radar; resources/js/app.js). --}}
        <div class="radar pointer-events-none absolute hidden lg:block" style="left: 52.1%; top: 30.4%" data-radar aria-hidden="true">
            <svg class="radar-rings" viewBox="-150 -150 300 300"><circle r="149" /><circle r="149" /><circle r="149" /></svg>
            <span class="radar-dot"></span>
            <span class="radar-label">PCot 62</span>
        </div>
        <div class="container-site relative grid items-center gap-12 py-20 lg:grid-cols-[1.3fr_1fr] lg:items-start lg:pt-12 lg:pb-24">
            <div>
                <p class="font-mono text-xs tracking-[0.3em] text-gold-400 uppercase">// Natal · Rio Grande do Norte · Fundada em 1993</p>
                <h1 class="stencil mt-5 text-5xl leading-[1.02] sm:text-7xl">
                    Oficiais<br>da Reserva<br><span class="text-gold-400">do Exército</span>
                </h1>
                <div class="gold-rule mt-6"></div>
                <p class="mt-7 max-w-xl text-lg leading-relaxed text-sand-100/90">
                    A AORE/RN congrega os oficiais R/2 formados pelo NPOR do 16º BI Mtz, preserva as tradições militares e mantém vivo o vínculo entre a reserva, a ativa e a sociedade potiguar.
                </p>
                <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:flex-wrap">
                    <a href="{{ route('membership.create') }}" class="btn-gold px-6 py-3 text-base"><x-icon.mira class="size-5" /> Quero me filiar</a>
                    <a href="{{ route('about') }}" class="btn-ghost-light px-6 py-3 text-base">@svg('heroicon-o-map', 'size-5') Conheça a associação</a>
                </div>
            </div>
            {{-- Ficha de identificação (dossiê). No computador, na primeira visita da sessão, ela "se digita"
                 (data-typewriter; resources/js/app.js e .tw-* em app.css). O script em linha logo abaixo arma o
                 efeito antes da pintura, para a ficha pronta não piscar antes de sumir. --}}
            <div class="hidden justify-end lg:flex">
                <figure class="relative w-full max-w-lg" data-typewriter>
                    <script>
                        (() => {
                            const fig = document.currentScript.parentElement;
                            try {
                                if (matchMedia('(min-width: 1024px)').matches && !matchMedia('(prefers-reduced-motion: reduce)').matches && !sessionStorage.getItem('ficha-digitada')) {
                                    fig.classList.add('tw-armed');
                                }
                            } catch (e) {}
                        })();
                    </script>
                    <div class="relative overflow-hidden bg-olive-950/80 px-9 pt-7 pb-8 shadow-2xl ring-1 ring-gold-500/30 backdrop-blur-sm">
                        <div class="bg-tactical-grid pointer-events-none absolute inset-0"></div>
                        <span class="absolute top-0 left-0 size-6 border-t-2 border-l-2 border-gold-500"></span>
                        <span class="absolute top-0 right-0 size-6 border-t-2 border-r-2 border-gold-500"></span>
                        <span class="absolute bottom-0 left-0 size-6 border-b-2 border-l-2 border-gold-500"></span>
                        <span class="absolute right-0 bottom-0 size-6 border-r-2 border-b-2 border-gold-500"></span>

                        <div class="relative">
                            <div data-tw="fade" class="flex items-center justify-between border-b border-gold-500/25 pb-3 font-mono text-[0.65rem] tracking-[0.2em] text-sand-300 uppercase">
                                <span class="flex items-center gap-2"><span class="size-1.5 animate-pulse rounded-full bg-gold-500"></span> Ficha de identificação</span>
                                <span>Nº 001/RN</span>
                            </div>

                            <p data-tw="glitch" class="stencil mt-6 text-6xl leading-none text-white">AORE/RN</p>
                            <p data-tw="glitch" class="stencil mt-2 text-2xl text-gold-400">Fundada em 1993</p>
                            <div data-tw="line" class="gold-rule mt-5"></div>

                            <dl class="mt-6 space-y-3 font-mono text-sm uppercase">
                                @foreach ([
                                    'Fundação' => '10 Dez 1993',
                                    'Sede' => '16º BI Mtz · Tirol',
                                    'Cidade' => 'Natal · RN',
                                    'Origem' => 'NPOR · 16º BI Mtz',
                                    'Quadro' => 'Oficiais R/2',
                                    'Filiação' => config('site.affiliation.short'),
                                    'Coord' => "05°47'S 035°12'W",
                                ] as $label => $value)
                                    <div class="flex items-baseline gap-3">
                                        <dt data-tw="type" class="tracking-[0.2em] text-sand-300">{{ $label }}</dt>
                                        <span data-tw="line" class="flex-1 translate-y-[-0.2rem] border-b border-dotted border-sand-300/40" aria-hidden="true"></span>
                                        <dd data-tw="type" class="tracking-wider text-white">
                                            @if ($label === 'Filiação')
                                                <a href="{{ \App\Support\InstitutionalMenu::url('cnor') }}" class="underline decoration-gold-500/60 underline-offset-4 hover:text-gold-300" title="{{ config('site.affiliation.name') }}">{{ $value }}</a>
                                            @else
                                                {{ $value }}
                                            @endif
                                        </dd>
                                    </div>
                                @endforeach
                            </dl>

                            <p data-tw="type" class="mt-8 font-mono text-[0.6rem] leading-relaxed tracking-[0.25em] text-sand-300/60 uppercase">
                                AORE-RN // 1993 // R-2<br>Classificação: ostensivo
                            </p>
                        </div>
                    </div>
                    <figcaption class="mt-3 flex justify-between font-mono text-[0.65rem] tracking-[0.2em] text-sand-300/80 uppercase">
                        <span>// Ficha institucional</span>
                        <span>Natal · RN</span>
                    </figcaption>
                </figure>
            </div>
        </div>
    </section>

    {{-- Pilares --}}
    <section class="relative z-10 -mt-10">
        <div class="container-site grid gap-4 md:grid-cols-3">
            @foreach ([
                ['icon' => 'heroicon-o-user-group', 'title' => 'Camaradagem', 'text' => 'Encontros, solenidades e integração entre turmas do NPOR de todas as gerações.'],
                ['icon' => 'heroicon-o-flag', 'title' => 'Tradição', 'text' => 'Preservação dos símbolos, da memória e da cultura militar do Exército Brasileiro.'],
                ['icon' => 'heroicon-o-building-library', 'title' => 'Representação', 'text' => 'Presença cívica e institucional dos oficiais da reserva junto à sociedade.'],
            ] as $pillar)
                <div class="card flex gap-4 p-6">
                    <span class="flex size-12 shrink-0 items-center justify-center rounded-sm bg-olive-800 text-gold-400 ring-1 ring-gold-500/30">@svg($pillar['icon'], 'size-6')</span>
                    <div>
                        <h2 class="font-display text-xl font-bold tracking-[0.12em] text-olive-900 uppercase">{{ $pillar['title'] }}</h2>
                        <p class="mt-1 text-sm text-stone-600">{{ $pillar['text'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Notícias --}}
    @if ($posts->isNotEmpty())
        <section class="container-site mt-20">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="kicker">// 01 · Comunicação</p>
                    <h2 class="section-title mt-2">Últimas notícias</h2>
                </div>
                <a href="{{ route('news.index') }}" class="btn-outline">Todas as notícias @svg('heroicon-m-arrow-right', 'size-4')</a>
            </div>
            <div class="mt-8 grid gap-6 md:grid-cols-3">
                @foreach ($posts as $post)
                    <x-post-card :post="$post" />
                @endforeach
            </div>
        </section>
    @endif

    {{-- Filiação --}}
    <section class="container-site mt-20">
        <div class="relative overflow-hidden rounded-sm bg-olive-900 text-white ring-1 ring-gold-500/20">
            <div class="bg-tactical-grid pointer-events-none absolute inset-0"></div>
            <div class="pointer-events-none absolute -right-16 -bottom-16 size-80 opacity-10" style="background: url('{{ asset('images/distintivo-npor-dourado-820.webp') }}') center/contain no-repeat;"></div>
            <div class="relative grid gap-8 p-8 sm:p-12 lg:grid-cols-[1.4fr_1fr] lg:items-center">
                <div>
                    <p class="font-mono text-xs tracking-[0.3em] text-gold-400 uppercase">// 02 · Filiação</p>
                    <h2 class="stencil mt-3 text-3xl sm:text-5xl">Formado pelo NPOR<br>do 16º BI Mtz?<br><span class="text-gold-400">Apresente-se.</span></h2>
                    <p class="mt-4 max-w-xl text-sand-100/90">A filiação é para oficiais formados pelo NPOR do 16º Batalhão de Infantaria Motorizado, em Natal. O pedido é feito aqui pelo site, com seus dados militares e os documentos de comprovação. A secretaria analisa e responde por e-mail; aprovado, você recebe acesso à área do associado e à carteirinha digital.</p>
                </div>
                <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-1">
                    <a href="{{ route('membership.create') }}" class="btn-gold py-3 text-base"><x-icon.mira class="size-5" /> Solicitar filiação</a>
                    <a href="{{ route('membership.status') }}" class="btn-ghost-light py-3 text-base"><x-icon.bussola class="size-5" /> Acompanhar meu pedido</a>
                </div>
            </div>
        </div>
    </section>

    {{-- Datas militares --}}
    @if ($militaryDates->isNotEmpty())
        <section class="container-site mt-20">
            <div>
                <p class="kicker">// 03 · Calendário</p>
                <h2 class="section-title mt-2">Datas militares</h2>
                <p class="mt-2 max-w-2xl text-stone-600">As próximas datas que o Exército e a reserva comemoram.</p>
            </div>
            <ol class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($militaryDates as $date)
                    @php($isToday = $date['days'] === 0)
                    <li @class(['card relative flex flex-col p-5', 'ring-2 ring-gold-500' => $isToday])>
                        <div class="flex items-start justify-between gap-3">
                            <time datetime="{{ $date['date']->toDateString() }}" class="leading-none">
                                <span class="stencil block text-5xl text-olive-900">{{ $date['date']->format('d') }}</span>
                                <span class="mt-1 block font-mono text-sm tracking-[0.3em] text-gold-600">{{ \App\Support\Dtg::MONTHS[$date['date']->month - 1] }} {{ $date['date']->format('y') }}</span>
                            </time>
                            @if ($isToday)
                                <span class="rounded-sm bg-gold-500 px-2 py-1 font-mono text-xs font-bold tracking-[0.2em] text-olive-950">HOJE</span>
                            @else
                                <span class="rounded-sm bg-olive-900 px-2 py-1 font-mono text-xs tracking-[0.15em] text-gold-300" title="Faltam {{ $date['days'] }} {{ $date['days'] === 1 ? 'dia' : 'dias' }}">D-{{ $date['days'] }}</span>
                            @endif
                        </div>
                        <h3 class="mt-4 font-display text-xl font-bold tracking-[0.1em] text-olive-900 uppercase">{{ $date['name'] }}</h3>
                        <p class="mt-1 text-sm text-stone-600">{{ $date['text'] }}</p>
                        <p class="mt-auto pt-4 font-mono text-[0.68rem] tracking-[0.2em] text-olive-600 uppercase">{{ $date['date']->locale('pt_BR')->translatedFormat('l') }}</p>
                    </li>
                @endforeach
            </ol>
        </section>
    @endif

    {{-- Diretoria --}}
    @if ($term && $term->memberships->isNotEmpty())
        <section class="container-site mt-20">
            <div class="text-center">
                <p class="kicker">// 04 · Governança</p>
                <h2 class="section-title mt-2">Diretoria</h2>
                <p class="mt-2 font-mono text-sm tracking-wider text-stone-500">MANDATO {{ $term->period() }}</p>
                @if (filled($term->name))
                    <p class="mt-1 text-sm text-stone-600">Chapa “{{ $term->name }}”</p>
                @endif
            </div>
            <div class="mt-10 grid grid-cols-2 gap-6 sm:grid-cols-3 lg:grid-cols-6">
                @foreach ($term->memberships as $seat)
                    <x-board-seat :seat="$seat" />
                @endforeach
            </div>
            <div class="mt-8 text-center">
                <a href="{{ route('board') }}" class="btn-outline">Diretoria completa</a>
            </div>
        </section>
    @endif

    {{-- Galeria --}}
    @if ($albums->isNotEmpty())
        <section class="container-site mt-20">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="kicker">// 05 · Memória</p>
                    <h2 class="section-title mt-2">Galeria</h2>
                </div>
                <a href="{{ route('gallery.index') }}" class="btn-outline">Ver todos os álbuns @svg('heroicon-m-arrow-right', 'size-4')</a>
            </div>
            <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($albums as $album)
                    <a href="{{ route('gallery.show', $album) }}" class="group relative block aspect-[4/3] overflow-hidden rounded-sm bg-olive-900">
                        @if ($album->cover)
                            <img src="{{ $album->cover->url() }}" alt="" class="size-full object-cover opacity-90 transition duration-500 group-hover:scale-105" loading="lazy">
                        @endif
                        <span class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-olive-950/90 to-transparent p-4 pt-10 text-sm font-semibold text-white">{{ $album->name }}</span>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    {{-- Institucional --}}
    <section class="container-site mt-20">
        <div class="grid gap-6 md:grid-cols-3">
            @foreach ([
                ['slug' => 'npor-patrono', 'icon' => 'heroicon-o-star', 'label' => 'Patrono do NPOR'],
                ['slug' => 'cancao-aorern', 'icon' => 'heroicon-o-musical-note', 'label' => 'Canção da AORE/RN'],
                ['slug' => 'npor-historico', 'icon' => 'heroicon-o-book-open', 'label' => 'História do NPOR'],
            ] as $item)
                <a href="{{ \App\Support\InstitutionalMenu::url($item['slug']) }}" class="card group flex items-center gap-5 p-5 transition hover:border-olive-300 hover:shadow-md">
                    <span class="flex size-14 shrink-0 items-center justify-center rounded-sm bg-olive-800 text-gold-400 ring-1 ring-gold-500/30 transition group-hover:bg-olive-700">@svg($item['icon'], 'size-7')</span>
                    <span>
                        <span class="block font-display text-xl font-bold tracking-[0.12em] text-olive-900 uppercase">{{ $item['label'] }}</span>
                        <span class="text-sm text-olive-600 group-hover:underline">Saiba mais</span>
                    </span>
                </a>
            @endforeach
        </div>
    </section>

    {{-- Patrocinadores --}}
    @if ($sponsors->isNotEmpty())
        <section class="container-site mt-20">
            <p class="kicker text-center">// 06 · Apoio</p>
            <h2 class="section-title mt-2 text-center">Patrocinadores e parceiros</h2>
            {{-- Cada patrocinador: a logo abre a ficha com banner, descrição e contatos. As logos chegam niveladas
                 (moldura 600 × 300 com margem, App\Support\SponsorLogo); as feitas para fundo escuro ganham cartão oliva. --}}
            <div class="mt-8 flex flex-wrap items-stretch justify-center gap-6">
                @foreach ($sponsors as $sponsor)
                    @php($links = $sponsor->links())
                    <button type="button" data-sponsor-open="patrocinador-{{ $sponsor->id }}" aria-haspopup="dialog"
                        title="Conhecer {{ $sponsor->name }}" @class(['card group flex h-28 w-52 cursor-pointer items-center justify-center p-2 focus-visible:outline-2 focus-visible:outline-olive-600', 'border-olive-900! bg-olive-950! [--corner:var(--color-gold-500)]' => $sponsor->logo_dark])>
                        <img src="{{ $sponsor->logoUrl() }}" alt="{{ $sponsor->name }}" class="max-h-full max-w-full object-contain" loading="lazy">
                    </button>

                    <dialog id="patrocinador-{{ $sponsor->id }}" aria-labelledby="patrocinador-{{ $sponsor->id }}-nome"
                        class="m-auto w-[min(32rem,calc(100%-2rem))] overflow-hidden rounded-sm bg-white p-0 text-stone-800 shadow-2xl backdrop:bg-olive-950/75">
                        <div class="h-1 bg-gradient-to-r from-olive-600 via-gold-500 to-olive-600"></div>
                        @if ($sponsor->bannerUrl())
                            <img src="{{ $sponsor->bannerUrl() }}" alt="" class="aspect-[3/1] w-full object-cover" loading="lazy">
                        @endif
                        <div class="p-6">
                            <div class="flex items-center gap-4">
                                <div @class(['flex h-14 w-28 shrink-0 items-center justify-center rounded-sm p-0.5 ring-1', 'bg-olive-950 ring-olive-900' => $sponsor->logo_dark, 'bg-white ring-sand-200' => ! $sponsor->logo_dark])>
                                    <img src="{{ $sponsor->logoUrl() }}" alt="" class="max-h-full max-w-full object-contain" loading="lazy">
                                </div>
                                <div class="min-w-0">
                                    <p class="kicker">Patrocinador</p>
                                    <h3 id="patrocinador-{{ $sponsor->id }}-nome" class="mt-1 font-display text-xl font-semibold tracking-wide text-olive-900 uppercase">{{ $sponsor->name }}</h3>
                                </div>
                            </div>
                            @if (filled($sponsor->description))
                                <p class="mt-4 text-sm leading-relaxed text-stone-600">{{ $sponsor->description }}</p>
                            @endif
                            @if ($links)
                                <div class="mt-5 flex flex-wrap gap-2">
                                    @foreach ($links as $link)
                                        {{-- Telefone e e-mail: mostram o número/endereço e o copiam ao clicar (app.js, data-copy),
                                             além de tentar abrir o discador ou o programa de e-mail. --}}
                                        <a href="{{ $link['url'] }}" @if (str_starts_with($link['url'], 'http')) target="_blank" rel="noopener sponsored" @endif
                                            @isset($link['copy']) data-copy="{{ $link['copy'] }}" data-copied="{{ $link['copied'] }}" title="Clique para copiar" @endisset
                                            class="inline-flex max-w-full items-center gap-2 rounded-sm px-3 py-2 text-sm font-medium text-olive-800 ring-1 ring-sand-200 transition hover:bg-olive-700 hover:text-white hover:ring-olive-700">
                                            @svg($link['icon'], 'size-4 shrink-0') <span class="min-w-0 break-all" data-copy-label>{{ $link['label'] }}</span>
                                            @isset($link['copy'])@svg('heroicon-o-document-duplicate', 'size-4 shrink-0 opacity-60')@endisset
                                        </a>
                                    @endforeach
                                </div>
                            @endif
                            <form method="dialog" class="mt-6 flex justify-end">
                                <button class="btn-outline">Fechar</button>
                            </form>
                        </div>
                    </dialog>
                @endforeach
            </div>
        </section>
    @endif
</x-layouts.site>
