@props(['title' => null, 'description' => null, 'image' => null])
@php
    $siteName = config('site.short_name');
    $fullTitle = $title ? "{$title} · {$siteName}" : "{$siteName} · ".config('site.tagline');
    $description ??= config('site.description');
    $nav = [
        ['label' => 'Início', 'route' => 'home', 'active' => 'home'],
        ['label' => 'Sobre', 'route' => 'about', 'active' => 'about'],
        ['label' => 'Institucional', 'route' => 'institutional.index', 'active' => 'institutional.*'],
        ['label' => 'Diretoria', 'route' => 'board', 'active' => 'board'],
        ['label' => 'Turmas', 'route' => 'npor-classes', 'active' => 'npor-classes'],
        ['label' => 'Notícias', 'route' => 'news.index', 'active' => 'news.*'],
        ['label' => 'Galeria', 'route' => 'gallery.index', 'active' => 'gallery.*'],
        ['label' => 'Contato', 'route' => 'contact', 'active' => 'contact'],
    ];
@endphp
<!DOCTYPE html>
<html lang="pt-BR" class="scroll-pt-20">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $fullTitle }}</title>
    <meta name="description" content="{{ $description }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:type" content="website">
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
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="flex min-h-screen flex-col">
    <a href="#conteudo" class="sr-only focus:not-sr-only focus:absolute focus:top-2 focus:left-2 focus:z-50 focus:rounded focus:bg-white focus:px-4 focus:py-2">Pular para o conteúdo</a>

    <header class="sticky top-0 z-40 border-b border-black/30 bg-olive-950/95 text-white backdrop-blur">
        <div class="h-1 bg-gradient-to-r from-olive-600 via-gold-500 to-olive-600"></div>
        <div class="container-site flex h-16 items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-3">
                <span class="font-stencil text-2xl tracking-wider">AORE/RN</span>
            </a>

            <nav class="hidden items-center gap-1 lg:flex" aria-label="Principal">
                @foreach ($nav as $item)
                    <a href="{{ route($item['route']) }}"
                       @class(['relative px-2 py-2 font-display whitespace-nowrap text-[0.95rem] font-semibold tracking-[0.1em] uppercase xl:px-3 xl:tracking-[0.14em] transition after:absolute after:inset-x-2 xl:after:inset-x-3 after:-bottom-0.5 after:h-0.5 after:bg-gold-500 after:transition', 'text-gold-300 after:scale-x-100' => request()->routeIs($item['active']), 'text-sand-100 after:scale-x-0 hover:text-white hover:after:scale-x-100' => ! request()->routeIs($item['active'])])
                       @if (request()->routeIs($item['active'])) aria-current="page" @endif>{{ $item['label'] }}</a>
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

        <nav id="menu-mobile" class="hidden border-t border-white/10 lg:hidden" aria-label="Principal (celular)">
            <div class="container-site grid gap-1 py-3">
                @foreach ($nav as $item)
                    <a href="{{ route($item['route']) }}" @class(['border-l-2 px-3 py-2 font-display font-semibold tracking-[0.14em] uppercase', 'border-gold-500 bg-white/5 text-gold-300' => request()->routeIs($item['active']), 'border-transparent text-sand-100' => ! request()->routeIs($item['active'])])>{{ $item['label'] }}</a>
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
        @if (session('status'))
            <div class="container-site pt-6">
                <div class="flex items-start gap-3 rounded-lg border border-olive-200 bg-olive-50 px-4 py-3 text-olive-900" role="status">
                    @svg('heroicon-o-check-circle', 'mt-0.5 size-5 shrink-0 text-olive-600')
                    <p>{{ session('status') }}</p>
                </div>
            </div>
        @endif

        {{ $slot }}
    </main>

    <footer class="relative mt-20 overflow-hidden bg-olive-950 text-sand-200">
        <div class="bg-topo pointer-events-none absolute inset-0 opacity-60"></div>
        <div class="h-1 bg-gradient-to-r from-olive-700 via-gold-500 to-olive-700"></div>
        <div class="container-site relative grid gap-10 py-14 md:grid-cols-2 lg:grid-cols-4">
            <div class="lg:col-span-2">
                <div class="flex items-center gap-4">
                    <div>
                        <p class="font-stencil text-3xl tracking-wider text-white">AORE/RN</p>
                        <p class="max-w-sm text-sm text-sand-300">{{ config('site.name') }}</p>
                    </div>
                </div>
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
                    <li class="flex gap-2">@svg('heroicon-o-envelope', 'mt-0.5 size-4 shrink-0 text-gold-400')<a class="break-all hover:text-white" href="mailto:{{ config('site.contact.email') }}">{{ config('site.contact.email') }}</a></li>
                    <li class="flex gap-2">@svg('heroicon-o-chat-bubble-left-right', 'mt-0.5 size-4 shrink-0 text-gold-400')<a class="hover:text-white" href="https://wa.me/{{ config('site.contact.whatsapp') }}?text={{ rawurlencode(config('site.contact.whatsapp_message')) }}" target="_blank" rel="noopener">{{ config('site.contact.phone_display') }}</a></li>
                    <li class="flex gap-2">@svg('heroicon-o-camera', 'mt-0.5 size-4 shrink-0 text-gold-400')<a class="hover:text-white" href="{{ config('site.contact.instagram') }}" target="_blank" rel="noopener">@aore.rn</a></li>
                </ul>
            </div>
        </div>
        <div class="relative border-t border-white/10">
            <div class="container-site flex flex-col gap-2 py-5 font-mono text-xs tracking-wider text-sand-400 sm:flex-row sm:items-center sm:justify-between">
                <p>© {{ date('Y') }} {{ config('site.short_name') }}. Entidade civil sem fins lucrativos.</p>
                <p class="flex gap-4">
                    <a class="hover:text-white" href="{{ route('privacy') }}">Privacidade</a>
                    <a class="hover:text-white" href="{{ route('terms') }}">Termos de uso</a>
                    <a class="hover:text-white" href="{{ route('brand') }}">Identidade visual</a>
                    <a class="hover:text-white" href="{{ url('/painel') }}">Painel</a>
                </p>
            </div>
        </div>
    </footer>
    @stack('scripts')
</body>
</html>
