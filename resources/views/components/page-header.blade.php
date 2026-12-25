@props(['title', 'kicker' => null, 'lead' => null, 'crumbs' => []])
<section class="relative overflow-hidden bg-olive-900 text-white">
    {{-- Degradê por baixo da carta, como no início: a carta fica com o mesmo brilho em todas as páginas. --}}
    <div class="pointer-events-none absolute inset-0 bg-gradient-to-r from-olive-950/80 via-olive-900/40 to-transparent"></div>
    <div class="bg-topo pointer-events-none absolute inset-0"></div>
    <div class="bg-tactical-grid pointer-events-none absolute inset-0"></div>
    <div class="container-site relative py-14 sm:py-16">
        @if ($crumbs)
            <nav aria-label="Você está em" class="mb-4 font-mono text-xs tracking-wider text-sand-300 uppercase">
                <ol class="flex flex-wrap items-center gap-1.5">
                    <li><a href="{{ route('home') }}" class="hover:text-white">Início</a></li>
                    @foreach ($crumbs as $label => $url)
                        <li aria-hidden="true">/</li>
                        <li>@if ($url)<a href="{{ $url }}" class="hover:text-white">{{ $label }}</a>@else<span class="text-gold-300">{{ $label }}</span>@endif</li>
                    @endforeach
                </ol>
            </nav>
        @endif
        @if ($kicker)
            <p class="font-mono text-xs tracking-[0.3em] text-gold-400 uppercase">// {{ $kicker }}</p>
        @endif
        <h1 class="stencil mt-3 max-w-4xl text-4xl leading-tight sm:text-6xl">{{ $title }}</h1>
        <div class="gold-rule mt-5"></div>
        @if ($lead)
            <p class="mt-6 max-w-3xl text-lg leading-relaxed text-sand-100/90">{{ $lead }}</p>
        @endif
        {{ $slot }}
    </div>
</section>
