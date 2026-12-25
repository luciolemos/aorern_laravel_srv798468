{{--
    Turmas do NPOR para imprimir (painel → Relatórios → Turmas). Folha A4 limpa, no padrão das outras folhas do
    painel. Só contagens, sem nomes.
--}}
@php($statuses = \App\Support\ClassesReport::statuses())
@php($totals = $report->totals())
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <title>Turmas do NPOR · AORE/RN</title>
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
        table { width: 100%; border-collapse: collapse; margin-top: 6mm; }
        th { text-align: left; font-family: var(--font-mono); font-size: 7.5pt; letter-spacing: .12em; text-transform: uppercase; color: var(--color-stone-500); font-weight: 400; border-bottom: 1px solid var(--color-stone-400); padding: 2mm 1.5mm; }
        td { border-bottom: 1px solid var(--color-stone-300); padding: 1.8mm 1.5mm; }
        th.r, td.r { text-align: right; font-variant-numeric: tabular-nums; }
        td.yr { font-family: var(--font-display); font-weight: 700; font-size: 11.5pt; width: 16mm; }
        tfoot td { font-weight: 600; border-top: 1px solid var(--color-olive-950); }
        tr { break-inside: avoid; }
        .muted { color: var(--color-stone-500); }
        .note { font-size: 8pt; color: var(--color-stone-500); margin-top: 2mm; }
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
            <p class="title">Turmas do NPOR</p>
            <p class="sub">Associados por turma · {{ now()->translatedFormat('d \d\e F \d\e Y') }}</p>
        </div>

        <table>
            <thead>
                <tr><th>Ano</th><th>Turma</th>@foreach ($statuses as $label)<th class="r">{{ $label === 'Ativo' ? 'Ativos' : $label.'s' }}</th>@endforeach<th class="r">Total</th></tr>
            </thead>
            <tbody>
                @foreach ($report->rows as $row)
                    <tr>
                        <td class="yr">{{ $row['year'] }}</td>
                        <td>{!! $row['class'] ? e($row['class']->name ?: $row['class']->title()) : '<span class="muted">Sem turma cadastrada</span>' !!}</td>
                        @foreach ($row['counts'] as $status => $count)<td class="r">{!! $status === 'ativo' ? '<strong>'.$count.'</strong>' : $count !!}</td>@endforeach
                        <td class="r">{{ $row['total'] }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr><td colspan="2">Total</td>@foreach ($totals['counts'] as $count)<td class="r">{{ $count }}</td>@endforeach<td class="r">{{ $totals['total'] }}</td></tr>
            </tfoot>
        </table>
        @if ($n = \App\Support\ClassesReport::activeWithoutYear())
            <p class="note">{{ $n }} {{ $n === 1 ? 'associado ativo sem' : 'associados ativos sem' }} Ano do NPOR, fora das turmas (honorários e beneméritos incluídos).</p>
        @endif

        <div class="foot">
            <span>Associação dos Oficiais da Reserva do Exército do Rio Grande do Norte</span>
            <span>Gerado em {{ now()->format('d/m/Y H:i') }}</span>
        </div>
    </div>
</body>
</html>
