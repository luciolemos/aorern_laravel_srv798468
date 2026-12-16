<x-layouts.site>
    {{-- Topo --}}
    <section class="relative overflow-hidden bg-olive-950 text-white">
        <img src="{{ asset('images/om-1600.webp') }}" alt="" class="absolute inset-0 size-full object-cover opacity-30 grayscale-[60%] sepia-[25%]" fetchpriority="high">
        <div class="absolute inset-0 bg-gradient-to-r from-olive-950 via-olive-950/90 to-olive-900/40"></div>
        <div class="bg-topo pointer-events-none absolute inset-0"></div>
        <div class="bg-tactical-grid pointer-events-none absolute inset-0"></div>
        <div class="container-site relative grid items-center gap-12 py-20 lg:grid-cols-[1.3fr_1fr] lg:py-28">
            <div>
                <p class="font-mono text-xs tracking-[0.3em] text-gold-400 uppercase">// Natal · Rio Grande do Norte · Desde o NPOR/16º BI Mtz</p>
                <h1 class="stencil mt-5 text-5xl leading-[1.02] sm:text-7xl">
                    Oficiais<br>da Reserva<br><span class="text-gold-400">do Exército</span>
                </h1>
                <div class="gold-rule mt-6"></div>
                <p class="mt-7 max-w-xl text-lg leading-relaxed text-sand-100/90">
                    A AORE/RN congrega os oficiais R/2 formados pelo NPOR, preserva as tradições militares e mantém vivo o vínculo entre a reserva, a ativa e a sociedade potiguar.
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('membership.create') }}" class="btn-gold px-6 py-3 text-base">Quero me filiar</a>
                    <a href="{{ route('about') }}" class="btn-ghost-light px-6 py-3 text-base">Conheça a associação</a>
                </div>
            </div>
            <div class="hidden justify-center lg:flex">
                <img src="{{ asset('images/brand/medalhao-800.webp') }}" alt="Selo da AORE/RN" class="w-full max-w-sm drop-shadow-2xl" width="384" height="384">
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
            <div class="pointer-events-none absolute -right-16 -bottom-16 size-80 opacity-10" style="background: url('{{ asset('images/distintivo_npor1-820.webp') }}') center/contain no-repeat;"></div>
            <div class="relative grid gap-8 p-8 sm:p-12 lg:grid-cols-[1.4fr_1fr] lg:items-center">
                <div>
                    <p class="font-mono text-xs tracking-[0.3em] text-gold-400 uppercase">// 02 · Filiação</p>
                    <h2 class="stencil mt-3 text-3xl sm:text-5xl">Formado pelo NPOR?<br><span class="text-gold-400">Apresente-se.</span></h2>
                    <p class="mt-4 max-w-xl text-sand-100/90">O pedido é feito aqui pelo site, com seus dados militares e os documentos de comprovação. A secretaria analisa e responde por e-mail; aprovado, você recebe acesso à área do associado e à carteirinha digital.</p>
                </div>
                <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-1">
                    <a href="{{ route('membership.create') }}" class="btn-gold py-3 text-base">Solicitar filiação</a>
                    <a href="{{ route('membership.status') }}" class="btn-ghost-light py-3 text-base">Acompanhar meu pedido</a>
                </div>
            </div>
        </div>
    </section>

    {{-- Diretoria --}}
    @if ($term && $term->memberships->isNotEmpty())
        <section class="container-site mt-20">
            <div class="text-center">
                <p class="kicker">// 03 · Governança</p>
                <h2 class="section-title mt-2">{{ $term->name }}</h2>
                <p class="mt-2 font-mono text-sm tracking-wider text-stone-500">MANDATO {{ $term->period() }}</p>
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
                    <p class="kicker">// 04 · Memória</p>
                    <h2 class="section-title mt-2">Galeria</h2>
                </div>
                <a href="{{ route('gallery.index') }}" class="btn-outline">Ver todos os álbuns @svg('heroicon-m-arrow-right', 'size-4')</a>
            </div>
            <div class="mt-8 grid grid-cols-2 gap-4 lg:grid-cols-4">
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
                ['slug' => 'selo', 'img' => 'images/brand/aore1.webp', 'label' => 'Selo institucional'],
                ['slug' => 'cancao-aorern', 'img' => 'images/brand/medalhao-800.webp', 'label' => 'Canção da AORE/RN'],
                ['slug' => 'npor-historico', 'img' => 'images/distintivo_npor1-820.webp', 'label' => 'História do NPOR'],
            ] as $item)
                <a href="{{ route('institutional.show', $item['slug']) }}" class="card group flex items-center gap-5 p-5 transition hover:border-olive-300 hover:shadow-md">
                    <img src="{{ asset($item['img']) }}" alt="" class="size-16 object-contain" loading="lazy">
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
            <p class="kicker text-center">// 05 · Apoio</p>
            <h2 class="section-title mt-2 text-center">Patrocinadores e parceiros</h2>
            <div class="mt-8 flex flex-wrap items-center justify-center gap-8">
                @foreach ($sponsors as $sponsor)
                    <a href="{{ $sponsor->website ?: $sponsor->instagramUrl() ?: '#' }}" target="_blank" rel="noopener sponsored" title="{{ $sponsor->name }}"
                       class="flex h-20 w-40 items-center justify-center rounded-lg bg-white p-3 shadow-sm ring-1 ring-stone-200 transition hover:shadow-md">
                        <img src="{{ $sponsor->logoUrl() }}" alt="{{ $sponsor->name }}" class="max-h-full max-w-full object-contain" loading="lazy">
                    </a>
                @endforeach
            </div>
        </section>
    @endif
</x-layouts.site>
