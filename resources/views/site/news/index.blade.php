<x-layouts.site :title="$category ? $category->name.' · Notícias' : 'Notícias'">
    <x-page-header title="Notícias" kicker="Comunicação" :crumbs="$category ? ['Notícias' => route('news.index'), $category->name => null] : ['Notícias' => null]"
        lead="Atividades, solenidades e comunicados da AORE/RN." />

    <section class="container-site mt-10">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('news.index') }}" @class(['rounded-full px-3 py-1 text-sm font-medium ring-1', 'bg-olive-600 text-white ring-olive-600' => ! $category, 'bg-white text-stone-700 ring-stone-300 hover:ring-olive-400' => $category])>Todas</a>
                @foreach ($categories as $cat)
                    <a href="{{ route('news.index', ['categoria' => $cat->slug]) }}" @class(['rounded-full px-3 py-1 text-sm font-medium ring-1', 'bg-olive-600 text-white ring-olive-600' => $category?->is($cat), 'bg-white text-stone-700 ring-stone-300 hover:ring-olive-400' => ! $category?->is($cat)])>{{ $cat->name }}</a>
                @endforeach
            </div>
            <form method="get" class="flex gap-2" role="search">
                @if ($category)<input type="hidden" name="categoria" value="{{ $category->slug }}">@endif
                <label class="sr-only" for="q">Buscar notícias</label>
                <input id="q" name="q" value="{{ request('q') }}" type="search" placeholder="Buscar notícias" class="form-input w-64">
                <button class="btn-primary">@svg('heroicon-m-magnifying-glass', 'size-4')<span class="sr-only">Buscar</span></button>
            </form>
        </div>

        @if ($posts->isEmpty())
            <p class="mt-16 text-center text-stone-500">Nenhuma notícia encontrada.</p>
        @else
            <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($posts as $post)
                    <x-post-card :post="$post" />
                @endforeach
            </div>
            <div class="mt-10">{{ $posts->links() }}</div>
        @endif
    </section>
</x-layouts.site>
