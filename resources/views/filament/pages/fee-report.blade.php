@php($r = $this->report())
@php($months = ['01' => 'janeiro', '02' => 'fevereiro', '03' => 'março', '04' => 'abril', '05' => 'maio', '06' => 'junho', '07' => 'julho', '08' => 'agosto', '09' => 'setembro', '10' => 'outubro', '11' => 'novembro', '12' => 'dezembro'])
<x-filament-panels::page>
    <x-filament::tabs>
        @foreach (\App\Support\FeeReport::years() as $option)
            <x-filament::tabs.item :active="$year === $option" wire:click="$set('year', {{ $option }})">Anuidade {{ $option }}</x-filament::tabs.item>
        @endforeach
    </x-filament::tabs>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ([
            ['Arrecadado', \App\Support\FeeReport::money($r->total()), $r->confirmed->count().' '.($r->confirmed->count() === 1 ? 'pagamento confirmado' : 'pagamentos confirmados')],
            ['Previsto', \App\Support\FeeReport::money($r->expected()), $r->owing->count().' '.($r->owing->count() === 1 ? 'associado deve' : 'associados devem').' a anuidade obrigatória'],
            ['Adimplência', $r->rate() === null ? '—' : $r->rate().'%', $r->paidOwing().' de '.$r->owing->count().' pagaram'],
            ['Aguardando conferência', \App\Support\FeeReport::money($r->pendingTotal()), $r->pending->count().' '.($r->pending->count() === 1 ? 'comprovante' : 'comprovantes')],
        ] as [$label, $value, $detail])
            <x-filament::section>
                <p class="text-sm text-gray-500">{{ $label }}</p>
                <p class="mt-1 text-2xl font-semibold text-gray-950 dark:text-white">{{ $value }}</p>
                <p class="mt-1 text-xs text-gray-500">{{ $detail }}</p>
            </x-filament::section>
        @endforeach
    </div>

    @if ($r->expected() === null)
        <p class="text-sm text-gray-500">O previsto aparece quando o salário mínimo está configurado (<code>SITE_SALARIO_MINIMO</code>).</p>
    @endif
    @if ($r->voluntary()->isNotEmpty())
        <p class="text-sm text-gray-600 dark:text-gray-400">Inclui {{ \App\Support\FeeReport::money((float) $r->voluntary()->sum('amount')) }} de {{ $r->voluntary()->count() }} {{ $r->voluntary()->count() === 1 ? 'contribuição facultativa' : 'contribuições facultativas' }} (fundadores e honorários).</p>
    @endif

    <div class="grid gap-6 lg:grid-cols-2">
        <x-filament::section heading="Por mês do pagamento">
            @forelse ($r->byMonth() as $month => $row)
                <div class="flex justify-between border-b border-gray-100 py-2 text-sm last:border-0 dark:border-white/10">
                    <span>{{ ucfirst($months[substr($month, 5, 2)]) }} de {{ substr($month, 0, 4) }}</span>
                    <span><span class="text-gray-500">{{ $row['count'] }} ·</span> <span class="font-medium">{{ \App\Support\FeeReport::money($row['total']) }}</span></span>
                </div>
            @empty
                <p class="text-sm text-gray-500">Nenhum pagamento confirmado da anuidade {{ $year }}.</p>
            @endforelse
        </x-filament::section>

        <x-filament::section heading="Por forma de pagamento">
            @forelse ($r->byMethod() as $method => $row)
                <div class="flex justify-between border-b border-gray-100 py-2 text-sm last:border-0 dark:border-white/10">
                    <span>{{ $method }}</span>
                    <span><span class="text-gray-500">{{ $row['count'] }} ·</span> <span class="font-medium">{{ \App\Support\FeeReport::money($row['total']) }}</span></span>
                </div>
            @empty
                <p class="text-sm text-gray-500">Nenhum pagamento confirmado da anuidade {{ $year }}.</p>
            @endforelse
        </x-filament::section>
    </div>

    <x-filament::section :heading="'Em aberto na anuidade '.$year.' ('.$r->open->count().')'" description="Associados ativos de anuidade obrigatória sem pagamento confirmado deste ano.">
        @forelse ($r->open as $member)
            @php($pending = $r->pending->contains('member_id', $member->id))
            @php($situation = $member->feeSituation())
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-gray-100 py-2 text-sm last:border-0 dark:border-white/10">
                <a href="{{ $this->memberUrl($member->id) }}" class="font-medium text-primary-600 hover:underline">{{ $member->name }}</a>
                <span class="flex items-center gap-3 text-gray-500">
                    <span>{{ $member->registration }}</span>
                    @if ($pending)
                        <x-filament::badge color="warning">Comprovante aguardando</x-filament::badge>
                    @elseif ($situation)
                        <x-filament::badge :color="$situation->standing->getColor()">{{ $situation->standing->getLabel() }}</x-filament::badge>
                    @endif
                </span>
            </div>
        @empty
            <p class="text-sm text-gray-500">{{ $r->owing->isEmpty() ? 'Ninguém deve a anuidade '.$year.'.' : 'Todos pagaram a anuidade '.$year.'.' }}</p>
        @endforelse
    </x-filament::section>
</x-filament-panels::page>
