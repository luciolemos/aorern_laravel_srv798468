{{--
    Painel do associado: faixa com o nome e o menu lateral agrupado (App\Support\MemberNav), uma página por
    assunto. No celular o menu vira "Menu da área", que abre a lista (details, sem JavaScript).
    Uso: <x-layouts.member title="Anuidade" current="fee"> ... </x-layouts.member>
--}}
@props(['title', 'current' => 'home', 'lead' => null])
@php($user = auth()->user())
@php($member = $user?->member)
@php($groups = \App\Support\MemberNav::groups($user))
@php($currentLabel = collect($groups)->flatMap(fn ($g) => $g['items'])->firstWhere('key', $current)['label'] ?? $title)
<x-layouts.site :title="$title">
    <section class="relative overflow-hidden bg-olive-900 text-white print:hidden">
        <div class="bg-topo pointer-events-none absolute inset-0"></div>
        <div class="bg-tactical-grid pointer-events-none absolute inset-0"></div>
        <div class="container-site relative flex flex-wrap items-center justify-between gap-4 py-6">
            <div class="flex min-w-0 items-center gap-4">
                <div class="size-14 shrink-0 overflow-hidden rounded-lg bg-olive-700 ring-1 ring-gold-500/40">
                    @if ($member?->photoUrl())<img src="{{ $member->photoUrl() }}" alt="" class="size-full object-cover">@else<span class="flex size-full items-center justify-center text-sand-300">@svg('heroicon-o-user', 'size-7')</span>@endif
                </div>
                <div class="min-w-0">
                    <p class="font-mono text-xs tracking-[0.3em] text-gold-400 uppercase">// Área do associado</p>
                    <p class="stencil truncate text-2xl leading-tight sm:text-3xl">{{ $member?->displayName() ?? $user?->name }}</p>
                    @if ($member)
                        <p class="font-mono text-xs tracking-wider text-sand-300">{{ $member->registration }} · {{ $member->category->getLabel() }} · {{ $member->status->getLabel() }}</p>
                    @endif
                </div>
            </div>
            <form method="post" action="{{ route('logout') }}">@csrf<button class="btn-ghost-light">@svg('heroicon-o-arrow-right-start-on-rectangle', 'size-4') Sair</button></form>
        </div>
    </section>

    <div class="container-site mt-6 grid gap-8 lg:mt-10 lg:grid-cols-[15rem_minmax(0,1fr)]">
        {{-- Celular: menu recolhido --}}
        <details class="card group lg:hidden print:hidden" data-member-menu>
            <summary class="flex cursor-pointer list-none items-center justify-between gap-3 p-4 font-display text-sm font-semibold tracking-[0.12em] text-olive-900 uppercase [&::-webkit-details-marker]:hidden">
                <span class="flex items-center gap-2">@svg('heroicon-o-bars-3', 'size-5') Menu da área <span class="font-sans font-normal tracking-normal text-stone-500 normal-case">· {{ $currentLabel }}</span></span>
                @svg('heroicon-m-chevron-down', 'size-5 transition-transform group-open:rotate-180')
            </summary>
            <div class="border-t border-stone-200 p-3">
                @include('site.member._nav', ['groups' => $groups, 'current' => $current])
            </div>
        </details>

        {{-- Computador: menu lateral fixo --}}
        <aside class="hidden lg:block print:hidden">
            <nav class="card sticky top-28 p-3" aria-label="Área do associado">
                @include('site.member._nav', ['groups' => $groups, 'current' => $current])
            </nav>
        </aside>

        <div class="min-w-0 space-y-8">
            <header class="print:hidden">
                <h1 class="font-display text-2xl font-semibold tracking-wide text-olive-900 uppercase sm:text-3xl">{{ $title }}</h1>
                @if ($lead)<p class="mt-1 max-w-3xl text-stone-600">{{ $lead }}</p>@endif
            </header>

            {{ $slot }}
        </div>
    </div>
</x-layouts.site>
