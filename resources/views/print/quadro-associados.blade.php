{{--
    Quadro de associados para imprimir (painel → Relatórios → Quadro de associados). Folha A4 limpa, no
    mesmo padrão da lista de presença. Só contagens, sem nomes nem dados pessoais.
--}}
@php($status = $board->byStatus())
@php($fees = $board->fees())
@php($cities = $board->byCity())
@php($without = $board->withoutClass())
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <title>Quadro de associados · {{ $board->date->format('d/m/Y') }} · AORE/RN</title>
    <meta name="robots" content="noindex">
    @vite(['resources/css/app.css'])
    <style>
        @page { size: A4; margin: 13mm 14mm 14mm; }
        html, body { background: #fff; }
        body { font-family: var(--font-sans); color: var(--color-olive-950); font-size: 10pt; }
        .sheet { max-width: 190mm; margin: 0 auto; padding: 8mm 0; }
        .head { border-bottom: 1.5px solid var(--color-olive-950); padding-bottom: 10px; }
        .mark { font-family: var(--font-stencil); font-weight: 400; font-synthesis: none; font-size: 14pt; letter-spacing: .06em; color: var(--color-olive-800); }
        .title { font-family: var(--font-display); font-weight: 700; font-size: 20pt; letter-spacing: .05em; text-transform: uppercase; line-height: 1.05; margin-top: 6px; }
        .sub { font-family: var(--font-display); font-weight: 600; font-size: 11pt; letter-spacing: .12em; text-transform: uppercase; color: var(--color-gold-700); margin-top: 3px; }
        h2 { font-family: var(--font-mono); font-size: 8.5pt; letter-spacing: .2em; text-transform: uppercase; color: var(--color-gold-700); margin: 6mm 0 2mm; }
        .totals { display: grid; grid-template-columns: repeat(5, 1fr); gap: 3mm; margin-top: 5mm; }
        .totals div { border: 1px solid var(--color-stone-300); padding: 2.5mm 3mm; }
        .totals span { display: block; font-family: var(--font-mono); font-size: 7pt; letter-spacing: .12em; text-transform: uppercase; color: var(--color-stone-500); }
        .totals strong { font-family: var(--font-display); font-size: 18pt; }
        .cols { display: grid; grid-template-columns: 1fr 1fr; gap: 8mm; }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; font-family: var(--font-mono); font-size: 7.5pt; letter-spacing: .12em; text-transform: uppercase; color: var(--color-stone-500); font-weight: 400; border-bottom: 1px solid var(--color-stone-400); padding: 1.5mm; }
        td { border-bottom: 1px solid var(--color-stone-300); padding: 1.3mm 1.5mm; }
        th.r, td.r { text-align: right; font-variant-numeric: tabular-nums; }
        tfoot td { font-weight: 600; border-top: 1px solid var(--color-olive-950); }
        tr { break-inside: avoid; }
        .muted { color: var(--color-stone-500); }
        .note { font-size: 8pt; color: var(--color-stone-500); margin-top: 1.5mm; }
        section { break-inside: avoid; }
        .foot { margin-top: 6mm; border-top: 1px solid var(--color-stone-300); padding-top: 2mm; font-family: var(--font-mono); font-size: 7pt; letter-spacing: .1em; text-transform: uppercase; color: var(--color-stone-500); display: flex; justify-content: space-between; }
        .print-btn { position: fixed; top: 12px; right: 12px; }
        @media print { .print-btn { display: none; } .sheet { padding: 0; } }
    </style>
