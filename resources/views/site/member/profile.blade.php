{{-- Meus dados: identificação, dados pessoais, formação e plano de chamada (o associado edita só celular e endereço). --}}
<x-layouts.member title="Meus dados" current="profile">
    <section class="card p-6 sm:p-8">
        <div class="flex flex-col gap-6 sm:flex-row">
            <div class="size-28 shrink-0 overflow-hidden rounded-xl bg-olive-100">
                @if ($member->photoUrl())<img src="{{ $member->photoUrl() }}" alt="" class="size-full object-cover">@endif
            </div>
            <div class="flex-1">
                <p class="font-display text-2xl font-semibold tracking-wide text-olive-900 uppercase">{{ $member->name }}</p>
                <p class="mt-1 text-sm text-stone-600">{{ collect([$member->rank, $member->war_name])->filter()->implode(' ') ?: '—' }}</p>
                <dl class="mt-4 grid gap-x-6 gap-y-3 text-sm sm:grid-cols-2">
                    <div><dt class="text-stone-500">Matrícula</dt><dd class="font-semibold">{{ $member->registration }}</dd></div>
                    <div><dt class="text-stone-500">Categoria</dt><dd class="font-semibold">{{ $member->category->getLabel() }}</dd></div>
                    <div><dt class="text-stone-500">Situação</dt><dd class="font-semibold">{{ $member->status->getLabel() }}</dd></div>
                    <div><dt class="text-stone-500">Associado desde</dt><dd class="font-semibold">{{ $member->joined_on?->format('d/m/Y') ?? '—' }}</dd></div>
                    {{-- Anuidade pela categoria (Estatuto, Art. 9 a 11) e, se obrigatória, a situação dos pagamentos (seção Anuidade). --}}
                    <div>
                        <dt class="text-stone-500">Anuidade</dt>
                        <dd class="font-semibold">{{ $member->annualFee()->getLabel() }}@if ($member->feeSituation()) · <a href="{{ route('member.fee') }}" class="text-olive-700 underline">{{ $member->feeSituation()->standing->getLabel() }}</a>@endif</dd>
                    </div>
                    @foreach ($member->boardMemberships->filter(fn ($m) => $m->term?->status === \App\Enums\BoardTermStatus::Active) as $seat)
                        <div><dt class="text-stone-500">Diretoria</dt><dd class="font-semibold">{{ $seat->position->name }}</dd></div>
                    @endforeach
                </dl>
            </div>
        </div>
    </section>

    <section class="card p-6 sm:p-8" data-sensitive-group>
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="font-display text-xl font-semibold tracking-wide text-olive-900 uppercase">Dados pessoais</h2>
            <button type="button" data-sensitive-toggle aria-pressed="false" class="inline-flex items-center gap-1.5 text-xs font-semibold text-olive-700 hover:underline">
                <span data-icon-show>@svg('heroicon-o-eye', 'size-4')</span><span data-icon-hide class="hidden">@svg('heroicon-o-eye-slash', 'size-4')</span>
                <span data-label>Mostrar documentos</span>
            </button>
        </div>
        <dl class="mt-4 grid gap-x-6 gap-y-3 text-sm sm:grid-cols-2 lg:grid-cols-3">
            @foreach ([
                'CPF' => [\App\Support\Cpf::mask($member->cpf), $member->cpf ? \App\Support\Cpf::format($member->cpf) : null],
                'RG' => [$member->rg ? '•••••'.mb_substr($member->rg, -2) : null, $member->rg],
            ] as $label => [$masked, $full])
                <div>
                    <dt class="text-stone-500">{{ $label }}</dt>
                    @if ($full)
                        <dd class="font-mono font-semibold" data-sensitive data-masked="{{ $masked }}" data-full="{{ $full }}">{{ $masked }}</dd>
                    @else
                        <dd class="font-semibold">—</dd>
                    @endif
                </div>
            @endforeach
            <div><dt class="text-stone-500">Data de nascimento</dt><dd class="font-semibold">{{ $member->birth_date?->format('d/m/Y') ?? '—' }}</dd></div>
            <div><dt class="text-stone-500">Naturalidade</dt><dd class="font-semibold">{{ collect([$member->birth_city, $member->birth_state])->filter()->implode('/') ?: '—' }}</dd></div>
            <div class="sm:col-span-2"><dt class="text-stone-500">E-mail do cadastro</dt><dd class="font-semibold break-all">{{ $member->email ?: '—' }}</dd></div>
            @if ($user->email && $user->email !== $member->email)
                <div class="sm:col-span-2 lg:col-span-3"><dt class="text-stone-500">E-mail de acesso ao site</dt><dd class="font-semibold break-all">{{ $user->email }}</dd></div>
            @endif
            <div class="sm:col-span-2 lg:col-span-3"><dt class="text-stone-500">Filiação</dt>
                <dd class="font-semibold">
                    @if ($member->mother_name || $member->father_name)
                        @if ($member->mother_name)<span class="block">{{ $member->mother_name }}</span>@endif
                        @if ($member->father_name)<span class="block">{{ $member->father_name }}</span>@endif
                    @else
                        —
                    @endif
                </dd>
            </div>
        </dl>
    </section>

    <section class="card p-6 sm:p-8">
        <h2 class="font-display text-xl font-semibold tracking-wide text-olive-900 uppercase">Dados da formação</h2>
        <dl class="mt-4 grid gap-x-6 gap-y-3 text-sm sm:grid-cols-2 lg:grid-cols-3">
            <div><dt class="text-stone-500">Posto/graduação</dt><dd class="font-semibold">{{ $member->rank ?: '—' }}</dd></div>
            <div><dt class="text-stone-500">Nome de guerra</dt><dd class="font-semibold">{{ $member->war_name ?: '—' }}</dd></div>
            <div><dt class="text-stone-500">Arma/quadro</dt><dd class="font-semibold">{{ $member->branch ?: '—' }}</dd></div>
            <div><dt class="text-stone-500">NPOR</dt><dd class="font-semibold">{{ $member->npor_year ?? '—' }}@if ($member->npor_class) · {{ $member->npor_class }}@endif</dd></div>
            <div><dt class="text-stone-500">Número de aluno</dt><dd class="font-semibold">{{ $member->military_number ?: '—' }}</dd></div>
            <div><dt class="text-stone-500">Situação militar</dt><dd class="font-semibold">{{ $member->military_situation ?: '—' }}</dd></div>
        </dl>
        <p class="mt-6 border-t border-stone-200 pt-4 text-xs text-stone-500">Para corrigir nome, documentos, nascimento, naturalidade, filiação, dados da formação ou foto, <a href="{{ route('contact') }}" class="text-olive-700 underline">fale com a secretaria</a>.</p>
    </section>

    <section class="card p-6 sm:p-8">
        <h2 class="font-display text-xl font-semibold tracking-wide text-olive-900 uppercase">Plano de chamada</h2>
        <form method="post" action="{{ route('member.update') }}" class="mt-5 grid gap-5 sm:grid-cols-3">
            @csrf @method('put')
            <x-field name="phone" label="Celular" required data-mask="phone" :value="\App\Support\Phone::format($member->phone)" />
            <div class="sm:col-span-3 -mb-2 border-t border-stone-200 pt-4">
                <p class="text-sm font-semibold text-stone-800">Endereço <span class="font-normal text-stone-500">(onde você mora hoje; facultativo)</span></p>
            </div>
            <div>
                <x-field name="postal_code" label="CEP" data-mask="cep" data-cep-lookup inputmode="numeric" autocomplete="postal-code" placeholder="00000-000" :value="\App\Support\Address::formatCep($member->postal_code)" />
                <p data-cep-status class="mt-1 text-xs text-stone-500">Digite o CEP para preencher o endereço.</p>
            </div>
            <x-field name="street" label="Logradouro" span="sm:col-span-2" autocomplete="address-line1" maxlength="160" :value="$member->street" />
            <x-field name="address_number" label="Número" maxlength="20" :value="$member->address_number" />
            <x-field name="address_complement" label="Complemento" autocomplete="address-line2" maxlength="80" :value="$member->address_complement" />
            <x-field name="district" label="Bairro" maxlength="100" :value="$member->district" />
            <x-field name="city" label="Cidade" :value="$member->city" />
            <x-field name="state" label="UF" :options="array_combine(config('site.states'), config('site.states'))" :value="$member->state" />
            <div class="sm:col-span-3"><button class="btn-primary">Salvar</button></div>
        </form>
    </section>
</x-layouts.member>
