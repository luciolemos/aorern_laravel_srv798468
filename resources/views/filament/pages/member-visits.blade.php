@php($report = $this->report())
@php($counts = $report->counts())
@php($rows = $report->only($group))
@php($since = \App\Support\MemberVisitsReport::since())
@php($months = $report->byMonth())
@php($peak = max(1, collect($months)->max('members')))
<x-filament-panels::page>
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ([
            ['Ativos com conta', $report->withAccount().' de '.$report->rows->count(), 'Com acesso liberado à área do associado.'],
            ['Entraram neste mês', $report->thisMonth(), 'Associados diferentes desde o dia 1º.'],
            ['Últimos 30 dias', $counts['recent'], 'Ativos que entraram ao menos uma vez.'],
            ['Nunca entraram', $counts['never'], 'Têm conta e nunca usaram.'],
        ] as [$label, $value, $hint])
            <x-filament::section>
                <p class="text-sm text-gray-500">{{ $label }}</p>
                <p class="mt-1 text-2xl font-semibold text-gray-950 dark:text-white">{{ $value }}</p>
                <p class="mt-1 text-xs text-gray-500">{{ $hint }}</p>
            </x-filament::section>
        @endforeach
    </div>

    <p class="text-sm text-gray-600 dark:text-gray-400">
        @if ($since)
            Dias de uso registrados desde {{ $since->format('d/m/Y') }}.
        @else
            Ainda não há dias de uso registrados.
        @endif
        Antes disso, o último acesso vem do último login guardado na conta. Quem marca "Lembrar de mim" entra sem novo login e também é contado.
    </p>

    <x-filament::tabs>
        <x-filament::tabs.item :active="$group === null" wire:click="$set('group', null)" :badge="$report->rows->count()">Todos os ativos</x-filament::tabs.item>
        @foreach (\App\Support\MemberVisitsReport::GROUPS as $key => $label)
            <x-filament::tabs.item :active="$group === $key" wire:click="$set('group', '{{ $key }}')" :badge="$counts[$key]">{{ $label }}</x-filament::tabs.item>
        @endforeach
    </x-filament::tabs>

    @if ($group)
        <p class="text-sm text-gray-600 dark:text-gray-400">{{ \App\Support\MemberVisitsReport::WHY[$group] }}</p>
    @endif

    <x-filament::section :heading="($group ? \App\Support\MemberVisitsReport::GROUPS[$group] : 'Associados ativos').' ('.$rows->count().')'">
        @if ($rows->isEmpty())
            <p class="text-sm text-gray-500">Ninguém nesta situação.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-gray-200 text-left text-xs uppercase tracking-wide text-gray-500 dark:border-white/10">
                            <th class="py-2 pr-3 font-medium">Associado</th>
                            <th class="py-2 pr-3 font-medium">Último acesso</th>
                            <th class="py-2 pr-3 text-right font-medium">Dias em 30</th>
                            <th class="py-2 pr-3 text-right font-medium">Dias em 90</th>
                            <th class="py-2 font-medium"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($rows as $row)
                            @php($member = $row['member'])
                            <tr class="border-b border-gray-100 last:border-0 dark:border-white/5">
                                <td class="py-2 pr-3">
                                    <a href="{{ $this->memberUrl($member->id) }}" class="font-medium text-primary-600 hover:underline">{{ $member->name }}</a>
                                    <span class="ml-1 text-gray-500">{{ $member->registration }}@if ($member->npor_year) · turma {{ $member->npor_year }}@endif</span>
                                </td>
                                <td class="py-2 pr-3 whitespace-nowrap">
                                    @if ($row['last'])
                                        {{ $row['last']->format('d/m/Y') }}
                                        <span class="text-gray-500">({{ $row['last']->equalTo($report->today) ? 'hoje' : $row['last']->locale('pt_BR')->diffForHumans($report->today, ['syntax' => \Carbon\CarbonInterface::DIFF_RELATIVE_TO_NOW, 'parts' => 1]) }})</span>
                                    @else
                                        <span class="text-gray-400">nunca</span>
                                    @endif
                                </td>
                                <td class="py-2 pr-3 text-right tabular-nums {{ $row['days30'] ? '' : 'text-gray-400' }}">{{ $row['days30'] }}</td>
                                <td class="py-2 pr-3 text-right tabular-nums {{ $row['days90'] ? '' : 'text-gray-400' }}">{{ $row['days90'] }}</td>
                                <td class="py-2 text-right whitespace-nowrap">
                                    @if ($row['group'] === 'no_account')
                                        <x-filament::badge color="gray">{{ $row['blocked'] ? 'Conta bloqueada' : 'Sem conta' }}</x-filament::badge>
                                    @elseif ($row['group'] === 'never')
                                        <x-filament::badge color="warning">Nunca entrou</x-filament::badge>
                                    @elseif ($row['group'] === 'away')
                                        <x-filament::badge color="danger">Há mais de 6 meses</x-filament::badge>
                                    @endif
                                    @if ($row['group'] !== 'recent' && ($url = \App\Support\Phone::whatsappUrl($member->phone)))
                                        <x-filament::link :href="$url" target="_blank" icon="heroicon-o-chat-bubble-left-ellipsis" size="sm" class="ml-2">WhatsApp</x-filament::link>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </x-filament::section>

    <x-filament::section heading="Mês a mês" description="Associados diferentes que entraram em cada mês (de qualquer situação) e o total de dias de uso." collapsible>
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-gray-200 text-left text-xs uppercase tracking-wide text-gray-500 dark:border-white/10">
                    <th class="py-2 pr-3 font-medium">Mês</th>
                    <th class="py-2 pr-3 text-right font-medium">Associados</th>
                    <th class="py-2 pr-3 text-right font-medium">Dias de uso</th>
                    <th class="hidden w-1/2 py-2 font-medium sm:table-cell"></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($months as $row)
                    <tr class="border-b border-gray-100 last:border-0 dark:border-white/5">
                        <td class="py-2 pr-3">{{ ucfirst($row['month']->locale('pt_BR')->translatedFormat('F \d\e Y')) }}</td>
                        <td class="py-2 pr-3 text-right tabular-nums {{ $row['members'] ? '' : 'text-gray-400' }}">{{ $row['members'] }}</td>
                        <td class="py-2 pr-3 text-right tabular-nums {{ $row['days'] ? '' : 'text-gray-400' }}">{{ $row['days'] }}</td>
                        <td class="hidden py-2 sm:table-cell">
                            <div class="h-2 rounded-full bg-primary-500" style="width: {{ round($row['members'] / $peak * 100) }}%"></div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </x-filament::section>
</x-filament-panels::page>
