{{--
    Anuidade na área do associado (Estatuto, Art. 9 a 11, 18 e 46): situação, como pagar, envio do comprovante
    (a tesouraria confere no painel) e histórico. Só a forma em linha de @php (ver CLAUDE.md).
--}}
@php($fee = $member->annualFee())
@php($situation = $member->feeSituation())
@php($years = $member->payableYears())
@php($payments = $member->annualFeePayments)
@php($pending = $payments->where('status', \App\Enums\FeePaymentStatus::Pendente))
@php($pixKey = config('site.annual_fee.pix_key'))
@php($pixName = config('site.annual_fee.pix_name'))
<section id="anuidade" class="card scroll-mt-28 p-6 sm:p-8">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h2 class="font-display text-xl font-semibold tracking-wide text-olive-900 uppercase">Anuidade</h2>
        @if ($situation)
            <span @class([
                'rounded-full px-3 py-1 font-mono text-xs tracking-wider uppercase',
                'bg-olive-100 text-olive-800' => $situation->standing === \App\Enums\FeeStanding::EmDia,
                'bg-sky-100 text-sky-800' => $situation->standing === \App\Enums\FeeStanding::AVencer,
                'bg-amber-100 text-amber-900' => $situation->standing === \App\Enums\FeeStanding::Suspenso,
                'bg-red-100 text-red-800' => $situation->standing === \App\Enums\FeeStanding::Afastado,
            ])>{{ $situation->standing->getLabel() }}</span>
        @endif
    </div>

    <p class="mt-2 text-sm text-stone-700">
        @if ($situation)
            {{ $situation->summary() }}
            @if (! $situation->standing->inGoodStanding())
                Pelo estatuto, quem não paga até o vencimento fica suspenso (sem votar nem participar das atividades) e, com duas anuidades seguidas em aberto, afastado.
            @endif
        @elseif ($fee === \App\Enums\AnnualFee::Facultativa)
            Para {{ mb_strtolower($member->category->getLabel()) }} a anuidade é facultativa (Estatuto, Art. 9): pague se quiser contribuir.
        @elseif ($fee === \App\Enums\AnnualFee::Isenta)
            Sócio aluno não paga anuidade até a declaração de Aspirante (Estatuto, Art. 10).
        @else
            A anuidade é cobrada dos associados ativos.
        @endif
    </p>
    <p class="mt-1 text-sm text-stone-500">Valor: {{ \App\Enums\AnnualFee::amountText() }}. Vence em 31 de março de cada ano.</p>

    @if ($pending->isNotEmpty())
        <p class="mt-4 rounded-lg bg-amber-50 p-3 text-sm text-amber-900 ring-1 ring-amber-200">
            Comprovante da anuidade de {{ $pending->pluck('year')->unique()->implode(', ') }} aguardando a conferência da tesouraria.
        </p>
    @endif

    @if ($years !== [])
        <div class="mt-6 border-t border-stone-200 pt-5">
            <h3 class="font-display text-lg font-semibold tracking-wide text-olive-900 uppercase">Pagar e enviar o comprovante</h3>
            @if (filled($pixKey))
                <div class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-1 rounded-lg bg-stone-50 p-4 text-sm ring-1 ring-stone-200">
                    <span class="text-stone-500">Chave PIX</span>
                    <span id="chave-pix" class="font-mono font-semibold break-all">{{ $pixKey }}</span>
                    <button type="button" data-copy="#chave-pix" class="cursor-pointer font-mono text-xs tracking-wider text-olive-700 uppercase hover:text-gold-600">Copiar</button>
                    @if (filled($pixName))<span class="w-full text-stone-500">Favorecido: <span class="font-semibold text-stone-700">{{ $pixName }}</span></span>@endif
                </div>
            @else
                <p class="mt-2 text-sm text-stone-600">Para os dados de pagamento, <a href="{{ route('contact') }}" class="text-olive-700 underline">fale com a secretaria</a>.</p>
            @endif

            <form method="post" action="{{ route('member.fee') }}" enctype="multipart/form-data" class="mt-5 grid gap-5 sm:grid-cols-2">
                @csrf
                <x-field name="year" label="Anuidade de" required :options="array_combine($years, $years)" :value="count($years) === 1 ? $years[0] : null" />
                <x-field name="amount" label="Valor pago (R$)" type="number" step="0.01" min="1" required :value="\App\Enums\AnnualFee::amount()" />
                <x-field name="paid_on" label="Data do pagamento" type="date" required :max="today()->toDateString()" />
                <x-field name="method" label="Forma de pagamento" required :options="\App\Enums\FeePaymentMethod::forMembers()" value="pix" />
                <x-field name="receipt" label="Comprovante" type="file" required accept=".pdf,.jpg,.jpeg,.png,.webp" span="sm:col-span-2" hint="PDF ou imagem, até 5 MB. Só a tesouraria vê." />
                <x-field name="notes" label="Observação (opcional)" type="textarea" rows="2" maxlength="1000" span="sm:col-span-2" />
                <div class="sm:col-span-2"><button class="btn-primary">Enviar comprovante</button></div>
            </form>
        </div>
    @endif

    @if ($payments->isNotEmpty())
        <div class="mt-6 border-t border-stone-200 pt-5">
            <h3 class="font-display text-lg font-semibold tracking-wide text-olive-900 uppercase">Histórico</h3>
            <ul class="mt-3 divide-y divide-stone-200 text-sm">
                @foreach ($payments as $payment)
                    <li class="flex flex-wrap items-baseline justify-between gap-x-4 gap-y-1 py-2">
                        <span><span class="font-semibold">{{ $payment->year }}</span> · {{ $payment->amountText() }} · pago em {{ $payment->paid_on->format('d/m/Y') }}</span>
                        <span @class([
                            'font-semibold',
                            'text-olive-700' => $payment->status === \App\Enums\FeePaymentStatus::Confirmado,
                            'text-amber-700' => $payment->status === \App\Enums\FeePaymentStatus::Pendente,
                            'text-red-700' => $payment->status === \App\Enums\FeePaymentStatus::Recusado,
                        ])>{{ $payment->status->getLabel() }}</span>
                        @if ($payment->status === \App\Enums\FeePaymentStatus::Recusado && filled($payment->review_note))
                            <span class="w-full text-xs text-stone-500">Motivo: {{ $payment->review_note }}</span>
                        @endif
                    </li>
                @endforeach
            </ul>
        </div>
    @endif
</section>
