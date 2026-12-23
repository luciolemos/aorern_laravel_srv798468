{{--
    Início do painel do associado: avisos que pedem ação (anuidade, comprovante, carteirinha), resumo em cartões e
    aniversariantes de hoje. O resto fica nas páginas do menu (App\Support\MemberNav). Só @php em linha.
--}}
@php($situation = $member?->feeSituation())
@php($payments = $member?->annualFeePayments ?? collect())
@php($latestPayment = $payments->sortByDesc('id')->first())
@php($card = $member?->activeCard ?? $member?->latestCard)
<x-layouts.member title="Início" current="home">
    @if ($member?->isBirthday())
        <div class="relative overflow-hidden rounded-xl bg-olive-950 p-6 text-white ring-1 ring-gold-500/40 sm:p-8">
            <div class="bg-topo absolute inset-0 opacity-60"></div>
            <div class="relative flex items-center gap-4">
                @svg('heroicon-o-cake', 'size-10 shrink-0 text-gold-400')
                <div>
                    <p class="font-mono text-xs tracking-[0.3em] text-gold-400 uppercase">{{ now()->format('d/m') }} · Hoje</p>
                    <p class="mt-1 font-display text-2xl font-bold tracking-wide uppercase">Feliz aniversário, {{ $member->displayName() }}!</p>
                    <p class="mt-1 text-sm text-sand-200">A AORE/RN deseja saúde, paz e muitas conquistas.</p>
                </div>
            </div>
        </div>
    @endif

    @if (! $member)
        <div class="card p-6 text-stone-600">Sua conta ainda não está ligada a um cadastro de associado. <a href="{{ route('contact') }}" class="font-semibold text-olive-700 underline">Fale com a secretaria</a>.</div>
    @else
        {{-- Avisos: o que precisa de ação agora. --}}
        <div class="space-y-3" aria-label="Avisos">
            @if ($situation && ! $situation->standing->inGoodStanding())
                <x-member-alert tone="danger" :href="route('member.fee')" action="Pagar a anuidade">{{ $situation->summary() }} Enquanto isso, você fica {{ mb_strtolower($situation->standing->getLabel()) }} e a carteirinha aparece como suspensa.</x-member-alert>
            @elseif ($situation?->nextDue() && today()->diffInDays($situation->nextDue(), false) <= 30)
                <x-member-alert tone="warning" :href="route('member.fee')" action="Pagar a anuidade">{{ $situation->summary() }}</x-member-alert>
            @endif
            @if ($latestPayment?->status === \App\Enums\FeePaymentStatus::Recusado)
                <x-member-alert tone="danger" :href="route('member.fee')" action="Enviar outro comprovante">A tesouraria não confirmou o comprovante da anuidade de {{ $latestPayment->year }}: {{ $latestPayment->review_note }}</x-member-alert>
            @elseif ($payments->contains('status', \App\Enums\FeePaymentStatus::Pendente))
                <x-member-alert tone="info">Seu comprovante de anuidade está com a tesouraria para conferência. Você recebe a resposta por e-mail.</x-member-alert>
            @endif
            @if ($cardAlert)
                <x-member-alert :tone="$cardAlert['tone']" :href="route('contact')" action="Falar com a secretaria">{{ $cardAlert['text'] }}</x-member-alert>
            @endif
        </div>

        {{-- Resumo --}}
        <div class="grid gap-4 sm:grid-cols-3">
