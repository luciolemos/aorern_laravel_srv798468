<x-layouts.site title="Fora da área de operações">
    {{-- 404 tática: carta topográfica, mira e "retornar à base". --}}
    <section class="relative -mb-20 overflow-hidden bg-olive-950 text-white">
        <div class="bg-topo pointer-events-none absolute inset-0"></div>
        <div class="bg-tactical-grid pointer-events-none absolute inset-0"></div>

        <div class="container-site relative flex flex-col items-center py-24 text-center sm:py-28">
            <div class="relative flex size-40 items-center justify-center text-gold-500/80" aria-hidden="true">
                <x-icon.mira class="size-40" stroke-width="0.9" :ponto="false" />
                <span class="absolute font-stencil text-2xl tracking-wider text-white">404</span>
            </div>

            <p class="mt-8 font-mono text-xs tracking-[0.25em] text-gold-300 uppercase">// Erro 404 · Sem contato</p>
            <h1 class="stencil mt-3 text-4xl leading-tight text-white sm:text-6xl">Fora da área<br class="sm:hidden"> de operações</h1>
            <div class="mx-auto mt-6 flex items-center justify-center gap-3" aria-hidden="true">
                <span class="h-px w-12 bg-gold-500"></span><span class="size-2 rotate-45 bg-gold-500"></span><span class="h-px w-12 bg-gold-500"></span>
            </div>
            <p class="mt-6 max-w-md text-sand-200">O ponto que você procurou não consta na carta. O endereço pode ter mudado de posição ou não existir mais.</p>

            <dl class="mt-8 grid w-full max-w-md grid-cols-[auto_1fr] gap-x-4 gap-y-1 border-y border-white/10 py-4 text-left font-mono text-xs tracking-[0.15em] uppercase">
                <dt class="text-sand-300">Destino</dt>
                <dd class="truncate text-gold-300">/{{ ltrim(request()->path(), '/') }}</dd>
                <dt class="text-sand-300">Situação</dt>
                <dd class="text-gold-300">Não localizado</dd>
                <dt class="text-sand-300">DTG</dt>
                <dd><x-dtg :at="now()" class="text-gold-300" /></dd>
            </dl>

            <div class="mt-10 flex w-full max-w-md flex-col gap-3 sm:w-auto sm:max-w-none sm:flex-row">
                <a href="{{ route('home') }}" class="btn-gold px-6 py-3 text-base"><x-icon.mira class="size-5" /> Retornar à base</a>
                <a href="{{ route('contact') }}" class="btn-ghost-light px-6 py-3 text-base">Comunicar à secretaria</a>
            </div>
        </div>
    </section>
</x-layouts.site>
