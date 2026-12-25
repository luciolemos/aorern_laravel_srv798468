{{--
    Lista de presença da assembleia (painel → Relatórios → Lista para assembleia). Folha A4 limpa, sem
    elementos gráficos, como o PDF da canção. Abre numa aba e o navegador imprime ou salva em PDF.
--}}
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <title>Lista de presença · Assembleia de {{ $roll->date->format('d/m/Y') }} · AORE/RN</title>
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
        .meta { margin-top: 8px; font-size: 8.5pt; color: var(--color-stone-600); }
        h2 { font-family: var(--font-mono); font-size: 8.5pt; letter-spacing: .2em; text-transform: uppercase; color: var(--color-gold-700); margin: 7mm 0 2mm; }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; font-family: var(--font-mono); font-size: 7.5pt; letter-spacing: .12em; text-transform: uppercase; color: var(--color-stone-500); font-weight: 400; border-bottom: 1px solid var(--color-stone-400); padding: 2mm 1.5mm; }
        td { border-bottom: 1px solid var(--color-stone-300); padding: 0 1.5mm; height: 9mm; vertical-align: middle; }
        tr { break-inside: avoid; }
        .n { width: 9mm; color: var(--color-stone-500); }
        .reg { width: 26mm; font-family: var(--font-mono); font-size: 8.5pt; }
        .yr { width: 16mm; }
        .sig { width: 62mm; }
        .why { font-size: 8pt; color: var(--color-stone-500); }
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
            <p class="title">Lista de presença</p>
            <p class="sub">{{ $roll->election ? 'Assembleia Geral · Eleição' : 'Assembleia Geral' }} · {{ $roll->date->translatedFormat('d \d\e F \d\e Y') }}</p>
            <p class="meta">{{ $roll->criteria() }} Com direito a voto: <strong>{{ $roll->voters->count() }}</strong>.</p>
        </div>

        <h2>Com direito a voto ({{ $roll->voters->count() }})</h2>
        <table>
            <thead><tr><th class="n">Nº</th><th>Nome</th><th class="reg">Matrícula</th><th class="yr">NPOR</th><th class="sig">Assinatura</th></tr></thead>
            <tbody>
                @forelse ($roll->voters as $i => $member)
                    <tr><td class="n">{{ $i + 1 }}</td><td>{{ $member->name }}</td><td class="reg">{{ $member->registration }}</td><td class="yr">{{ $member->npor_year }}</td><td class="sig"></td></tr>
                @empty
                    <tr><td colspan="5" class="why">Ninguém tem direito a voto nesta data.</td></tr>
                @endforelse
            </tbody>
        </table>

        @if ($roll->others->isNotEmpty())
            <h2>Sem direito a voto ({{ $roll->others->count() }})</h2>
            <table>
                <thead><tr><th class="n">Nº</th><th>Nome</th><th class="reg">Matrícula</th><th class="sig">Assinatura</th></tr></thead>
                <tbody>
                    @foreach ($roll->others as $i => $row)
                        <tr><td class="n">{{ $i + 1 }}</td><td>{{ $row['member']->name }}<br><span class="why">{{ $row['reason'] }}</span></td><td class="reg">{{ $row['member']->registration }}</td><td class="sig"></td></tr>
                    @endforeach
                </tbody>
            </table>
        @endif

        <h2>Outros presentes</h2>
        <table>
            <thead><tr><th class="n">Nº</th><th>Nome</th><th class="sig">Assinatura</th></tr></thead>
            <tbody>
                @for ($i = 1; $i <= 5; $i++)
                    <tr><td class="n">{{ $i }}</td><td></td><td class="sig"></td></tr>
                @endfor
            </tbody>
        </table>

        <div class="foot">
            <span>Associação dos Oficiais da Reserva do Exército do Rio Grande do Norte</span>
            <span>Gerada em {{ now()->format('d/m/Y H:i') }}</span>
        </div>
    </div>
</body>
</html>
