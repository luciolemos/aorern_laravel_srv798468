<x-layouts.site title="Sobre a AORE/RN">
    <x-page-header title="Quem somos" kicker="Sobre a AORE/RN" :crumbs="['Sobre' => null]"
        :lead="'Entidade civil de natureza privada, sem fins lucrativos, fundada em '.config('site.founded_on').', com sede em Natal/RN, nas dependências do 16º Batalhão de Infantaria Motorizado, no bairro Tirol.'" />

    <section class="container-site mt-16 grid gap-12 lg:grid-cols-[1.5fr_1fr]">
        <div class="prose prose-stone prose-lg max-w-none prose-headings:font-display prose-headings:uppercase prose-headings:text-olive-900">
            <p>A <strong>Associação dos Oficiais da Reserva do Exército do Rio Grande do Norte (AORE/RN)</strong> tem como finalidade congregar os Oficiais da Reserva (R/2), preservando valores, tradições e a cultura militar do Exército Brasileiro no âmbito estadual, além de fortalecer a camaradagem, o espírito de corpo e a identidade institucional dos oficiais formados pelo NPOR do 16º Batalhão de Infantaria Motorizado (16º BI Mtz), em Natal.</p>
            <p>No campo institucional, a associação promove ações de valorização dos oficiais da reserva, defesa de direitos, participação cívica e social, integração com organizações militares e reconhecimento de trajetórias marcadas pelo compromisso com a Pátria.</p>
            <h2>Natureza, finalidade e compromisso</h2>
            <p>A AORE/RN organiza a vida associativa dos oficiais da reserva no estado, preserva a memória militar, fortalece a identidade institucional e mantém vivo o vínculo permanente entre a ativa e a reserva.</p>
            <h2>Fundação e filiação nacional</h2>
            <p>A AORE/RN foi fundada em <strong>{{ config('site.founded_on') }}</strong>. É filiada ao <a href="{{ \App\Support\InstitutionalMenu::url('cnor') }}"><strong>{{ config('site.affiliation.name') }} ({{ config('site.affiliation.short') }})</strong></a>, entidade que congrega as Associações de Oficiais da Reserva do Exército de todo o país. Conheça outras associações na página <a href="{{ \App\Support\InstitutionalMenu::url('links') }}">Links úteis</a>.</p>
        </div>
        <aside class="card h-fit p-6">
            <h2 class="font-display text-lg font-semibold tracking-wider text-olive-900 uppercase">Referência institucional</h2>
            <dl class="mt-4 grid gap-4 text-sm">
                <div><dt class="font-semibold text-stone-800">Sede</dt><dd class="text-stone-600">Natal/RN · 16º BI Mtz (Tirol)</dd></div>
                <div><dt class="font-semibold text-stone-800">Fundação</dt><dd class="text-stone-600">{{ config('site.founded_on') }}</dd></div>
                <div><dt class="font-semibold text-stone-800">Filiação</dt><dd><a href="{{ \App\Support\InstitutionalMenu::url('cnor') }}" class="text-olive-700 underline-offset-2 hover:underline">{{ config('site.affiliation.name') }} ({{ config('site.affiliation.short') }})</a></dd></div>
                <div><dt class="font-semibold text-stone-800">Natureza jurídica</dt><dd class="text-stone-600">Entidade civil privada, sem fins lucrativos</dd></div>
                <div><dt class="font-semibold text-stone-800">Propósito</dt><dd class="text-stone-600">Congregar oficiais R/2 e preservar os valores do Exército Brasileiro</dd></div>
            </dl>
            <div class="mt-6 grid gap-2">
                <a href="{{ route('membership.create') }}" class="btn-primary">Solicitar filiação</a>
                <a href="{{ route('contact') }}" class="btn-outline">Fale conosco</a>
            </div>
        </aside>
    </section>

    {{-- Faixa da sede: vista aérea do 16º BI Mtz, de ponta a ponta, com o título sobre a foto. --}}
    <figure class="relative mt-16 overflow-hidden bg-olive-950">
        <div class="h-1 bg-gradient-to-r from-olive-600 via-gold-500 to-olive-600"></div>
        <div class="relative h-64 sm:h-80 lg:h-96">
            <img src="{{ asset('images/om-1600.webp') }}" alt="Vista aérea do 16º Batalhão de Infantaria Motorizado, no bairro Tirol, em Natal/RN"
                width="1600" height="318" loading="lazy" class="absolute inset-0 size-full object-cover">
            {{-- Escurece a esquerda e a base para o título ficar legível sobre a foto. --}}
            <div class="absolute inset-0 bg-gradient-to-r from-olive-950/90 via-olive-950/45 to-transparent"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-olive-950/70 via-transparent to-transparent"></div>
            <figcaption class="container-site relative flex h-full flex-col justify-end pb-8 text-white sm:pb-10">
                <p class="font-mono text-xs tracking-[0.25em] text-gold-300 uppercase">// Nossa sede · Tirol, Natal/RN</p>
                <p class="stencil mt-3 text-4xl leading-none sm:text-6xl">16º BI Mtz</p>
                <p class="mt-2 font-display text-xl font-semibold tracking-[0.12em] text-sand-100 uppercase sm:text-2xl">Casa do Oficial R/2 Potiguar</p>
                <div class="gold-rule mt-5"></div>
            </figcaption>
        </div>
        <div class="h-1 bg-gradient-to-r from-olive-600 via-gold-500 to-olive-600"></div>
    </figure>

    <section class="container-site mt-16">
        <p class="kicker">Nossa essência</p>
        <h2 class="section-title mt-2">Frentes de atuação</h2>
        <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ([
                ['heroicon-o-building-office-2', 'Entidade sem fins lucrativos', 'Natureza privada e estrutura associativa voltada ao fortalecimento institucional dos oficiais da reserva no RN.'],
                ['heroicon-o-identification', 'Congregação dos oficiais R/2', 'Reúne oficiais formados pelos Núcleos e Centros de Preparação de Oficiais da Reserva, integrando gerações.'],
                ['heroicon-o-building-library', 'Cultura militar', 'Preservação dos valores, tradições e referências históricas do Exército Brasileiro no plano estadual.'],
                ['heroicon-o-hand-raised', 'Participação cívica', 'Presença em atos cívicos, solenidades e agendas de representação junto à sociedade potiguar.'],
            ] as [$icon, $title, $text])
                <div class="card p-6">
                    <span class="flex size-11 items-center justify-center rounded-lg bg-olive-100 text-olive-700">@svg($icon, 'size-6')</span>
                    <h3 class="mt-4 font-sans text-base font-semibold tracking-normal text-olive-950">{{ $title }}</h3>
                    <p class="mt-2 text-sm text-stone-600">{{ $text }}</p>
                </div>
            @endforeach
        </div>
    </section>

    <section class="container-site mt-16 grid gap-6 md:grid-cols-3">
        @foreach (['missao', 'valores', 'visao'] as $slug)
            @php($page = config("institutional.$slug"))
            <a href="{{ \App\Support\InstitutionalMenu::url($slug) }}" class="card group p-6 transition hover:border-olive-300 hover:shadow-md">
                <p class="kicker">{{ $page['badge'] }}</p>
                <p class="mt-2 font-display text-xl font-semibold tracking-wide text-olive-900 uppercase">{{ $page['title'] }}</p>
                <p class="mt-2 text-sm text-stone-600">{{ $page['tagline'] }}</p>
                <span class="mt-4 inline-flex items-center gap-1 text-sm font-semibold text-olive-700 group-hover:underline">Ler mais @svg('heroicon-m-arrow-right', 'size-4')</span>
            </a>
        @endforeach
    </section>
</x-layouts.site>
