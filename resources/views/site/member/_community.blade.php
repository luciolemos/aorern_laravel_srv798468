{{--
    Aniversariantes do mês, "Minha turma" e o link do carômetro: só para associados ativos e logados.
    Entra nas listas só quem aceitou aparecer; do aniversário, só dia e mês.
--}}
@php
    $month = now()->translatedFormat('F');
    $since = $member->share_with_members_at?->format('d/m/Y');
@endphp
<section class="card p-6 sm:p-8" aria-labelledby="comunidade">
    <p class="kicker">// Entre associados</p>
    <div class="flex flex-wrap items-end justify-between gap-3">
        <h2 id="comunidade" class="font-display text-xl font-semibold tracking-wide text-olive-900 uppercase">Aniversariantes e minha turma</h2>
        <a href="{{ route('member.roster') }}" class="btn-outline">@svg('heroicon-o-user-group', 'size-4') Ver o carômetro</a>
    </div>

    <div class="mt-6 grid gap-8 md:grid-cols-2">
        <div>
            <h3 class="font-display text-sm font-semibold tracking-[0.18em] text-olive-800 uppercase">Aniversariantes de {{ $month }}</h3>
            @if ($birthdays->isEmpty())
                <p class="mt-3 text-sm text-stone-500">Nenhum aniversariante em {{ $month }} entre os associados que aparecem aqui.</p>
            @else
                <ul class="mt-3 divide-y divide-stone-200">
                    @foreach ($birthdays as $b)
                        @php($today = $b->isBirthday())
                        <li @class(['flex items-center gap-3 py-2.5', '-mx-2 rounded-lg bg-gold-300/15 px-2' => $today])>
                            <x-member-avatar :member="$b" />
                            <span class="min-w-0 flex-1">
                                <span class="block truncate font-semibold text-stone-800">{{ $b->displayName() }}@if ($b->id === $member->id) <span class="font-normal text-stone-500">(você)</span>@endif</span>
                                @php($details = collect([$b->npor_year ? 'NPOR '.$b->npor_year : null, $b->military_number ? 'Nº '.$b->military_number : null, $b->branch])->filter())
                                @if ($details->isNotEmpty())<span class="block truncate text-xs text-stone-500">{{ $details->implode(' · ') }}</span>@endif
                            </span>
                            @if ($today)
                                <span class="rounded bg-gold-500 px-2 py-0.5 font-mono text-xs font-bold tracking-widest text-olive-950">HOJE</span>
                            @endif
                            <span class="font-mono text-sm tracking-wider text-stone-600">{{ $b->birth_date->format('d/m') }}</span>
                            @include('site.member._whatsapp-link', [
                                'url' => $b->id === $member->id ? null : $b->whatsappForMembers('Feliz aniversário, '.$b->displayName().'! Um abraço da turma da AORE/RN.'),
                                'title' => 'Dar os parabéns a '.$b->displayName().' no WhatsApp',
                            ])
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        <div>
            <h3 class="font-display text-sm font-semibold tracking-[0.18em] text-olive-800 uppercase">Minha turma{{ $member->npor_year ? ' · NPOR '.$member->npor_year : '' }}</h3>
            @if (blank($member->npor_year))
                <p class="mt-3 text-sm text-stone-500">Seu cadastro está sem o ano do NPOR. <a href="{{ route('contact') }}" class="text-olive-700 underline">Fale com a secretaria</a>.</p>
            @elseif ($classmates->isEmpty())
                <p class="mt-3 text-sm text-stone-500">Nenhum colega da turma de {{ $member->npor_year }} aparece aqui ainda. Convide quem se formou com você a <a href="{{ route('membership.create') }}" class="text-olive-700 underline">se filiar</a>.</p>
            @else
                <ul class="mt-3 divide-y divide-stone-200">
                    @foreach ($classmates as $c)
                        <li class="flex items-center gap-3 py-2.5">
                            <x-member-avatar :member="$c" />
                            <span class="min-w-0 flex-1">
                                <span class="block truncate font-semibold text-stone-800">{{ $c->displayName() }}</span>
                                @if ($c->branch)<span class="block truncate text-xs text-stone-500">{{ $c->branch }}</span>@endif
                            </span>
                            @if ($c->military_number)<span class="font-mono text-sm tracking-wider text-stone-600">Nº {{ $c->military_number }}</span>@endif
                            @include('site.member._whatsapp-link', [
                                'url' => $c->whatsappForMembers('Olá, '.$c->displayName().'!'),
                                'title' => 'Chamar '.$c->displayName().' no WhatsApp',
                            ])
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>

    <form method="post" action="{{ route('member.privacy') }}" @class([
        'mt-8 rounded-lg p-4 text-sm sm:flex sm:items-center sm:gap-4',
        'border border-gold-500/60 bg-gold-300/15' => ! $member->share_with_members,
        'border border-stone-200 bg-stone-50' => $member->share_with_members,
    ])>
        @csrf @method('put')
        @if ($member->share_with_members)
            <input type="hidden" name="share_with_members" value="0">
            <p class="flex-1 text-stone-600">Você aparece para os outros associados, nestas listas e no carômetro{{ $since ? ', desde '.$since : '' }}: foto, posto e nome de guerra, arma, ano do NPOR e número de aluno e o dia e mês do aniversário (nunca o ano).</p>
            <button class="btn-outline mt-3 shrink-0 sm:mt-0">Deixar de aparecer</button>
        @else
            <input type="hidden" name="share_with_members" value="1">
            <p class="flex-1 text-stone-700"><strong>Você não aparece nestas listas nem no carômetro.</strong> Ao ativar, os outros associados logados veem sua foto, posto e nome de guerra, arma, ano do NPOR e número de aluno e o dia e mês do seu aniversário (nunca o ano). Nada disso fica público no site, e você pode desligar quando quiser.</p>
            <button class="btn-primary mt-3 shrink-0 sm:mt-0">Aparecer para os associados</button>
        @endif
    </form>
    @if ($member->share_with_members)
        <form method="post" action="{{ route('member.privacy') }}" class="mt-3 rounded-lg border border-stone-200 bg-stone-50 p-4 text-sm sm:flex sm:items-center sm:gap-4">
            @csrf @method('put')
            @if ($member->share_phone_with_members)
                <input type="hidden" name="share_phone_with_members" value="0">
                <p class="flex-1 text-stone-600">@svg('rede-whatsapp', 'mr-1 inline size-4 align-[-2px] text-[#1f9d55]') Seu WhatsApp aparece nas listas{{ $member->share_phone_with_members_at ? ' desde '.$member->share_phone_with_members_at->format('d/m/Y') : '' }}: os associados podem chamar você ou dar os parabéns no aniversário.</p>
                <button class="btn-outline mt-3 shrink-0 sm:mt-0">Ocultar meu WhatsApp</button>
            @else
                <input type="hidden" name="share_phone_with_members" value="1">
                <p class="flex-1 text-stone-700">@svg('rede-whatsapp', 'mr-1 inline size-4 align-[-2px] text-[#1f9d55]') <strong>Seu WhatsApp não aparece.</strong> Ao mostrar, os associados logados veem um botão para chamar você no WhatsApp (e, por ele, ficam sabendo o número do seu celular).@if (blank($member->phone)) Cadastre o celular em Plano de chamada.@endif</p>
                <button class="btn-primary mt-3 shrink-0 sm:mt-0">Mostrar meu WhatsApp</button>
            @endif
        </form>
    @endif
</section>
