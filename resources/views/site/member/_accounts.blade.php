{{--
    Prestação de contas na área do associado (associados ativos): resumo das anuidades do ano escolhido, só com
    números agregados (nunca nomes, LGPD), e os documentos das pastas de prestação de contas. Só @php em linha.
--}}
@php($r = $accounts)
<section id="prestacao-de-contas" class="card scroll-mt-28 p-6 sm:p-8">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h2 class="font-display text-xl font-semibold tracking-wide text-olive-900 uppercase">Prestação de contas</h2>
        <nav class="flex flex-wrap gap-1" aria-label="Ano da anuidade">
            @foreach (\App\Support\FeeReport::years() as $option)
                <a href="{{ route('member.area', ['contas' => $option]) }}#prestacao-de-contas"
                    @if ($option === $r->year) aria-current="true" @endif
                    @class([
                        'rounded-md px-3 py-1 font-mono text-xs tracking-wider',
                        'bg-olive-700 text-white' => $option === $r->year,
                        'text-olive-700 ring-1 ring-stone-300 hover:bg-stone-100' => $option !== $r->year,
                    ])>{{ $option }}</a>
            @endforeach
        </nav>
    </div>

    <p class="mt-1 text-sm text-stone-600">Anuidades de {{ $r->year }}. Só pagamentos confirmados pela tesouraria; posição em {{ now()->format('d/m/Y') }}.</p>

    <dl class="mt-5 grid gap-3 sm:grid-cols-3">
        <div class="rounded-lg bg-stone-50 p-4 ring-1 ring-stone-200">
            <dt class="font-display text-xs font-semibold tracking-[0.12em] text-olive-900 uppercase">Arrecadado</dt>
            <dd class="mt-1 text-2xl font-semibold text-stone-900">{{ \App\Support\FeeReport::money($r->total()) }}</dd>
        </div>
        <div class="rounded-lg bg-stone-50 p-4 ring-1 ring-stone-200">
            <dt class="font-display text-xs font-semibold tracking-[0.12em] text-olive-900 uppercase">Adimplência</dt>
            <dd class="mt-1 text-2xl font-semibold text-stone-900">{{ $r->rate() === null ? '—' : $r->rate().'%' }}</dd>
        </div>
        <div class="rounded-lg bg-stone-50 p-4 ring-1 ring-stone-200">
            <dt class="font-display text-xs font-semibold tracking-[0.12em] text-olive-900 uppercase">Em dia</dt>
            <dd class="mt-1 text-2xl font-semibold text-stone-900">{{ $r->paidOwing() }} <span class="text-base font-normal text-stone-500">de {{ $r->owing->count() }}</span></dd>
        </div>
    </dl>
    <p class="mt-2 text-xs text-stone-500">
        Adimplência entre os associados ativos com anuidade obrigatória.
        @if ($r->voluntary()->isNotEmpty())
            O arrecadado inclui {{ \App\Support\FeeReport::money((float) $r->voluntary()->sum('amount')) }} em contribuições facultativas.
        @endif
        @if (now()->year < \App\Support\FeeSituation::startYear())
            A cobrança pelo site começa com a anuidade de {{ \App\Support\FeeSituation::startYear() }}.
        @endif
    </p>

    <div class="mt-6 border-t border-stone-200 pt-5">
        <h3 class="font-display text-lg font-semibold tracking-wide text-olive-900 uppercase">Relatórios da tesouraria</h3>
        @if ($accountsDocuments->isEmpty())
            <p class="mt-2 text-sm text-stone-600">Os balancetes, os relatórios da tesouraria e o parecer do Conselho Fiscal aparecem aqui quando forem publicados.</p>
        @else
            <ul class="mt-3 divide-y divide-stone-200 text-sm">
                @foreach ($accountsDocuments as $document)
                    <li class="flex flex-wrap items-baseline justify-between gap-x-4 gap-y-1 py-2">
                        @if ($document->url())
                            <a href="{{ $document->url() }}" target="_blank" rel="noopener" class="font-semibold text-olive-700 hover:underline">{{ $document->title }}</a>
                        @else
                            <span class="font-semibold">{{ $document->title }}</span>
                        @endif
                        <span class="font-mono text-xs text-stone-500">{{ $document->published_on?->format('d/m/Y') }}</span>
                    </li>
                @endforeach
            </ul>
            @if ($documents->isNotEmpty())
                <a href="#documentos" class="mt-3 inline-block text-sm text-olive-700 underline">Ver todos os documentos dos associados</a>
            @endif
        @endif
    </div>
</section>
