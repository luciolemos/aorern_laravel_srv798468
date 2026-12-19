<x-layouts.site :title="$post->title" :description="$post->summary(160)" :image="$post->coverUrl()" type="article">
    @push('head')
        @if ($post->published_at)
            <meta property="article:published_time" content="{{ $post->published_at->toIso8601String() }}">
        @endif
        <meta property="article:modified_time" content="{{ $post->updated_at->toIso8601String() }}">
        @if ($post->category)
            <meta property="article:section" content="{{ $post->category->name }}">
        @endif
    @endpush
    <article>
        <header class="bg-olive-900 text-white">
            <div class="container-site max-w-4xl py-14">
                <nav aria-label="Você está em" class="mb-4 text-xs text-olive-300">
                    <a href="{{ route('home') }}" class="hover:text-white">Início</a> / <a href="{{ route('news.index') }}" class="hover:text-white">Notícias</a>
                    @if ($post->category) / <a href="{{ route('news.index', ['categoria' => $post->category->slug]) }}" class="hover:text-white">{{ $post->category->name }}</a>@endif
                </nav>
                @if ($post->status !== \App\Enums\PostStatus::Published)
                    <p class="mb-4 inline-block rounded bg-gold-500 px-2 py-1 text-xs font-bold text-olive-950 uppercase">Prévia · {{ $post->status->getLabel() }}</p>
                @endif
                <h1 class="text-3xl leading-tight font-semibold sm:text-5xl">{{ $post->title }}</h1>
                <div class="gold-rule mt-5"></div>
                <p class="mt-5 flex flex-wrap gap-x-4 gap-y-1 text-sm text-olive-200">
                    @if ($post->published_at)
                        <span>Publicada em <time datetime="{{ $post->published_at->toIso8601String() }}">{{ $post->published_at->translatedFormat('d \d\e F \d\e Y, \à\s H\hi') }}</time></span>
                    @else
                        <span>Não publicada</span>
                    @endif
                    <span>{{ $post->readingMinutes() }} min de leitura</span>
                </p>
            </div>
        </header>

        <div class="container-site max-w-4xl">
            @if ($post->coverUrl())
                <img src="{{ $post->coverUrl() }}" alt="{{ $post->title }}" class="-mt-px w-full rounded-b-xl object-cover shadow-lg">
            @endif
            <div class="prose prose-lg prose-stone mt-10 max-w-none prose-headings:font-display prose-headings:text-olive-900 prose-a:text-olive-700 prose-img:rounded-lg">
                {!! str($post->body)->sanitizeHtml() !!}
            </div>

            <div class="mt-12 flex flex-wrap items-center gap-3 border-t border-stone-200 pt-6 text-sm">
                <span class="font-semibold text-stone-700">Compartilhar:</span>
                <a class="btn-outline py-1.5" href="https://wa.me/?text={{ rawurlencode($post->title.' '.route('news.show', $post->slug)) }}" target="_blank" rel="noopener">WhatsApp</a>
                <a class="btn-outline py-1.5" href="https://www.facebook.com/sharer/sharer.php?u={{ rawurlencode(route('news.show', $post->slug)) }}" target="_blank" rel="noopener">Facebook</a>
            </div>

            {{-- Anterior / próxima, em ordem de publicação. --}}
            @if ($previous || $next)
                <nav aria-label="Outras notícias" class="mt-8 grid gap-4 sm:grid-cols-2">
                    @if ($previous)
                        <a href="{{ route('news.show', $previous->slug) }}" class="card group flex items-center gap-3 p-4 transition hover:border-olive-300">
                            @svg('heroicon-m-arrow-left', 'size-5 shrink-0 text-gold-600 transition group-hover:-translate-x-0.5')
                            <span class="min-w-0">
                                <span class="block font-mono text-[0.7rem] tracking-[0.2em] text-stone-500 uppercase">Anterior</span>
                                <span class="mt-0.5 block font-semibold leading-snug text-olive-900 group-hover:text-olive-700">{{ $previous->title }}</span>
                            </span>
                        </a>
                    @endif
                    @if ($next)
                        <a href="{{ route('news.show', $next->slug) }}" class="card group flex items-center justify-end gap-3 p-4 text-right transition hover:border-olive-300 sm:col-start-2">
                            <span class="min-w-0">
                                <span class="block font-mono text-[0.7rem] tracking-[0.2em] text-stone-500 uppercase">Próxima</span>
                                <span class="mt-0.5 block font-semibold leading-snug text-olive-900 group-hover:text-olive-700">{{ $next->title }}</span>
                            </span>
                            @svg('heroicon-m-arrow-right', 'size-5 shrink-0 text-gold-600 transition group-hover:translate-x-0.5')
                        </a>
                    @endif
                </nav>
            @endif
        </div>
    </article>

    @if ($related->isNotEmpty())
        <section class="container-site mt-16">
            <div class="flex flex-wrap items-end justify-between gap-3">
                <h2 class="section-title text-2xl">Leia também</h2>
                <a href="{{ route('news.index') }}" class="inline-flex items-center gap-1 font-display text-sm font-semibold tracking-[0.14em] text-olive-700 uppercase hover:text-olive-900">Todas as notícias @svg('heroicon-m-arrow-right', 'size-4')</a>
            </div>
            <div class="gold-rule mt-3"></div>
            <div class="mt-6 grid gap-6 md:grid-cols-3">
                @foreach ($related as $item)
                    <x-post-card :post="$item" />
                @endforeach
            </div>
        </section>
    @endif
</x-layouts.site>
