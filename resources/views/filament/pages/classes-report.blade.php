@php($report = $this->report())
@php($statuses = \App\Support\ClassesReport::statuses())
@php($totals = $report->totals())
@php($missing = $report->missing())
@php($withoutYear = \App\Support\ClassesReport::activeWithoutYear())
<x-filament-panels::page>
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ([
            ['Turmas cadastradas', $report->registered(), 'Em Memória → Turmas.'],
            ['Associados ativos em turmas', $totals['counts']['ativo'], 'Contam na página Turmas do site.'],
            ['Anos sem turma cadastrada', $missing->count(), 'Têm associados, mas não aparecem no site.'],
            ['Ativos sem Ano do NPOR', $withoutYear, 'Fora de qualquer turma.'],
        ] as [$label, $value, $hint])
            <x-filament::section>
                <p class="text-sm text-gray-500">{{ $label }}</p>
                <p class="mt-1 text-2xl font-semibold text-gray-950 dark:text-white">{{ $value }}</p>
                <p class="mt-1 text-xs text-gray-500">{{ $hint }}</p>
            </x-filament::section>
        @endforeach
    </div>

    <x-filament::section :heading="'Turmas ('.$report->rows->count().')'">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-200 text-left text-gray-500 dark:border-white/10">
                        <th class="py-2 pr-3 font-medium">Ano</th>
                        <th class="py-2 pr-3 font-medium">Turma</th>
                        @foreach ($statuses as $label)
                            <th class="px-3 py-2 text-right font-medium">{{ $label === 'Ativo' ? 'Ativos' : $label.'s' }}</th>
                        @endforeach
                        <th class="py-2 pl-3 text-right font-medium">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($report->rows as $row)
                        <tr class="border-b border-gray-100 last:border-0 dark:border-white/5">
                            <td class="py-2 pr-3 font-semibold tabular-nums">{{ $row['year'] }}</td>
                            <td class="py-2 pr-3">
                                @if ($row['class'])
                                    <a href="{{ $this->classUrl($row['class']->id) }}" class="text-primary-600 hover:underline">{{ $row['class']->name ?: $row['class']->title() }}</a>
                                    @unless ($row['class']->is_published)<span class="ml-1 text-xs text-gray-500">(não publicada)</span>@endunless
                                @else
                                    <span class="text-warning-600">Sem turma cadastrada</span>
                                @endif
                            </td>
                            @foreach ($row['counts'] as $status => $count)
                                <td class="px-3 py-2 text-right tabular-nums {{ $count ? ($status === 'ativo' ? 'font-semibold' : '') : 'text-gray-400' }}">{{ $count }}</td>
                            @endforeach
                            <td class="py-2 pl-3 text-right tabular-nums">{{ $row['total'] }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="py-2 text-gray-500">Nenhuma turma cadastrada e nenhum associado com Ano do NPOR.</td></tr>
                    @endforelse
                </tbody>
                @if ($report->rows->isNotEmpty())
                    <tfoot>
                        <tr class="border-t border-gray-300 font-semibold dark:border-white/20">
                            <td class="py-2 pr-3" colspan="2">Total</td>
                            @foreach ($totals['counts'] as $count)
                                <td class="px-3 py-2 text-right tabular-nums">{{ $count }}</td>
                            @endforeach
                            <td class="py-2 pl-3 text-right tabular-nums">{{ $totals['total'] }}</td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
        @if ($missing->isNotEmpty())
            <p class="mt-3 text-sm text-gray-500">
                {{ $missing->count() === 1 ? 'O ano '.$missing->first()['year'].' tem' : 'Os anos '.$missing->pluck('year')->implode(', ').' têm' }}
                associados mas nenhuma turma cadastrada: <a href="{{ $this->newClassUrl() }}" class="text-primary-600 hover:underline">cadastre a turma</a> para ela aparecer no site.
            </p>
        @endif
    </x-filament::section>
</x-filament-panels::page>
