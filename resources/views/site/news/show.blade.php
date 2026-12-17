<x-layouts.site :title="$post->title" :description="$post->summary(160)" :image="$post->coverUrl()">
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
                    <time datetime="{{ $post->published_at?->toIso8601String() }}">{{ $post->published_at?->translatedFormat('d \d\e F \d\e Y') ?? 'Não publicada' }}</time>
                    <x-dtg :at="$post->published_at" class="text-gold-300" />
                    <span>{{ $post->readingMinutes() }} min de leitura</span>
                </p>
            </div>
        </header>

        <div class="container-site max-w-4xl">
            @if ($post->coverUrl())
                <img src="{{ $post->coverUrl() }}" alt="" class="-mt-px w-full rounded-b-xl object-cover shadow-lg">
            @endif
            <div class="prose prose-lg prose-stone mt-10 max-w-none prose-headings:font-display prose-headings:text-olive-900 prose-a:text-olive-700 prose-img:rounded-lg">
                {!! str($post->body)->sanitizeHtml() !!}
            </div>

            <div class="mt-12 flex flex-wrap items-center gap-3 border-t border-stone-200 pt-6 text-sm">
                <span class="font-semibold text-stone-700">Compartilhar:</span>
                <a class="btn-outline py-1.5" href="https://wa.me/?text={{ rawurlencode($post->title.' '.route('news.show', $post->slug)) }}" target="_blank" rel="noopener">WhatsApp</a>
                <a class="btn-outline py-1.5" href="https://www.facebook.com/sharer/sharer.php?u={{ rawurlencode(route('news.show', $post->slug)) }}" target="_blank" rel="noopener">Facebook</a>
            </div>
        </div>
    </article>

    @if ($related->isNotEmpty())
        <section class="container-site mt-16">
            <h2 class="section-title text-2xl">Leia também</h2>
            <div class="mt-6 grid gap-6 md:grid-cols-3">
                @foreach ($related as $item)
                    <x-post-card :post="$item" />
                @endforeach
            </div>
        </section>
    @endif
</x-layouts.site>
