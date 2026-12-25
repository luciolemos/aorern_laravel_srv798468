@php($report = $this->report())
@php($days = $report->decisionDays())
@php($open = $this->open())
@php($fmt = fn ($n) => $n === null ? '—' : str_replace('.', ',', (string) $n))
<x-filament-panels::page>
    <x-filament::section>
        <div class="flex flex-wrap items-end gap-6">
            <label class="block">
                <span class="text-sm font-medium text-gray-950 dark:text-white">De</span>
                <x-filament::input.wrapper class="mt-1"><x-filament::input type="date" wire:model.live="from" /></x-filament::input.wrapper>
            </label>
            <label class="block">
                <span class="text-sm font-medium text-gray-950 dark:text-white">Até</span>
                <x-filament::input.wrapper class="mt-1"><x-filament::input type="date" wire:model.live="to" /></x-filament::input.wrapper>
            </label>
            <p class="pb-2 text-sm text-gray-500">Período: {{ $report->from->format('d/m/Y') }} a {{ $report->to->format('d/m/Y') }}.</p>
        </div>
    </x-filament::section>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
        @foreach ([
            ['Pedidos recebidos', $report->received->count(), null],
            ['Aprovados', $report->approved(), null],
            ['Rejeitados', $report->rejected(), null],
            ['Dias até a decisão (média)', $fmt($days['average']), $days['max'] !== null ? 'Mediana '.$fmt($days['median']).' · máximo '.$days['max'] : null],
            ['Em aberto agora', $open->count(), $open->where('late', true)->count() ? $open->where('late', true)->count().' há '.\App\Support\ApplicationsReport::LATE_DAYS.' dias ou mais' : null],
        ] as [$label, $value, $hint])
            <x-filament::section>
                <p class="text-sm text-gray-500">{{ $label }}</p>
                <p class="mt-1 text-2xl font-semibold text-gray-950 dark:text-white">{{ $value }}</p>
                @if ($hint)<p class="mt-1 text-xs text-gray-500">{{ $hint }}</p>@endif
            </x-filament::section>
        @endforeach
    </div>

    <x-filament::section :heading="'Em aberto agora ('.$open->count().')'" description="Independe do período. Pendente: a vez é da secretaria. Aguardando complementação: a vez é do solicitante.">
        @forelse ($open as $row)
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-gray-100 py-2.5 text-sm last:border-0 dark:border-white/10">
                <span>
                    <a href="{{ $this->applicationUrl($row['application']->id) }}" class="font-medium text-primary-600 hover:underline">{{ $row['application']->name }}</a>
                    <span class="ml-2 text-gray-500">Turma {{ $row['application']->npor_year }} · pedido de {{ $row['application']->created_at->format('d/m/Y') }}</span>
                </span>
                <span class="flex items-center gap-2">
                    <x-filament::badge :color="$row['application']->status->getColor()">{{ $row['application']->status->getLabel() }}</x-filament::badge>
                    <span class="w-40 text-right tabular-nums {{ $row['late'] ? 'font-semibold text-danger-600' : 'text-gray-500' }}">
                        {{ $row['days'] === 0 ? 'desde hoje' : 'há '.$row['days'].' '.($row['days'] === 1 ? 'dia' : 'dias') }}
                    </span>
                </span>
            </div>
        @empty
            <p class="text-sm text-gray-500">Nenhum pedido esperando.</p>
        @endforelse
    </x-filament::section>

    <x-filament::section heading="Mês a mês" description="Recebidos pela data do pedido; aprovados e rejeitados pela data da decisão.">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-gray-200 text-left text-gray-500 dark:border-white/10">
                    <th class="py-2 font-medium">Mês</th><th class="py-2 text-right font-medium">Recebidos</th><th class="py-2 text-right font-medium">Aprovados</th><th class="py-2 text-right font-medium">Rejeitados</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($report->byMonth() as $row)
                    <tr class="border-b border-gray-100 last:border-0 dark:border-white/5">
                        <td class="py-2">{{ ucfirst($row['month']->translatedFormat('F \d\e Y')) }}</td>
                        @foreach (['received', 'approved', 'rejected'] as $key)
                            <td class="py-2 text-right tabular-nums {{ $row[$key] ? '' : 'text-gray-400' }}">{{ $row[$key] }}</td>
                        @endforeach
                    </tr>
                @endforeach
            </tbody>
        </table>
        <p class="mt-3 text-xs text-gray-500">O tempo até a decisão vai do pedido à aprovação ou rejeição e inclui os dias em que o pedido esperou a complementação do solicitante.</p>
    </x-filament::section>
</x-filament-panels::page>
