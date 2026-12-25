@php($report = $this->report())
@php($counts = $report->counts())
@php($rows = $report->only($check))
<x-filament-panels::page>
    <x-filament::tabs>
        <x-filament::tabs.item :active="$check === null" wire:click="$set('check', null)" :badge="$report->rows->count()">Todas as pendências</x-filament::tabs.item>
        @foreach (\App\Support\IncompleteRecords::CHECKS as $key => $label)
            @if ($counts[$key] > 0)
                <x-filament::tabs.item :active="$check === $key" wire:click="$set('check', '{{ $key }}')" :badge="$counts[$key]">{{ $label }}</x-filament::tabs.item>
            @endif
        @endforeach
    </x-filament::tabs>

    @if ($check)
        <p class="text-sm text-gray-600 dark:text-gray-400">{{ \App\Support\IncompleteRecords::WHY[$check] }}</p>
    @endif

    <x-filament::section :heading="($check ? \App\Support\IncompleteRecords::CHECKS[$check] : 'Associados com pendência').' ('.$rows->count().')'">
        @forelse ($rows as $row)
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-gray-100 py-2.5 text-sm last:border-0 dark:border-white/10">
                <span>
                    <a href="{{ $this->memberUrl($row['member']->id) }}" class="font-medium text-primary-600 hover:underline">{{ $row['member']->name }}</a>
                    <span class="ml-2 text-gray-500">{{ $row['member']->registration }} · {{ $row['member']->category?->getLabel() ?? 'Sem categoria' }}</span>
                </span>
                <span class="flex flex-wrap justify-end gap-1.5">
                    @foreach ($row['issues'] as $issue)
                        <x-filament::badge :color="$issue === $check ? 'warning' : 'gray'">{{ \App\Support\IncompleteRecords::CHECKS[$issue] }}</x-filament::badge>
                    @endforeach
                </span>
            </div>
        @empty
            <p class="text-sm text-gray-500">{{ $report->rows->isEmpty() ? 'Nenhuma pendência: todos os cadastros ativos estão completos.' : 'Ninguém com esta pendência.' }}</p>
        @endforelse
    </x-filament::section>

    @if (! $check)
        <x-filament::section heading="Para que serve cada dado" collapsible collapsed>
            @foreach (\App\Support\IncompleteRecords::CHECKS as $key => $label)
                <p class="py-1 text-sm"><strong>{{ $label }}:</strong> <span class="text-gray-600 dark:text-gray-400">{{ \App\Support\IncompleteRecords::WHY[$key] }}</span></p>
            @endforeach
        </x-filament::section>
    @endif
</x-filament-panels::page>
