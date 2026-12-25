@php($board = $this->board())
@php($status = $board->byStatus())
@php($fees = $board->fees())
@php($cities = $board->byCity())
@php($without = $board->withoutClass())
<x-filament-panels::page>
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
        @foreach ([
            ['Associados ativos', $board->activeCount()],
            ['Com direito a voto', $fees['voters']],
            ['Licenciados', $status['licenciado']['count']],
            ['Desligados', $status['desligado']['count']],
            ['Falecidos', $status['falecido']['count']],
        ] as [$label, $value])
            <x-filament::section>
                <p class="text-sm text-gray-500">{{ $label }}</p>
                <p class="mt-1 text-2xl font-semibold text-gray-950 dark:text-white">{{ $value }}</p>
            </x-filament::section>
        @endforeach
    </div>

    <x-filament::section heading="Por categoria e situação" :description="'Todos os cadastros: '.$board->total().'.'">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-200 text-left text-gray-500 dark:border-white/10">
                        <th class="py-2 pr-4 font-medium">Categoria</th>
                        @foreach ($status as $s)
                            <th class="px-3 py-2 text-right font-medium">{{ $s['label'] }}</th>
                        @endforeach
                        <th class="py-2 pl-3 text-right font-medium">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($board->byCategory() as $row)
                        <tr class="border-b border-gray-100 last:border-0 dark:border-white/5">
                            <td class="py-2 pr-4">{{ $row['label'] }}@if ($row['legacy']) <span class="text-xs text-warning-600">(fora do Estatuto)</span>@endif</td>
                            @foreach ($row['counts'] as $count)
                                <td class="px-3 py-2 text-right tabular-nums {{ $count ? '' : 'text-gray-400' }}">{{ $count }}</td>
                            @endforeach
                            <td class="py-2 pl-3 text-right font-semibold tabular-nums">{{ $row['total'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="border-t border-gray-300 font-semibold dark:border-white/20">
                        <td class="py-2 pr-4">Total</td>
                        @foreach ($status as $s)
                            <td class="px-3 py-2 text-right tabular-nums">{{ $s['count'] }}</td>
                        @endforeach
                        <td class="py-2 pl-3 text-right tabular-nums">{{ $board->total() }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </x-filament::section>

    <div class="grid gap-6 lg:grid-cols-2">
        <x-filament::section heading="Anuidade dos ativos" description="Situação hoje. A cobrança começa em {{ \App\Support\FeeSituation::startYear() }}.">
            <dl class="text-sm">
                @foreach ($fees['standing'] as $key => $item)
                    <div class="flex justify-between border-b border-gray-100 py-2 dark:border-white/5">
                        <dt>Obrigatória · {{ $item['label'] }}</dt><dd class="tabular-nums font-semibold">{{ $item['count'] }}</dd>
                    </div>
                @endforeach
                <div class="flex justify-between border-b border-gray-100 py-2 dark:border-white/5">
                    <dt>Facultativa (fundadores e honorários)</dt><dd class="tabular-nums font-semibold">{{ $fees['facultativa'] }}</dd>
                </div>
                <div class="flex justify-between py-2">
                    <dt>Isentos (alunos)</dt><dd class="tabular-nums font-semibold">{{ $fees['isenta'] }}</dd>
                </div>
            </dl>
        </x-filament::section>

        <x-filament::section heading="Ativos por cidade" description="Cidade onde moram, pela ficha.">
            <dl class="text-sm">
                @forelse ($cities['cities'] as $city)
                    <div class="flex justify-between border-b border-gray-100 py-2 dark:border-white/5">
                        <dt>{{ $city['label'] }}</dt><dd class="tabular-nums font-semibold">{{ $city['count'] }}</dd>
                    </div>
                @empty
                    <p class="py-2 text-gray-500">Nenhuma cidade preenchida.</p>
                @endforelse
                @if ($cities['others'])
                    <div class="flex justify-between border-b border-gray-100 py-2 dark:border-white/5"><dt>Outras cidades</dt><dd class="tabular-nums font-semibold">{{ $cities['others'] }}</dd></div>
                @endif
                @if ($cities['unknown'])
                    <div class="flex justify-between py-2 text-gray-500"><dt>Sem cidade na ficha</dt><dd class="tabular-nums">{{ $cities['unknown'] }}</dd></div>
                @endif
            </dl>
        </x-filament::section>
    </div>

    <div class="grid gap-6 lg:grid-cols-2">
        <x-filament::section heading="Ativos por turma" description="Pelo Ano do NPOR, como na página Turmas.">
            <dl class="text-sm">
                @forelse ($board->byClass() as $row)
                    <div class="flex justify-between gap-4 border-b border-gray-100 py-2 dark:border-white/5">
                        <dt><span class="font-medium tabular-nums">{{ $row['year'] }}</span>@if ($row['name']) <span class="text-gray-500">· {{ $row['name'] }}</span>@endif</dt>
                        <dd class="tabular-nums font-semibold">{{ $row['count'] }}</dd>
                    </div>
                @empty
                    <p class="py-2 text-gray-500">Nenhum associado ativo com Ano do NPOR.</p>
                @endforelse
                @if ($without['missing'])
                    <div class="flex justify-between py-2 text-warning-600"><dt>Sem Ano do NPOR (veja Cadastro incompleto)</dt><dd class="tabular-nums">{{ $without['missing'] }}</dd></div>
                @endif
                @if ($without['no_class'])
                    <div class="flex justify-between py-2 text-gray-500"><dt>Honorários e beneméritos sem turma</dt><dd class="tabular-nums">{{ $without['no_class'] }}</dd></div>
                @endif
            </dl>
        </x-filament::section>

        <x-filament::section heading="Entradas e saídas por ano" description="Entradas pela data de admissão; saídas pela data da situação.">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-200 text-left text-gray-500 dark:border-white/10">
                        <th class="py-2 font-medium">Ano</th><th class="py-2 text-right font-medium">Entradas</th><th class="py-2 text-right font-medium">Desligados</th><th class="py-2 text-right font-medium">Falecidos</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($board->movement() as $row)
                        <tr class="border-b border-gray-100 last:border-0 dark:border-white/5">
                            <td class="py-2 tabular-nums">{{ $row['year'] }}</td>
                            <td class="py-2 text-right tabular-nums">{{ $row['joined'] }}</td>
                            <td class="py-2 text-right tabular-nums {{ $row['left'] ? '' : 'text-gray-400' }}">{{ $row['left'] }}</td>
                            <td class="py-2 text-right tabular-nums {{ $row['deceased'] ? '' : 'text-gray-400' }}">{{ $row['deceased'] }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="py-2 text-gray-500">Sem datas de admissão.</td></tr>
                    @endforelse
                </tbody>
            </table>
            @if ($n = $board->withoutJoinDate())
                <p class="mt-2 text-xs text-gray-500">{{ $n }} {{ $n === 1 ? 'cadastro sem' : 'cadastros sem' }} data de admissão, fora das entradas.</p>
            @endif
        </x-filament::section>
    </div>
</x-filament-panels::page>
