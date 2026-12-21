<x-layouts.site title="Documentos oficiais">
    <x-page-header title="Documentos oficiais" kicker="Institucional" :crumbs="['Institucional' => route('institutional.index'), 'Documentos' => null]"
        lead="Estatuto, atas, ofícios, formulários e arquivos oficiais da marca da AORE/RN." />

    <section class="container-site mt-10 max-w-4xl">
        @include('site.institutional._documents', ['folders' => $folders, 'empty' => 'Nenhum documento publicado ainda.'])

        <p class="mt-10 flex items-start gap-2 text-sm text-stone-500">
            @svg('heroicon-o-lock-closed', 'mt-0.5 size-4 shrink-0')
            <span>Documentos de uso interno ficam na <a href="{{ route('member.area') }}" class="font-semibold text-olive-700 hover:underline">área do associado</a>.</span>
        </p>
    </section>
</x-layouts.site>