@if ($active || $payments->isNotEmpty())
                        <a href="{{ route('member.fee') }}" class="card group block p-5 transition hover:ring-gold-500/60">
                <p class="font-display text-xs font-semibold tracking-[0.12em] text-olive-900 uppercase">Anuidade</p>
                <p class="mt-2 text-xl font-semibold text-stone-900">{{ $situation?->standing->getLabel() ?? $member->annualFee()->getLabel() }}</p>
                <p class="mt-1 text-sm text-stone-500">
                    @if ($situation?->nextDue()) Vence em {{ $situation->nextDue()->format('d/m/Y') }}
                    @elseif ($situation) {{ $situation->summary() }}
                    @else {{ $member->annualFee()->description() }}
                    @endif
                </p>
            </a>
            @endif
            <a href="{{ route('member.card') }}" class="card group block p-5 transition hover:ring-gold-500/60">
                <p class="font-display text-xs font-semibold tracking-[0.12em] text-olive-900 uppercase">Carteirinha</p>
                <p class="mt-2 text-xl font-semibold text-stone-900">{{ $card ? $card->effectiveStatus()->getLabel() : 'Não emitida' }}</p>
                <p class="mt-1 text-sm text-stone-500">{{ $card ? 'Nº '.$card->code.($card->valid_until ? ' · até '.$card->valid_until->format('d/m/Y') : '') : 'A secretaria emite após a conferência do cadastro.' }}</p>
            </a>
            @if ($active)
                <a href="{{ route('member.classmates') }}" class="card group block p-5 transition hover:ring-gold-500/60">
                    <p class="font-display text-xs font-semibold tracking-[0.12em] text-olive-900 uppercase">Minha turma</p>
                    <p class="mt-2 text-xl font-semibold text-stone-900">{{ $member->npor_year ? 'NPOR '.$member->npor_year : 'Sem ano do NPOR' }}</p>
                    <p class="mt-1 text-sm text-stone-500">{{ $classmatesCount === 0 ? 'Nenhum colega aparece ainda' : $classmatesCount.' '.($classmatesCount === 1 ? 'colega associado' : 'colegas associados') }}</p>
                </a>
            @else
                <a href="{{ route('member.profile') }}" class="card group block p-5 transition hover:ring-gold-500/60">
                    <p class="font-display text-xs font-semibold tracking-[0.12em] text-olive-900 uppercase">Situação</p>
                    <p class="mt-2 text-xl font-semibold text-stone-900">{{ $member->status->getLabel() }}</p>
                    <p class="mt-1 text-sm text-stone-500">{{ $member->status_since ? 'Desde '.$member->status_since->format('d/m/Y') : 'Ver meus dados' }}</p>
                </a>
            @endif
        </div>

        @if ($birthdaysToday->isNotEmpty())
            <section class="card p-6">
                <h2 class="font-display text-sm font-semibold tracking-[0.18em] text-olive-800 uppercase">Aniversariantes de hoje</h2>
                <ul class="mt-3 divide-y divide-stone-200">
                    @foreach ($birthdaysToday as $b)
                        <li class="flex items-center gap-3 py-2.5">
                            <x-member-avatar :member="$b" />
                            <span class="min-w-0 flex-1 truncate font-semibold text-stone-800">{{ $b->displayName() }}</span>
                            @include('site.member._whatsapp-link', [
                                'url' => $b->whatsappForMembers('Feliz aniversário, '.$b->displayName().'! Um abraço da turma da AORE/RN.'),
                                'title' => 'Dar os parabéns a '.$b->displayName().' no WhatsApp',
                            ])
                        </li>
                    @endforeach
                </ul>
                <a href="{{ route('member.classmates') }}" class="mt-3 inline-block text-sm text-olive-700 underline">Ver os aniversariantes do mês</a>
            </section>
        @endif

        @if ($active)
            <section class="card p-6 text-sm">
                <h2 class="font-display text-sm font-semibold tracking-[0.18em] text-olive-800 uppercase">No site</h2>
                <ul class="mt-3 grid gap-2 sm:grid-cols-3">
                    <li><a class="text-olive-700 hover:underline" href="{{ route('news.index') }}">Notícias</a></li>
                    <li><a class="text-olive-700 hover:underline" href="{{ route('board') }}">Diretoria</a></li>
                    <li><a class="text-olive-700 hover:underline" href="{{ route('institutional.documents') }}">Documentos oficiais</a></li>
                    @if (\App\Support\InstitutionalMenu::hasStatute())
                        <li><a class="text-olive-700 hover:underline" href="{{ route('institutional.statute') }}">Estatuto Social</a></li>
                    @endif
                </ul>
            </section>
        @endif
    @endif

    {{-- Endereços antigos da página única (/associado#anuidade, nos e-mails já enviados) levam à página nova. --}}
    <script>
        (() => {
            const pages = { '#anuidade': @json(route('member.fee')), '#prestacao-de-contas': @json(route('member.accounts')), '#documentos': @json(route('member.documents')) };
            if (pages[location.hash]) location.replace(pages[location.hash]);
        })();
    </script>
</x-layouts.member>
