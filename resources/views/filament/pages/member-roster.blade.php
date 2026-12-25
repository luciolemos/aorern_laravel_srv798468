@php($roster = $this->roster())
<x-filament-panels::page>
    <x-filament::section>
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <label class="block">
                <span class="text-sm font-medium text-gray-950 dark:text-white">Situação</span>
                <x-filament::input.wrapper class="mt-1">
                    <x-filament::input.select wire:model.live="status">
                        @foreach (\App\Enums\MemberStatus::cases() as $s)
                            <option value="{{ $s->value }}">{{ $s->getLabel() }}</option>
                        @endforeach
                        <option value="{{ \App\Support\MemberRoster::ALL }}">Todas</option>
                    </x-filament::input.select>
                </x-filament::input.wrapper>
            </label>
            <label class="block">
                <span class="text-sm font-medium text-gray-950 dark:text-white">Categoria</span>
                <x-filament::input.wrapper class="mt-1">
                    <x-filament::input.select wire:model.live="category">
                        <option value="">Todas</option>
                        @foreach (\App\Enums\MemberCategory::cases() as $c)
                            <option value="{{ $c->value }}">{{ $c->getLabel() }}</option>
                        @endforeach
                    </x-filament::input.select>
                </x-filament::input.wrapper>
            </label>
            <label class="block">
                <span class="text-sm font-medium text-gray-950 dark:text-white">Turma</span>
                <x-filament::input.wrapper class="mt-1">
                    <x-filament::input.select wire:model.live="year">
                        <option value="">Todas</option>
                        @foreach (\App\Support\MemberRoster::years() as $y)
                            <option value="{{ $y }}">{{ $y }}</option>
                        @endforeach
                    </x-filament::input.select>
                </x-filament::input.wrapper>
            </label>
            <label class="block">
                <span class="text-sm font-medium text-gray-950 dark:text-white">Buscar</span>
                <x-filament::input.wrapper class="mt-1">
                    <x-filament::input type="search" wire:model.live.debounce.400ms="search" placeholder="Nome, matrícula ou CPF" />
                </x-filament::input.wrapper>
            </label>
        </div>
        <p class="mt-3 text-sm text-gray-500">
            Na tela o CPF aparece mascarado. A folha impressa e a planilha trazem o CPF completo e o endereço, e cada uma fica registrada no Histórico de atividades.
            Não envie a lista por WhatsApp nem e-mail aberto; guarde e descarte o papel com cuidado.
        </p>
    </x-filament::section>

    <x-filament::section :heading="'Associados ('.$roster->members->count().')'" :description="$roster->description()">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-200 text-left text-gray-500 dark:border-white/10">
                        @foreach (['Matrícula', 'Nome', 'CPF', 'Categoria', 'Situação', 'Associado desde', 'Nascimento', 'Telefone', 'E-mail', 'Cidade', 'Turma'] as $h)
                            <th class="px-2 py-2 font-medium whitespace-nowrap">{{ $h }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @forelse ($roster->members as $m)
                        <tr class="border-b border-gray-100 last:border-0 dark:border-white/5">
                            <td class="px-2 py-2 whitespace-nowrap tabular-nums">{{ $m->registration }}</td>
                            <td class="px-2 py-2"><a href="{{ $this->memberUrl($m->id) }}" class="font-medium text-primary-600 hover:underline">{{ $m->name }}</a></td>
                            <td class="px-2 py-2 whitespace-nowrap tabular-nums">{{ \App\Support\Cpf::mask($m->cpf) }}</td>
                            <td class="px-2 py-2 whitespace-nowrap">{{ str_replace('Sócio ', '', $m->category?->getLabel() ?? '—') }}</td>
                            <td class="px-2 py-2 whitespace-nowrap">{{ $m->status?->getLabel() }}</td>
                            <td class="px-2 py-2 whitespace-nowrap tabular-nums">{{ $m->joined_on?->format('d/m/Y') ?? '—' }}</td>
                            <td class="px-2 py-2 whitespace-nowrap tabular-nums">{{ $m->birth_date?->format('d/m/Y') ?? '—' }}</td>
                            <td class="px-2 py-2 whitespace-nowrap tabular-nums">{{ filled($m->phone) ? \App\Support\Phone::format($m->phone) : '—' }}</td>
                            <td class="px-2 py-2">{{ $m->email ?: '—' }}</td>
                            <td class="px-2 py-2 whitespace-nowrap">{{ $m->location() ?? '—' }}</td>
                            <td class="px-2 py-2 tabular-nums">{{ $m->npor_year ?: '—' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="11" class="px-2 py-3 text-gray-500">Nenhum associado com estes filtros.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-filament::section>
</x-filament-panels::page>
