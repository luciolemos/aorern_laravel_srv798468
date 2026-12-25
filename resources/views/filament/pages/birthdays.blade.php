@php($birthdays = $this->birthdays())
@php($missing = \App\Support\Birthdays::withoutBirthDate())
<x-filament-panels::page>
    <x-filament::section>
        <div class="flex flex-wrap items-end gap-6">
            <label class="block">
                <span class="text-sm font-medium text-gray-950 dark:text-white">Mês</span>
                <x-filament::input.wrapper class="mt-1">
                    <x-filament::input.select wire:model.live="month">
                        @foreach (\App\Support\Birthdays::MONTHS as $number => $name)
                            <option value="{{ $number }}">{{ ucfirst($name) }}</option>
                        @endforeach
                    </x-filament::input.select>
                </x-filament::input.wrapper>
            </label>
            <p class="pb-2 text-sm text-gray-500">
                {{ $birthdays->members->count() }} {{ $birthdays->members->count() === 1 ? 'aniversariante' : 'aniversariantes' }} em {{ $birthdays->monthName() }};
                {{ $birthdays->shared()->count() }} {{ $birthdays->shared()->count() === 1 ? 'autorizou' : 'autorizaram' }} aparecer aos associados.
            </p>
        </div>
        <p class="mt-3 text-sm text-gray-500">
            A lista impressa, para o mural da sede e os grupos de WhatsApp da associação, leva só quem autorizou aparecer, na própria área do associado (a política de privacidade prevê esse uso). Os demais estão aqui para a equipe dar os parabéns, mas não vão para a folha.
        </p>
    </x-filament::section>

    <x-filament::section :heading="'Aniversariantes de '.$birthdays->monthName().' ('.$birthdays->members->count().')'">
        @forelse ($birthdays->members as $member)
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-gray-100 py-2.5 text-sm last:border-0 dark:border-white/10">
                <span class="flex items-center gap-3">
                    <span class="w-12 font-semibold tabular-nums text-gray-950 dark:text-white">{{ $member->birth_date->format('d/m') }}</span>
                    <span>
                        <a href="{{ $this->memberUrl($member->id) }}" class="font-medium text-primary-600 hover:underline">{{ $member->name }}</a>
                        <span class="ml-2 text-gray-500">{{ trim("{$member->rank} {$member->war_name}") }}@if ($member->npor_year) · Turma {{ $member->npor_year }}@endif</span>
                    </span>
                </span>
                <span class="flex items-center gap-2">
                    @if ($member->share_with_members)
                        <x-filament::badge color="success">Autorizou aparecer</x-filament::badge>
                    @else
                        <x-filament::badge color="gray">Não vai para a folha</x-filament::badge>
                    @endif
                    @if ($url = \App\Support\Phone::whatsappUrl($member->phone))
                        <x-filament::link :href="$url.'?text='.rawurlencode('Parabéns pelo seu aniversário! Um abraço da AORE/RN.')" target="_blank" icon="heroicon-o-chat-bubble-left-ellipsis" size="sm">WhatsApp</x-filament::link>
                    @endif
                </span>
            </div>
        @empty
            <p class="text-sm text-gray-500">Nenhum associado ativo faz aniversário em {{ $birthdays->monthName() }}.</p>
        @endforelse
        @if ($missing)
            <p class="mt-3 text-xs text-gray-500">{{ $missing }} {{ $missing === 1 ? 'associado ativo está' : 'associados ativos estão' }} sem data de nascimento e não {{ $missing === 1 ? 'aparece' : 'aparecem' }} em nenhum mês (veja Cadastro incompleto).</p>
        @endif
    </x-filament::section>
</x-filament-panels::page>