</head>
<body>
    <button type="button" class="print-btn btn-gold px-4 py-2 text-sm" onclick="window.print()">Imprimir</button>
    <div class="sheet">
        <div class="head">
            <p class="mark">AORE/RN</p>
            <p class="title">Quadro de associados</p>
            <p class="sub">Posição em {{ $board->date->translatedFormat('d \d\e F \d\e Y') }}</p>
        </div>

        <div class="totals">
            <div><span>Ativos</span><strong>{{ $board->activeCount() }}</strong></div>
            <div><span>Com voto</span><strong>{{ $fees['voters'] }}</strong></div>
            <div><span>Licenciados</span><strong>{{ $status['licenciado']['count'] }}</strong></div>
            <div><span>Desligados</span><strong>{{ $status['desligado']['count'] }}</strong></div>
            <div><span>Falecidos</span><strong>{{ $status['falecido']['count'] }}</strong></div>
        </div>

        <section>
            <h2>Por categoria e situação</h2>
            <table>
                <thead><tr><th>Categoria</th>@foreach ($status as $s)<th class="r">{{ $s['label'] }}</th>@endforeach<th class="r">Total</th></tr></thead>
                <tbody>
                    @foreach ($board->byCategory() as $row)
                        <tr><td>{{ $row['label'] }}@if ($row['legacy']) <span class="muted">(fora do Estatuto)</span>@endif</td>@foreach ($row['counts'] as $count)<td class="r">{{ $count }}</td>@endforeach<td class="r"><strong>{{ $row['total'] }}</strong></td></tr>
                    @endforeach
                </tbody>
                <tfoot><tr><td>Total</td>@foreach ($status as $s)<td class="r">{{ $s['count'] }}</td>@endforeach<td class="r">{{ $board->total() }}</td></tr></tfoot>
            </table>
        </section>

        <div class="cols">
            <section>
                <h2>Anuidade dos ativos</h2>
                <table>
                    <tbody>
                        @foreach ($fees['standing'] as $item)
                            <tr><td>Obrigatória · {{ $item['label'] }}</td><td class="r">{{ $item['count'] }}</td></tr>
                        @endforeach
                        <tr><td>Facultativa (fundadores e honorários)</td><td class="r">{{ $fees['facultativa'] }}</td></tr>
                        <tr><td>Isentos (alunos)</td><td class="r">{{ $fees['isenta'] }}</td></tr>
                    </tbody>
                </table>
                <p class="note">A cobrança começa em {{ \App\Support\FeeSituation::startYear() }}.</p>
            </section>
            <section>
                <h2>Ativos por cidade</h2>
                <table>
                    <tbody>
                        @foreach ($cities['cities'] as $city)
                            <tr><td>{{ $city['label'] }}</td><td class="r">{{ $city['count'] }}</td></tr>
                        @endforeach
                        @if ($cities['others'])<tr><td>Outras cidades</td><td class="r">{{ $cities['others'] }}</td></tr>@endif
                        @if ($cities['unknown'])<tr><td class="muted">Sem cidade na ficha</td><td class="r muted">{{ $cities['unknown'] }}</td></tr>@endif
                    </tbody>
                </table>
            </section>
        </div>

        <div class="cols">
            <section>
                <h2>Ativos por turma</h2>
                <table>
                    <tbody>
                        @foreach ($board->byClass() as $row)
                            <tr><td>{{ $row['year'] }}@if ($row['name']) <span class="muted">· {{ $row['name'] }}</span>@endif</td><td class="r">{{ $row['count'] }}</td></tr>
                        @endforeach
                        @if ($without['missing'])<tr><td class="muted">Sem Ano do NPOR</td><td class="r muted">{{ $without['missing'] }}</td></tr>@endif
                        @if ($without['no_class'])<tr><td class="muted">Honorários e beneméritos</td><td class="r muted">{{ $without['no_class'] }}</td></tr>@endif
                    </tbody>
                </table>
            </section>
            <section>
                <h2>Entradas e saídas por ano</h2>
                <table>
                    <thead><tr><th>Ano</th><th class="r">Entradas</th><th class="r">Desligados</th><th class="r">Falecidos</th></tr></thead>
                    <tbody>
                        @foreach ($board->movement() as $row)
                            <tr><td>{{ $row['year'] }}</td><td class="r">{{ $row['joined'] }}</td><td class="r">{{ $row['left'] }}</td><td class="r">{{ $row['deceased'] }}</td></tr>
                        @endforeach
                    </tbody>
                </table>
                @if ($n = $board->withoutJoinDate())<p class="note">{{ $n }} {{ $n === 1 ? 'cadastro sem' : 'cadastros sem' }} data de admissão.</p>@endif
            </section>
        </div>

        <div class="foot">
            <span>Associação dos Oficiais da Reserva do Exército do Rio Grande do Norte</span>
            <span>Gerado em {{ now()->format('d/m/Y H:i') }}</span>
        </div>
    </div>
</body>
</html>
