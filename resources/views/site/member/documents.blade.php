{{-- Documentos "Só associados" (atas, relatórios internos), com busca e filtros. --}}
<x-layouts.member title="Documentos" current="documents" lead="Atas, relatórios e outros arquivos de uso interno, só para associados ativos. Os links só abrem para quem entrou com a senha.">
    @include('site.institutional._documents', ['folders' => $documents, 'empty' => 'Nenhum documento só para associados publicado no momento.'])
    <p class="text-sm text-stone-600">Estatuto e documentos públicos ficam em <a href="{{ route('institutional.documents') }}" class="font-semibold text-olive-700 underline">Institucional → Documentos</a>.</p>
</x-layouts.member>
