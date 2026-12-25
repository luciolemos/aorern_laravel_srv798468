@php($roll = $this->roll())
<x-filament-panels::page>
    <x-filament::section>
        <div class="flex flex-wrap items-end gap-6">
            <label class="block">
                <span class="text-sm font-medium text-gray-950 dark:text-white">Data da assembleia</span>
                <x-filament::input.wrapper class="mt-1">
                    <x-filament::input type="date" wire:model.live="date" />
                </x-filament::input.wrapper>
            </label>
            <label class="flex items-center gap-2 pb-2">
                <x-filament::input.checkbox wire:model.live="election" />
                <span class="text-sm text-gray-950 dark:text-white">É eleição (vale só o que foi pago até 30 dias antes)</span>
            </label>
        </div>
        <p class="mt-3 text-sm text-gray-500">{{ $roll->criteria() }}</p>
    </x-filament::section>

    <div class="grid gap-4 sm:grid-cols-3">
        @foreach ([
            ['Com direito a voto', $roll->voters->count(), 'success'],
            ['Sem direito a voto', $roll->others->count(), 'gray'],
            ['Associados ativos', $roll->voters->count() + $roll->others->count(), 'gray'],
        ] as [$label, $value])
            <x-filament::section>
                <p class="text-sm text-gray-500">{{ $label }}</p>
                <p class="mt-1 text-2xl font-semibold text-gray-950 dark:text-white">{{ $value }}</p>
            </x-filament::section>
        @endforeach
    </div>

    @if ($roll->pending->isNotEmpty())
        <div class="rounded-lg bg-warning-50 p-4 text-sm text-warning-800 ring-1 ring-warning-600/20 dark:bg-warning-400/10 dark:text-warning-300">
            {{ $roll->pending->count() }} {{ $roll->pending->count() === 1 ? 'associado tem comprovante' : 'associados têm comprovante' }} de anuidade aguardando conferência
            ({{ $roll->pending->pluck('name')->implode(', ') }}). Confira em <strong>Anuidades</strong> antes de imprimir: só pagamento confirmado conta.
        </div>
    @endif

    <x-filament::section :heading="'Com direito a voto ('.$roll->voters->count().')'">
        @forelse ($roll->voters as $i => $member)
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-gray-100 py-2 text-sm last:border-0 dark:border-white/10">
                <span><span class="inline-block w-8 text-gray-400">{{ $i + 1 }}</span><a href="{{ $this->memberUrl($member->id) }}" class="font-medium text-primary-600 hover:underline">{{ $member->name }}</a></span>
                <span class="flex items-center gap-3 text-gray-500">
                    <span>{{ $member->registration }}</span>
                    <x-filament::badge :color="$member->category?->getColor() ?? 'gray'">{{ $member->category?->getLabel() }}</x-filament::badge>
                </span>
            </div>
        @empty
            <p class="text-sm text-gray-500">Ninguém tem direito a voto nesta data.</p>
        @endforelse
    </x-filament::section>

    <x-filament::section :heading="'Sem direito a voto ('.$roll->others->count().')'" description="Podem participar da assembleia, sem votar. A folha impressa traz estes nomes à parte.">
        @forelse ($roll->others as $row)
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-gray-100 py-2 text-sm last:border-0 dark:border-white/10">
                <a href="{{ $this->memberUrl($row['member']->id) }}" class="font-medium text-primary-600 hover:underline">{{ $row['member']->name }}</a>
                <span class="text-gray-500">{{ $row['reason'] }}</span>
            </div>
        @empty
            <p class="text-sm text-gray-500">Todos os associados ativos votam nesta data.</p>
        @endforelse
    </x-filament::section>
</x-filament-panels::page>
