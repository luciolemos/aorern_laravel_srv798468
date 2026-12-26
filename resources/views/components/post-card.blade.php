@props(['post'])
<article class="card group relative flex flex-col overflow-hidden transition hover:-translate-y-0.5 hover:shadow-md">
    <a href="{{ route('news.show', $post->slug) }}" class="block aspect-[16/9] overflow-hidden bg-olive-100">
        @if ($post->coverUrl())
            <img src="{{ $post->coverUrl() }}" alt="" class="size-full object-cover transition duration-500 group-hover:scale-105" loading="lazy">
        @else
            {{-- Sem capa: AORE/RN em Stencil sobre a carta topográfica (sem medalhão, como na prévia de links). --}}
            <div class="relative flex size-full flex-col items-center justify-center bg-olive-950 transition duration-500 group-hover:scale-105">
                <div class="bg-topo absolute inset-0 opacity-70"></div>
                <div class="bg-tactical-grid absolute inset-0"></div>
                <div class="absolute inset-0 bg-[radial-gradient(70%_90%_at_50%_45%,rgb(201_162_39/0.16),transparent_70%)]"></div>
                <span class="stencil relative text-4xl text-white/90">AORE/RN</span>
                <span class="relative mt-3 flex items-center" aria-hidden="true">
                    <span class="h-px w-12 bg-gradient-to-r from-transparent to-gold-500"></span>
                    <span class="mx-2 size-1.5 rotate-45 bg-gold-500"></span>
                    <span class="h-px w-12 bg-gradient-to-r from-gold-500 to-transparent"></span>
                </span>
            </div>
        @endif
    </a>
    <div class="flex flex-1 flex-col p-5">
        <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-stone-500">
            @if ($post->category)
                <span class="rounded-full px-2 py-0.5 font-semibold text-white" style="background-color: {{ $post->category->color }}">{{ $post->category->name }}</span>
            @endif
            <time datetime="{{ $post->published_at?->toDateString() }}">{{ $post->published_at?->translatedFormat('d \d\e M \d\e Y') }}</time>
            <x-dtg :at="$post->published_at" class="text-[0.68rem] text-olive-600" />
        </div>
        <h3 class="mt-3 font-sans text-lg leading-snug font-semibold tracking-normal text-olive-950">
            <a href="{{ route('news.show', $post->slug) }}" class="after:absolute after:inset-0 hover:text-olive-700">{{ $post->title }}</a>
        </h3>
        <p class="mt-2 line-clamp-3 text-sm text-stone-600">{{ $post->summary() }}</p>
        {{-- Só sinal visual: o link é o cartão inteiro (título com after:inset-0), sem um link a mais por cartão. --}}
        <span class="mt-auto inline-flex items-center gap-1 pt-4 font-display text-sm font-semibold tracking-[0.14em] text-gold-700 uppercase transition group-hover:text-olive-800" aria-hidden="true">
            Ler notícia @svg('heroicon-m-arrow-right', 'size-4 transition group-hover:translate-x-1')
        </span>
    </div>
</article>
