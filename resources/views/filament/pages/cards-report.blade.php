@php($report = $this->report())
@php($counts = $report->counts())
@php($rows = $report->only($check))
<x-filament-panels::page>
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ([
            ['Carteirinhas válidas', \App\Support\CardsReport::validCount(), 'Dentro da validade, de qualquer associado.'],
            ['Ativos em ordem', $report->ok, 'Carteirinha válida e com os dados atuais.'],
            ['Falta emitir', $counts['none'], 'Ativos sem carteirinha válida.'],
            ['Precisam de nova', $report->rows->filter(fn ($r) => array_intersect(['expired', 'expiring', 'outdated'], $r['issues']))->count(), 'Vencida, vencendo ou desatualizada.'],
        ] as [$label, $value, $hint])
            <x-filament::section>
                <p class="text-sm text-gray-500">{{ $label }}</p>
                <p class="mt-1 text-2xl font-semibold text-gray-950 dark:text-white">{{ $value }}</p>
                <p class="mt-1 text-xs text-gray-500">{{ $hint }}</p>
            </x-filament::section>
        @endforeach
    </div>

    <x-filament::tabs>
        <x-filament::tabs.item :active="$check === null" wire:click="$set('check', null)" :badge="$report->rows->count()">Todas as pendências</x-filament::tabs.item>
        @foreach (\App\Support\CardsReport::CHECKS as $key => $label)
            @if ($counts[$key] > 0)
                <x-filament::tabs.item :active="$check === $key" wire:click="$set('check', '{{ $key }}')" :badge="$counts[$key]">{{ $label }}</x-filament::tabs.item>
            @endif
        @endforeach
    </x-filament::tabs>

    @if ($check)
        <p class="text-sm text-gray-600 dark:text-gray-400">{{ \App\Support\CardsReport::WHY[$check] }}</p>
    @endif

    <x-filament::section :heading="($check ? \App\Support\CardsReport::CHECKS[$check] : 'Pendências').' ('.$rows->count().')'">
        @forelse ($rows as $row)
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-gray-100 py-2.5 text-sm last:border-0 dark:border-white/10">
                <span>
                    <a href="{{ $this->memberUrl($row['member']->id) }}" class="font-medium text-primary-600 hover:underline">{{ $row['member']->name }}</a>
                    <span class="ml-2 text-gray-500">
                        {{ $row['member']->registration }}
                        @if ($row['card']) · nº {{ $row['card']->code }} · válida até {{ $row['card']->valid_until?->format('d/m/Y') ?? 'sem data' }}@endif
                        @foreach ($row['details'] as $detail) · {{ $detail }}@endforeach
                    </span>
                </span>
                <span class="flex flex-wrap justify-end gap-1.5">
                    @foreach ($row['issues'] as $issue)
                        <x-filament::badge :color="match ($issue) { 'expired', 'revoke' => 'danger', 'suspended' => 'gray', default => 'warning' }">{{ \App\Support\CardsReport::CHECKS[$issue] }}</x-filament::badge>
                    @endforeach
                </span>
            </div>
        @empty
            <p class="text-sm text-gray-500">{{ $report->rows->isEmpty() ? 'Nenhuma pendência: todas as carteirinhas estão em ordem.' : 'Ninguém nesta situação.' }}</p>
        @endforelse
    </x-filament::section>

    @if (! $check)
        <x-filament::section heading="O que fazer em cada caso" collapsible collapsed>
            @foreach (\App\Support\CardsReport::CHECKS as $key => $label)
                <p class="py-1 text-sm"><strong>{{ $label }}:</strong> <span class="text-gray-600 dark:text-gray-400">{{ \App\Support\CardsReport::WHY[$key] }}</span></p>
            @endforeach
        </x-filament::section>
    @endif
</x-filament-panels::page>
