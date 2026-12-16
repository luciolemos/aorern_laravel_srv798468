<x-layouts.site title="Documentos oficiais">
    <x-page-header title="Documentos oficiais" kicker="Institucional" :crumbs="['Institucional' => route('institutional.index'), 'Documentos' => null]"
        lead="Estatuto, atas, ofícios, formulários e arquivos oficiais da marca da AORE/RN." />

    <section class="container-site mt-10">
        @if ($types->count() > 1)
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('institutional.documents') }}" @class(['rounded-full px-3 py-1 text-sm font-medium ring-1', 'bg-olive-600 text-white ring-olive-600' => ! $type, 'bg-white ring-stone-300' => $type])>Todos</a>
                @foreach ($types as $t)
                    <a href="{{ route('institutional.documents', ['tipo' => $t->value]) }}" @class(['rounded-full px-3 py-1 text-sm font-medium ring-1', 'bg-olive-600 text-white ring-olive-600' => $type === $t, 'bg-white ring-stone-300' => $type !== $t])>{{ $t->getLabel() }}</a>
                @endforeach
            </div>
        @endif

        @if ($documents->isEmpty())
            <p class="py-16 text-center text-stone-500">Nenhum documento publicado ainda.</p>
        @else
            <ul class="mt-8 grid gap-4 md:grid-cols-2">
                @foreach ($documents as $doc)
                    <li class="card flex gap-4 p-5">
                        <span class="flex size-12 shrink-0 items-center justify-center rounded-lg bg-olive-100 text-olive-700">@svg('heroicon-o-document-text', 'size-6')</span>
                        <div class="min-w-0 flex-1">
                            <p class="text-xs font-semibold tracking-wider text-olive-600 uppercase">{{ $doc->type->getLabel() }}@if ($doc->published_on) · {{ $doc->published_on->format('d/m/Y') }}@endif</p>
                            <h2 class="mt-1 font-sans text-base font-semibold tracking-normal text-olive-950">{{ $doc->title }}</h2>
                            @if ($doc->summary)<p class="mt-1 text-sm text-stone-600">{{ $doc->summary }}</p>@endif
                            @if ($doc->url())
                                <a href="{{ $doc->url() }}" target="_blank" rel="noopener" class="mt-3 inline-flex items-center gap-1 text-sm font-semibold text-olive-700 hover:underline">
                                    {{ $doc->file ? 'Abrir '.$doc->extension() : 'Abrir link' }} @svg('heroicon-m-arrow-top-right-on-square', 'size-4')
                                </a>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>
</x-layouts.site>
