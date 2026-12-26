{{-- Letra de um hino ou canção para imprimir (Hinos e canções → Imprimir a letra). Folha A4 limpa, em duas colunas. --}}
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <title>{{ $song->title }} · AORE/RN</title>
    <meta name="robots" content="noindex">
    @vite(['resources/css/app.css'])
    <style>
        @page { size: A4; margin: 13mm 16mm 14mm; }
        html, body { background: #fff; }
        body { font-family: var(--font-sans); color: var(--color-olive-950); }
        .sheet { max-width: 180mm; margin: 0 auto; padding: 8mm 0; }
        .head { border-bottom: 1.5px solid var(--color-olive-950); padding-bottom: 12px; }
        .mark { font-family: var(--font-stencil); font-weight: 400; font-synthesis: none; font-size: 14pt; letter-spacing: .06em; color: var(--color-olive-800); }
        .title { font-family: var(--font-display); font-weight: 700; font-size: 24pt; letter-spacing: .05em; text-transform: uppercase; line-height: 1.05; margin-top: 8px; }
        .sub { font-family: var(--font-display); font-weight: 600; font-size: 11pt; letter-spacing: .12em; text-transform: uppercase; color: var(--color-gold-700); margin-top: 4px; }
        .lyrics { columns: 2; column-gap: 11mm; margin-top: 7mm; }
        .part { break-inside: avoid; margin-bottom: 4.5mm; }
        .part h2 { font-family: var(--font-mono); font-size: 8.5pt; letter-spacing: .22em; text-transform: uppercase; color: var(--color-gold-700); border-bottom: 1px solid var(--color-sand-200); padding-bottom: 3px; margin-bottom: 5px; }
        .part p { font-size: 10.5pt; line-height: 1.38; }
        .part.chorus { border-left: 2px solid var(--color-gold-500); padding: 2px 0 2px 10px; }
        .part.chorus p { font-weight: 600; }
        .part p.note { font-size: 9pt; font-weight: 400; font-style: italic; color: var(--color-stone-500); }
        .source { margin-top: 2mm; font-size: 8pt; color: var(--color-stone-500); }
        .foot { margin-top: 4mm; border-top: 1px solid var(--color-sand-200); padding-top: 3mm; font-family: var(--font-mono); font-size: 7.5pt; letter-spacing: .14em; text-transform: uppercase; color: var(--color-stone-500); display: flex; justify-content: space-between; }
        .print-btn { position: fixed; top: 12px; right: 12px; }
        @media print { .print-btn { display: none; } .sheet { padding: 0; } }
    </style>
</head>
<body>
    <button type="button" class="print-btn btn-gold px-4 py-2 text-sm" onclick="window.print()">Imprimir</button>
    <div class="sheet">
        <div class="head">
            <p class="mark">AORE/RN</p>
            <p class="title">{{ $song->title }}</p>
            @if ($song->credits())
                <p class="sub">{{ $song->credits() }}</p>
            @endif
        </div>

        <div class="lyrics">
            @foreach ($song->stanzas() as $stanza)
                <section @class(['part', 'chorus' => $stanza['chorus']])>
                    @if ($stanza['title'])
                        <h2>{{ $stanza['title'] }}</h2>
                    @endif
                    @foreach ($stanza['lines'] as $line)
                        <p @class(['note' => str_starts_with($line, '(') && str_ends_with($line, ')')])>{{ $line }}</p>
                    @endforeach
                </section>
            @endforeach
        </div>

        @if ($song->source)
            <p class="source">Fonte da letra: {{ $song->source }}</p>
        @endif
        <div class="foot">
            <span>Associação dos Oficiais da Reserva do Exército do Rio Grande do Norte</span>
            <span>aorern.org</span>
        </div>
    </div>
</body>
</html>
