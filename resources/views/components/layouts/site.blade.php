@props(['title' => null, 'description' => null, 'image' => null, 'type' => 'website'])
@php
    $siteName = config('site.short_name');
    $fullTitle = $title ? "{$title} · {$siteName}" : "{$siteName} · ".config('site.tagline');
    $description ??= config('site.description');
    $nav = [
        ['label' => 'Início', 'route' => 'home', 'active' => 'home'],
        ['label' => 'Sobre', 'route' => 'about', 'active' => 'about'],
        ['label' => 'Institucional', 'route' => 'institutional.index', 'active' => 'institutional.*', 'mega' => true],
        ['label' => 'Diretoria', 'route' => 'board', 'active' => 'board'],
        ['label' => 'Turmas', 'route' => 'npor-classes', 'active' => 'npor-classes'],
        ['label' => 'Notícias', 'route' => 'news.index', 'active' => 'news.*'],
        ['label' => 'Galeria', 'route' => 'gallery.index', 'active' => 'gallery.*'],
        ['label' => 'Contato', 'route' => 'contact', 'active' => 'contact'],
    ];
    $institutional = \App\Support\InstitutionalMenu::groups();
    // Fora da tela de entrada e da área do associado (carteirinha e carômetro incluídos): são telas de tarefa,
    // o Guardião só conhece o conteúdo público e, no celular, o botão flutuante cobria o conteúdo.
    $assistantOn = app(\App\Services\SiteAssistant::class)->isEnabled() && ! request()->routeIs('login', 'member.*');
    // Google Analytics: só com SITE_GA4_ID e só depois do "Aceitar" no banner. Fica fora da entrada, da área do
    // associado e da validação da carteirinha (o endereço dela leva o código da carteirinha).
    $ga4 = config('site.analytics.ga4');
    $analyticsOn = filled($ga4) && ! request()->routeIs('login', 'member.*', 'card.validate');
