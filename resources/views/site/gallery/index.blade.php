<x-layouts.site title="Galeria">
    <x-page-header title="Galeria" kicker="Memória" :crumbs="['Galeria' => null]" lead="Registros das solenidades, encontros e atividades da AORE/RN." />

    <section class="container-site mt-10">
        @if ($albums->isEmpty())
            <p class="py-16 text-center text-stone-500">Os álbuns serão publicados em breve.</p>
        @else
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($albums as $album)
                    <a href="{{ route('gallery.show', $album) }}" class="card group overflow-hidden transition hover:shadow-md">
                        <div class="aspect-[4/3] overflow-hidden bg-olive-900">
                            @if ($album->cover)
                                <img src="{{ $album->cover->url() }}" alt="" class="size-full object-cover transition duration-500 group-hover:scale-105" loading="lazy">
                            @endif
                        </div>
                        <div class="p-5">
                            <h2 class="font-sans text-lg font-semibold tracking-normal text-olive-950">{{ $album->name }}</h2>
                            <p class="mt-1 text-sm text-stone-500">{{ $album->event_date?->translatedFormat('d \d\e F \d\e Y') }}@if ($album->event_date) · @endif{{ $album->photos_count }} {{ Str::plural('foto', $album->photos_count) }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </section>
</x-layouts.site>
