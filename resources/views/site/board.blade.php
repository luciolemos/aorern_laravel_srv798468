<x-layouts.site title="Diretoria">
    <x-page-header title="Diretoria" kicker="Governança" :crumbs="['Institucional' => route('institutional.index'), 'Diretoria' => null]"
        :lead="$term ? $term->fullTitle() : 'A composição da diretoria em exercício será publicada em breve.'" />

    @if ($term?->memberships->isEmpty())
        <section class="container-site mt-14">
            <div class="card p-8 text-center text-stone-600">A composição deste mandato será publicada em breve.</div>
        </section>
    @endif

    @if ($term)
        @foreach ($term->memberships->groupBy(fn ($m) => $m->position->group ?: 'Diretoria') as $group => $seats)
            <section class="container-site mt-14">
                <h2 class="section-title text-2xl sm:text-3xl">{{ $group }}</h2>
                <div class="gold-rule mt-3"></div>
                <div class="mt-8 grid grid-cols-2 gap-8 sm:grid-cols-3 lg:grid-cols-5">
                    @foreach ($seats as $seat)
                        <x-board-seat :seat="$seat" />
                    @endforeach
                </div>
            </section>
        @endforeach
    @endif

    @if ($past->isNotEmpty())
        <section class="container-site mt-16">
            <h2 class="section-title text-2xl">Mandatos anteriores</h2>
            <ul class="mt-6 divide-y divide-stone-200 rounded-xl border border-stone-200 bg-white">
                @foreach ($past as $old)
                    <li class="flex flex-wrap items-baseline justify-between gap-x-4 gap-y-1 px-5 py-3 text-sm"><span class="font-medium">{{ $old->title() }}</span>@if (filled($old->name))<span class="text-stone-500">Chapa “{{ $old->name }}”</span>@endif</li>
                @endforeach
            </ul>
        </section>
    @endif
</x-layouts.site>