@endphp
<!DOCTYPE html>
<html lang="pt-BR" class="scroll-pt-24">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $fullTitle }}</title>
    <meta name="description" content="{{ $description }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:type" content="{{ $type }}">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:title" content="{{ $fullTitle }}">
    <meta property="og:description" content="{{ $description }}">
    {{-- Prévia de links: capa da notícia, se houver; senão a imagem com a identidade (AORE/RN, sem medalhão). --}}
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ $image ?? asset('images/brand/aorern-compartilhamento-1200x630.jpg') }}">
    @unless ($image)
        <meta property="og:image:type" content="image/jpeg">
        <meta property="og:image:width" content="1200">
        <meta property="og:image:height" content="630">
    @endunless
    <meta property="og:image:alt" content="{{ $image ? $fullTitle : 'AORE/RN · Associação dos Oficiais da Reserva do Exército · Natal, Rio Grande do Norte' }}">
    <meta property="og:locale" content="pt_BR">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="theme-color" content="#2c361b">
    @unless (app()->isProduction())
        <meta name="robots" content="noindex, nofollow">
    @endunless
    {{-- Ícone: monograma "A" com cantoneiras (provisório até a Diretoria aprovar uma marca gráfica). ?v força a troca no cache. --}}
    <link rel="icon" href="{{ asset('favicon.ico') }}?v=2" sizes="any">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=2">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}?v=2">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}?v=2">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="flex min-h-screen flex-col" @if ($analyticsOn) data-ga4-id="{{ $ga4 }}" @endif>
    <a href="#conteudo" class="sr-only focus:not-sr-only focus:absolute focus:top-2 focus:left-2 focus:z-50 focus:rounded focus:bg-white focus:px-4 focus:py-2">Pular para o conteúdo</a>

    <header class="sticky top-0 z-40 border-b border-black/30 bg-olive-950 text-white">
        <div class="h-1 bg-gradient-to-r from-olive-600 via-gold-500 to-olive-600"></div>
        <div class="container-site flex h-[4.5rem] items-center justify-between gap-4 lg:h-20">
            {{-- Marca: completa no celular, tablet e telas largas; só "AORE/RN" em 1024 px, onde o menu ocupa a largura toda. --}}
            <a href="{{ route('home') }}" class="flex shrink-0 items-center" aria-label="AORE/RN · Associação dos Oficiais da Reserva do Exército · Rio Grande do Norte · Início">
                <x-brand-lockup class="lg:hidden xl:inline-flex" />
                <span class="hidden font-stencil text-[1.45rem] leading-none tracking-wider text-white lg:block xl:hidden" aria-hidden="true">AORE/RN</span>
            </a>

            <nav class="hidden items-center gap-1 lg:flex" aria-label="Principal">
                @foreach ($nav as $item)
                    @php
                        $current = request()->routeIs($item['active']);
                        $linkClass = ['relative px-2 py-2 font-display whitespace-nowrap text-[0.95rem] font-semibold tracking-[0.1em] uppercase xl:px-3 xl:tracking-[0.14em] transition after:absolute after:inset-x-2 xl:after:inset-x-3 after:-bottom-0.5 after:h-0.5 after:bg-gold-500 after:transition', 'text-gold-300 after:scale-x-100' => $current, 'text-sand-100 after:scale-x-0 hover:text-white hover:after:scale-x-100 aria-expanded:text-white aria-expanded:after:scale-x-100' => ! $current];
                    @endphp
                    @if ($item['mega'] ?? false)
                        {{-- Abre o megamenu (clique, teclado ou mouse por cima); a página-índice fica no rodapé do painel. --}}
                        <button type="button" @class(array_merge($linkClass, ['inline-flex items-center gap-1 cursor-pointer'])) data-toggle="menu-institucional" data-hover-menu aria-expanded="false" aria-controls="menu-institucional">
                            {{ $item['label'] }}
                            @svg('heroicon-m-chevron-down', 'size-4 transition [[aria-expanded=true]>&]:rotate-180')
                        </button>
                    @else
                        <a href="{{ route($item['route']) }}" @class($linkClass) @if ($current) aria-current="page" @endif>{{ $item['label'] }}</a>
                    @endif
                @endforeach
            </nav>

            <div class="flex shrink-0 items-center gap-2">
                {{-- Logado: um só botão para a área (associado) ou o painel (equipe); "Filie-se" não faz sentido. --}}
                @auth
                    <x-account-button class="hidden whitespace-nowrap sm:inline-flex" />
                @else
                    <a href="{{ route('login') }}" class="hidden font-display text-sm font-semibold tracking-[0.14em] whitespace-nowrap text-sand-200 uppercase hover:text-white sm:inline">Entrar</a>
                    <a href="{{ route('membership.create') }}" class="btn-gold hidden whitespace-nowrap sm:inline-flex">Filie-se</a>
                @endauth
                <button type="button" class="rounded p-2 text-white hover:bg-white/10 lg:hidden" data-toggle="menu-mobile" aria-expanded="false" aria-controls="menu-mobile">
                    <span class="sr-only">Abrir menu</span>
                    @svg('heroicon-o-bars-3', 'size-6', ['data-icon-open' => true])
                    @svg('heroicon-o-x-mark', 'size-6 hidden', ['data-icon-close' => true])
                </button>
            </div>
        </div>

        {{-- Megamenu "Institucional" (desktop): grupos de config/institutional.php + Documentos oficiais. --}}
        <div id="menu-institucional" class="absolute inset-x-0 top-full hidden border-t border-white/10 bg-olive-950 shadow-2xl shadow-black/40 max-lg:!hidden" data-hover-menu-panel>
            <div class="bg-topo">
                <div class="container-site grid grid-cols-[repeat(3,minmax(0,1fr))_15rem] gap-10 py-8">
                    @foreach ($institutional as $group => $items)
                        <div>
                            <p class="font-display text-lg font-semibold tracking-wide text-white uppercase">{{ $group }}</p>
                            <div class="mt-1.5 h-0.5 w-8 bg-gold-500"></div>
                            <ul class="mt-3 grid gap-0.5">
                                @foreach ($items as $link)
                                    <li>
                                        <a href="{{ $link['url'] }}" @class(['-mx-2 block rounded-sm border-l-2 px-2 py-1.5 transition', 'border-gold-500 bg-white/5 text-gold-300' => $link['active'], 'border-transparent text-sand-100 hover:border-gold-500/60 hover:bg-white/5 hover:text-white' => ! $link['active']]) @if ($link['active']) aria-current="page" @endif>{{ $link['label'] }}</a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endforeach
                    <div class="border-l border-white/10 pl-8">
                        <p class="font-display text-lg font-semibold tracking-wide text-white uppercase">Institucional</p>
                        <p class="mt-2 text-sm text-sand-200/80">Missão, valores, símbolos e a memória do NPOR.</p>
                        <a href="{{ route('institutional.index') }}" class="mt-4 inline-flex items-center gap-1 font-display text-sm font-semibold tracking-[0.14em] text-gold-300 uppercase hover:text-gold-200">Ver tudo @svg('heroicon-m-arrow-right', 'size-4')</a>
                    </div>
                </div>
            </div>
        </div>

        <nav id="menu-mobile" class="hidden max-h-[calc(100dvh-4.75rem)] overflow-y-auto overscroll-contain border-t border-white/10 lg:hidden" aria-label="Principal (celular)">
            <div class="container-site grid gap-1 pt-3 pb-24">
                @foreach ($nav as $item)
                    @php $current = request()->routeIs($item['active']); @endphp
                    @if ($item['mega'] ?? false)
                        {{-- Celular: acordeão, já aberto quando se está numa página institucional. --}}
                        <details class="group/acc" @if ($current) open @endif>
                            <summary @class(['flex cursor-pointer list-none items-center justify-between border-l-2 px-3 py-2 font-display font-semibold tracking-[0.14em] uppercase [&::-webkit-details-marker]:hidden', 'border-gold-500 bg-white/5 text-gold-300' => $current, 'border-transparent text-sand-100' => ! $current])>
                                {{ $item['label'] }}
                                @svg('heroicon-m-chevron-down', 'size-5 transition group-open/acc:rotate-180')
                            </summary>
                            <div class="mt-1 mb-2 ml-3 grid gap-3 border-l border-white/10 py-1 pl-4">
                                @foreach ($institutional as $group => $items)
                                    <div>
                                        <p class="font-display text-sm font-semibold tracking-[0.12em] text-gold-300 uppercase">{{ $group }}</p>
                                        <ul class="mt-1 grid grid-cols-2 gap-x-4">
                                            @foreach ($items as $link)
                                                <li><a href="{{ $link['url'] }}" @class(['block py-1.5 leading-snug', 'text-gold-300' => $link['active'], 'text-sand-100' => ! $link['active']]) @if ($link['active']) aria-current="page" @endif>{{ $link['label'] }}</a></li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endforeach
                                <a href="{{ route('institutional.index') }}" class="inline-flex items-center gap-1 font-display text-sm font-semibold tracking-[0.14em] text-gold-300 uppercase">Ver tudo @svg('heroicon-m-arrow-right', 'size-4')</a>
                            </div>
                        </details>
                    @else
                        <a href="{{ route($item['route']) }}" @class(['border-l-2 px-3 py-2 font-display font-semibold tracking-[0.14em] uppercase', 'border-gold-500 bg-white/5 text-gold-300' => $current, 'border-transparent text-sand-100' => ! $current])>{{ $item['label'] }}</a>
                    @endif
                @endforeach
                <div class="mt-2 flex gap-2 border-t border-white/10 pt-3">
                    @auth
                        <x-account-button class="flex-1" />
                    @else
                        <a href="{{ route('membership.create') }}" class="btn-gold flex-1">Filie-se</a>
                        <a href="{{ route('login') }}" class="btn-ghost-light flex-1">Entrar</a>
                    @endauth
                </div>
            </div>
        </nav>
    </header>

    <main id="conteudo" class="flex-1">
        {{-- Aviso depois de enviar um formulário: flutua abaixo do menu, sem empurrar a página,
             e some sozinho (resources/js/app.js, data-toast). --}}
        @if (session('status'))
            <div data-toast role="status" aria-live="polite"
                class="toast fixed inset-x-4 top-24 z-50 mx-auto flex max-w-md items-start gap-3 border-l-4 border-gold-500 bg-olive-950 px-4 py-3.5 text-sand-100 shadow-2xl shadow-black/40 ring-1 ring-white/10 sm:left-auto sm:right-6 sm:mx-0">
                @svg('heroicon-o-check-circle', 'mt-0.5 size-5 shrink-0 text-gold-400')
                <p class="flex-1 text-sm leading-relaxed">{{ session('status') }}</p>
                <button type="button" data-toast-close class="-m-1 shrink-0 cursor-pointer rounded-sm p-1 text-sand-400 transition hover:text-white" aria-label="Fechar aviso">
                    @svg('heroicon-m-x-mark', 'size-4')
                </button>
            </div>
        @endif

        {{ $slot }}
    </main>

    <footer class="relative mt-20 overflow-hidden bg-olive-950 text-sand-200">
        <div class="bg-topo pointer-events-none absolute inset-0 opacity-60"></div>
        <div class="h-1 bg-gradient-to-r from-olive-700 via-gold-500 to-olive-700"></div>
        <div class="container-site relative grid gap-10 py-14 md:grid-cols-2 lg:grid-cols-4">
            <div class="lg:col-span-2">
                <x-brand-lockup size="lg" class="max-w-full" />
                <p class="mt-5 max-w-md text-sm leading-relaxed text-sand-300/80">{{ config('site.description') }}</p>
            </div>

            <div>
                <h2 class="font-mono text-xs tracking-[0.25em] text-gold-400 uppercase">// Navegação</h2>
                <ul class="mt-4 grid gap-2 text-sm">
                    <li><a class="hover:text-white" href="{{ route('institutional.index') }}">Institucional</a></li>
                    <li><a class="hover:text-white" href="{{ route('institutional.documents') }}">Documentos oficiais</a></li>
                    <li><a class="hover:text-white" href="{{ route('board') }}">Diretoria</a></li>
                    <li><a class="hover:text-white" href="{{ route('npor-classes') }}">Turmas do NPOR</a></li>
                    <li><a class="hover:text-white" href="{{ route('membership.create') }}">Filie-se</a></li>
                    <li><a class="hover:text-white" href="{{ route('membership.status') }}">Acompanhar filiação</a></li>
                    <li><a class="hover:text-white" href="{{ route('login') }}">Área do associado</a></li>
                </ul>
            </div>

            <div>
                <h2 class="font-mono text-xs tracking-[0.25em] text-gold-400 uppercase">// Contato</h2>
                <ul class="mt-4 grid gap-3 text-sm">
                    <li class="flex gap-2">@svg('heroicon-o-map-pin', 'mt-0.5 size-4 shrink-0 text-gold-400')<span>{{ config('site.contact.address.0') }}<br>{{ config('site.contact.address.1') }}</span></li>
                    <li class="flex gap-2">@svg('heroicon-o-chat-bubble-left-right', 'mt-0.5 size-4 shrink-0 text-gold-400')<a class="hover:text-white" href="https://wa.me/{{ config('site.contact.whatsapp') }}?text={{ rawurlencode(config('site.contact.whatsapp_message')) }}" target="_blank" rel="noopener">{{ config('site.contact.phone_display') }}</a></li>
                    <li class="flex gap-2">@svg('heroicon-o-envelope', 'mt-0.5 size-4 shrink-0 text-gold-400')<a class="break-all hover:text-white" href="mailto:{{ config('site.contact.email') }}">{{ config('site.contact.email') }}</a></li>
                    <li class="flex gap-2">@svg('heroicon-o-camera', 'mt-0.5 size-4 shrink-0 text-gold-400')<a class="hover:text-white" href="{{ config('site.contact.instagram') }}" target="_blank" rel="noopener">{{ config('site.contact.instagram_handle') }}</a></li>
                </ul>
            </div>
        </div>
        <div class="relative border-t border-white/10">
            {{-- Com o Guardião no ar, o ícone flutuante não pode cobrir os links: no celular, espaço embaixo
                 (o ícone fica abaixo do último link); a partir do tablet, margem à direita. --}}
            <div @class(['container-site flex flex-col gap-2 py-5 font-mono text-xs tracking-wider text-sand-400 sm:flex-row sm:items-center sm:justify-between', 'pb-24 sm:py-8 sm:pr-24 2xl:pr-8' => $assistantOn])>
                <div class="grid gap-1">
                    <p>© {{ date('Y') }} {{ config('site.short_name') }}. Entidade civil sem fins lucrativos, fundada em 1993 e filiada ao <a href="{{ \App\Support\InstitutionalMenu::url('cnor') }}" class="underline-offset-2 hover:text-gold-300 hover:underline" title="{{ config('site.affiliation.name') }}">{{ config('site.affiliation.short') }}</a>.</p>
                    <p class="text-sand-400/80">Desenvolvido por <a class="text-sand-300 hover:text-white" href="https://natalcode.com.br" target="_blank" rel="noopener">NatalCode - Soluções Digitais</a></p>
                </div>
                <p class="flex flex-wrap gap-x-4 gap-y-2 whitespace-nowrap">
                    <a class="hover:text-white" href="{{ route('privacy') }}">Privacidade</a>
                    <a class="hover:text-white" href="{{ route('terms') }}">Termos de uso</a>
                    <a class="hover:text-white" href="{{ route('brand') }}">Identidade visual</a>
                    <a class="hover:text-white" href="{{ url('/painel') }}">Painel</a>
                    @if ($analyticsOn)
                        <button type="button" class="cursor-pointer tracking-wider hover:text-white" data-consent-open>Cookies</button>
                    @endif
                </p>
            </div>
        </div>
    </footer>
    @if ($assistantOn)
        <x-assistant />
    @endif
    @if ($analyticsOn)
        <x-consent-banner />
        @if (session('analytics_lead'))
            {{-- Envio aceito pelo servidor: o analytics.js manda o generate_lead (só com consentimento). --}}
            <span hidden data-analytics-lead="{{ session('analytics_lead') }}"></span>
        @endif
    @endif
    @stack('scripts')
</body>
</html>
