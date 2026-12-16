@props(['title', 'kicker', 'updated'])
<x-layouts.site :title="$title">
    <x-page-header :title="$title" :kicker="$kicker" :crumbs="[$title => null]" />
    <section class="container-site mt-12 max-w-3xl">
        <p class="text-sm text-stone-500">Última atualização: {{ $updated }} · Controlador: {{ config('site.name') }} ({{ config('site.short_name') }})</p>
        <div class="prose prose-stone mt-8 max-w-none prose-headings:font-display prose-headings:tracking-wide prose-headings:text-olive-900 prose-a:text-olive-700">
            {{ $slot }}
        </div>
    </section>
</x-layouts.site>
