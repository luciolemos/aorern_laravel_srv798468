<x-layouts.site :title="collect([$album->name, $album->yearLabel(), 'Galeria'])->filter()->implode(' · ')" :description="$album->description">
    <x-page-header :title="$album->name" :kicker="collect(['Galeria', $album->yearLabel()])->filter()->implode(' · ')" :crumbs="['Galeria' => route('gallery.index'), $album->name => null]"
        :lead="collect([$album->event_date?->translatedFormat('d \d\e F \d\e Y'), $album->description])->filter()->implode(' · ')" />

    <section class="container-site mt-10">
        <div class="columns-2 gap-4 md:columns-3 lg:columns-4">
            @foreach ($photos as $photo)
                <a href="{{ $photo->url() }}" id="foto-{{ $loop->iteration }}" data-lightbox data-caption="{{ $photo->caption }}"
                    class="mb-4 block break-inside-avoid scroll-mt-24 overflow-hidden rounded-lg bg-olive-100">
                    <img src="{{ $photo->url() }}" alt="{{ $photo->caption ?: 'Foto do álbum '.$album->name }}" class="w-full transition hover:opacity-90" loading="lazy">
                </a>
            @endforeach
        </div>
    </section>

    {{-- Visualizador: foto, legenda e miniaturas; "Ampliar" mostra só a foto, com zoom. --}}
    <dialog id="lightbox" aria-label="Fotos do álbum {{ $album->name }}"
        class="group/lb m-0 h-dvh max-h-none w-screen max-w-none bg-olive-950 p-0 text-white backdrop:bg-black">
        <div class="flex h-full flex-col">
            <header class="flex items-center gap-3 border-b border-white/10 px-3 py-2 sm:px-5">
                <div class="min-w-0 flex-1">
                    <p class="truncate font-display text-sm font-semibold tracking-wide uppercase sm:text-base">{{ $album->name }}</p>
                </div>
                <div class="flex items-center gap-1">
                    <button type="button" data-prev class="rounded-full p-2 text-white/80 hover:bg-white/10 hover:text-white sm:hidden" aria-label="Foto anterior">@svg('heroicon-o-chevron-left', 'size-5')</button>
                    <p class="font-mono text-xs tracking-[0.2em] text-gold-300 tabular-nums" aria-live="polite"><span data-counter></span></p>
                    <button type="button" data-next class="rounded-full p-2 text-white/80 hover:bg-white/10 hover:text-white sm:hidden" aria-label="Próxima foto">@svg('heroicon-o-chevron-right', 'size-5')</button>
                </div>
                <div class="flex flex-1 items-center justify-end gap-1">
                    <button type="button" data-zoom-toggle aria-pressed="false" class="flex items-center gap-2 rounded-full px-3 py-2 text-sm text-white/80 hover:bg-white/10 hover:text-white" title="Ampliar (Z)">
                        <span class="group-data-[zoom]/lb:hidden">@svg('heroicon-o-arrows-pointing-out', 'size-5')</span>
                        <span class="hidden group-data-[zoom]/lb:inline">@svg('heroicon-o-arrows-pointing-in', 'size-5')</span>
                        <span class="hidden font-mono text-xs tracking-[0.15em] uppercase sm:inline"><span class="group-data-[zoom]/lb:hidden">Ampliar</span><span class="hidden group-data-[zoom]/lb:inline">Voltar</span></span>
                    </button>
                    <form method="dialog"><button class="rounded-full p-2 text-white/80 hover:bg-white/10 hover:text-white" aria-label="Fechar">@svg('heroicon-o-x-mark', 'size-6')</button></form>
                </div>
            </header>

            <div data-stage class="relative flex min-h-0 flex-1 touch-pan-y items-center justify-center overflow-hidden px-3 py-3 select-none sm:px-20 group-data-[zoom]/lb:touch-none group-data-[zoom]/lb:p-0">
                <img data-photo src="" alt="" draggable="false"
                    class="max-h-full max-w-full rounded object-contain lg:max-h-[min(100%,64vh)] group-data-[zoom]/lb:max-h-full! shadow-2xl shadow-black/50 transition-opacity duration-200 group-data-[zoom]/lb:cursor-zoom-in group-data-[zoom]/lb:rounded-none group-data-[zoom]/lb:shadow-none data-[zoomed]:cursor-grab data-[loading]:opacity-0">
                <button type="button" data-prev class="absolute top-1/2 left-4 hidden -translate-y-1/2 rounded-full bg-white/10 p-3 hover:bg-white/20 sm:block" aria-label="Foto anterior">@svg('heroicon-o-chevron-left', 'size-6')</button>
                <button type="button" data-next class="absolute top-1/2 right-4 hidden -translate-y-1/2 rounded-full bg-white/10 p-3 hover:bg-white/20 sm:block" aria-label="Próxima foto">@svg('heroicon-o-chevron-right', 'size-6')</button>
                <p class="pointer-events-none absolute bottom-3 left-1/2 hidden -translate-x-1/2 rounded-full bg-black/60 px-3 py-1 font-mono text-[0.65rem] tracking-[0.15em] whitespace-nowrap text-white/80 uppercase group-data-[zoom]/lb:block"><span class="pointer-coarse:hidden">Clique ou role para aproximar</span><span class="hidden pointer-coarse:inline">Toque ou use dois dedos</span> · arraste para mover</p>
            </div>

            <footer class="border-t border-white/10 bg-black/20 group-data-[zoom]/lb:hidden">
                <div class="mx-auto max-w-5xl px-4 pt-3 sm:px-6">
                    <div class="max-h-[22vh] overflow-y-auto pr-2">
                        <p data-caption class="max-w-prose text-sm leading-relaxed whitespace-pre-line text-sand-100 sm:text-[0.95rem]"></p>
                    </div>
                </div>
                <nav aria-label="Miniaturas" class="mx-auto max-w-5xl px-4 py-3 sm:px-6">
                    <ol class="flex gap-2 overflow-x-auto pb-1">
                        @foreach ($photos as $photo)
                            <li class="shrink-0">
                                <button type="button" data-goto="{{ $loop->index }}" aria-label="Foto {{ $loop->iteration }}"
                                    class="block size-14 overflow-hidden rounded border-2 border-transparent opacity-60 transition hover:opacity-100 aria-[current=true]:border-gold-400 aria-[current=true]:opacity-100 sm:size-16">
                                    <img src="{{ $photo->url() }}" alt="" loading="lazy" class="size-full object-cover">
                                </button>
                            </li>
                        @endforeach
                    </ol>
                </nav>
            </footer>
        </div>
    </dialog>
</x-layouts.site>
