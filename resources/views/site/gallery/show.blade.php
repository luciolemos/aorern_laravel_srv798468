<x-layouts.site :title="$album->name.' · Galeria'" :description="$album->description">
    <x-page-header :title="$album->name" kicker="Galeria" :crumbs="['Galeria' => route('gallery.index'), $album->name => null]"
        :lead="collect([$album->event_date?->translatedFormat('d \d\e F \d\e Y'), $album->description])->filter()->implode(' · ')" />

    <section class="container-site mt-10">
        <div class="columns-2 gap-4 md:columns-3 lg:columns-4">
            @foreach ($photos as $photo)
                <a href="{{ $photo->url() }}" data-lightbox data-caption="{{ $photo->caption }}" class="mb-4 block break-inside-avoid overflow-hidden rounded-lg bg-olive-100">
                    <img src="{{ $photo->url() }}" alt="{{ $photo->caption ?: 'Foto do álbum '.$album->name }}" class="w-full transition hover:opacity-90" loading="lazy">
                </a>
            @endforeach
        </div>
    </section>

    <dialog id="lightbox" class="m-auto max-h-none max-w-none bg-transparent p-0 backdrop:bg-black/90">
        <figure class="relative flex max-h-[92vh] max-w-[94vw] flex-col items-center">
            <img src="" alt="" class="max-h-[85vh] max-w-full rounded object-contain">
            <figcaption class="mt-3 text-center text-sm text-white"></figcaption>
        </figure>
        <button data-prev class="fixed top-1/2 left-3 -translate-y-1/2 rounded-full bg-white/10 p-3 text-white hover:bg-white/20" aria-label="Foto anterior">@svg('heroicon-o-chevron-left', 'size-6')</button>
        <button data-next class="fixed top-1/2 right-3 -translate-y-1/2 rounded-full bg-white/10 p-3 text-white hover:bg-white/20" aria-label="Próxima foto">@svg('heroicon-o-chevron-right', 'size-6')</button>
        <form method="dialog"><button class="fixed top-3 right-3 rounded-full bg-white/10 p-3 text-white hover:bg-white/20" aria-label="Fechar">@svg('heroicon-o-x-mark', 'size-6')</button></form>
    </dialog>
</x-layouts.site>
