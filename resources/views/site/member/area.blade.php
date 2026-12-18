<x-layouts.site title="Área do associado">
    <x-page-header :title="$member?->displayName() ?? $user->name" kicker="Área do associado">
        <form method="post" action="{{ route('logout') }}" class="mt-6">@csrf<button class="btn-ghost-light">@svg('heroicon-o-arrow-right-start-on-rectangle', 'size-4') Sair</button></form>
    </x-page-header>

    <div class="container-site mt-10 grid gap-8 lg:grid-cols-[1fr_22rem]">
        <div class="space-y-8">
            @if ($member)
                <section class="card p-6 sm:p-8">
                    <div class="flex flex-col gap-6 sm:flex-row">
                        <div class="size-28 shrink-0 overflow-hidden rounded-xl bg-olive-100">
                            @if ($member->photoUrl())<img src="{{ $member->photoUrl() }}" alt="" class="size-full object-cover">@endif
                        </div>
                        <dl class="grid flex-1 gap-x-6 gap-y-3 text-sm sm:grid-cols-2">
                            <div><dt class="text-stone-500">Nome</dt><dd class="font-semibold">{{ $member->name }}</dd></div>
                            <div><dt class="text-stone-500">Matrícula</dt><dd class="font-semibold">{{ $member->registration }}</dd></div>
                            <div><dt class="text-stone-500">Categoria</dt><dd class="font-semibold">{{ $member->category->getLabel() }}</dd></div>
                            <div><dt class="text-stone-500">Situação</dt><dd class="font-semibold">{{ $member->status->getLabel() }}</dd></div>
                            <div><dt class="text-stone-500">NPOR</dt><dd class="font-semibold">{{ $member->npor_year ?? '—' }}@if ($member->npor_class) · {{ $member->npor_class }}@endif</dd></div>
                            <div><dt class="text-stone-500">Arma/quadro</dt><dd class="font-semibold">{{ $member->branch ?? '—' }}</dd></div>
                            <div><dt class="text-stone-500">Associado desde</dt><dd class="font-semibold">{{ $member->joined_on?->format('d/m/Y') ?? '—' }}</dd></div>
                            @foreach ($member->boardMemberships->filter(fn ($m) => $m->term?->status === \App\Enums\BoardTermStatus::Active) as $seat)
                                <div><dt class="text-stone-500">Diretoria</dt><dd class="font-semibold">{{ $seat->position->name }}</dd></div>
                            @endforeach
                        </dl>
                    </div>
                    <p class="mt-6 text-xs text-stone-500">Para corrigir nome, CPF, dados militares ou foto, <a href="{{ route('contact') }}" class="text-olive-700 underline">fale com a secretaria</a>.</p>
                </section>

                <section class="card p-6 sm:p-8">
                    <h2 class="font-display text-xl font-semibold tracking-wide text-olive-900 uppercase">Meus contatos</h2>
                    <form method="post" action="{{ route('member.update') }}" class="mt-5 grid gap-5 sm:grid-cols-3">
                        @csrf @method('put')
                        <x-field name="phone" label="Celular" required data-mask="phone" :value="$member->phone" />
                        <x-field name="city" label="Cidade" required :value="$member->city" />
                        <x-field name="state" label="UF" required :options="array_combine(config('site.states'), config('site.states'))" :value="$member->state" />
                        <div class="sm:col-span-3"><button class="btn-primary">Salvar</button></div>
                    </form>
                </section>
            @else
                <div class="card p-6 text-stone-600">Sua conta ainda não está ligada a um cadastro de associado. Fale com a secretaria.</div>
            @endif

            <section class="card p-6 sm:p-8">
                <h2 class="font-display text-xl font-semibold tracking-wide text-olive-900 uppercase">Trocar senha</h2>
                <form method="post" action="{{ route('member.password') }}" class="mt-5 grid gap-5 sm:grid-cols-3">
                    @csrf @method('put')
                    @foreach (['current_password' => 'Senha atual', 'password' => 'Nova senha', 'password_confirmation' => 'Confirme a nova senha'] as $field => $label)
                        <div>
                            <label class="form-label" for="{{ $field }}">{{ $label }}</label>
                            <div class="relative">
                                <input class="form-input pr-11" id="{{ $field }}" name="{{ $field }}" type="password" required autocomplete="{{ $field === 'current_password' ? 'current-password' : 'new-password' }}">
                                <x-password-toggle :for="$field" />
                            </div>
                            @error($field, 'password')<p class="form-error">{{ $message }}</p>@enderror
                        </div>
                    @endforeach
                    <div class="sm:col-span-3"><button class="btn-outline">Trocar senha</button></div>
                </form>
            </section>
        </div>

        <aside class="space-y-6">
            <div class="card overflow-hidden">
                <div class="bg-olive-800 p-5 text-white">
                    <p class="text-xs font-semibold tracking-[0.2em] text-gold-400 uppercase">Carteirinha digital</p>
                </div>
                <div class="p-5">
                    @if ($member?->activeCard)
                        <p class="text-sm text-stone-600">Válida até <strong>{{ $member->activeCard->valid_until?->format('d/m/Y') ?? 'sem validade' }}</strong>.</p>
                        <a href="{{ route('member.card') }}" class="btn-primary mt-4 w-full">Abrir carteirinha</a>
                    @else
                        <p class="text-sm text-stone-600">Sua carteirinha ainda não foi emitida. A secretaria emite após a conferência do cadastro.</p>
                    @endif
                </div>
            </div>
            <div class="card p-5 text-sm">
                <p class="font-semibold text-stone-800">Atalhos</p>
                <ul class="mt-3 grid gap-2">
                    <li><a class="text-olive-700 hover:underline" href="{{ route('institutional.documents') }}">Documentos oficiais</a></li>
                    <li><a class="text-olive-700 hover:underline" href="{{ route('news.index') }}">Notícias</a></li>
                    <li><a class="text-olive-700 hover:underline" href="{{ route('board') }}">Diretoria</a></li>
                </ul>
            </div>
        </aside>
    </div>
</x-layouts.site>
