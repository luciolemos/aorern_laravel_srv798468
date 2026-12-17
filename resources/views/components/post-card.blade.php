@props(['post'])
<article class="card group relative flex flex-col overflow-hidden transition hover:-translate-y-0.5 hover:shadow-md">
    <a href="{{ route('news.show', $post->slug) }}" class="block aspect-[16/9] overflow-hidden bg-olive-100">
        @if ($post->coverUrl())
            <img src="{{ $post->coverUrl() }}" alt="" class="size-full object-cover transition duration-500 group-hover:scale-105" loading="lazy">
        @else
            <div class="flex size-full items-center justify-center bg-gradient-to-br from-olive-700 to-olive-900">
                <img src="{{ asset('images/brand/medalhao-800.webp') }}" alt="" class="size-24 opacity-40 grayscale">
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
    </div>
</article>
