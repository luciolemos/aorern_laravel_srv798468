{{--
    Aniversariantes do mês, "Minha turma" e o link do carômetro: só para associados ativos e logados.
    Entra nas listas só quem aceitou aparecer; do aniversário, só dia e mês.
--}}
@php
    $month = now()->translatedFormat('F');
    $since = $member->share_with_members_at?->format('d/m/Y');
@endphp
<section class="card p-6 sm:p-8" aria-label="Aniversariantes e minha turma">
    <div class="grid gap-8 md:grid-cols-2">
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

    <p @class([
        'mt-8 rounded-lg p-4 text-sm',
        'border border-gold-500/60 bg-gold-300/15 text-stone-700' => ! $member->share_with_members,
        'border border-stone-200 bg-stone-50 text-stone-600' => $member->share_with_members,
    ])>
        @if ($member->share_with_members)
            Você aparece para os outros associados nestas listas e no carômetro{{ $since ? ', desde '.$since : '' }}.
        @else
            <strong>Você não aparece nestas listas nem no carômetro.</strong>
        @endif
        <a href="{{ route('member.account') }}" class="font-semibold text-olive-700 underline">Mudar em Senha e privacidade</a>.
    </p>
</section>
