{{--
    PDF da Canção da AORE/RN (public/docs/hino-aorern.pdf). A letra vem de config/institutional.php,
    a mesma da página do site. Sem selo: só o nome AORE/RN, enquanto a marca não é definida.
    Como gerar de novo: tools/cancao-pdf/README.md.
--}}
@php($page = config('institutional.cancao-aorern'))
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <title>Canção da AORE/RN</title>
    @vite(['resources/css/app.css'])
    <style>
        @page { size: A4; margin: 13mm 16mm 14mm; }
        html, body { background: #fff; }
        body { font-family: var(--font-sans); color: var(--color-olive-950); -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        .head { position: relative; overflow: hidden; border-radius: 4px; background: var(--color-olive-950); color: #fff; padding: 22px 26px 20px; }
        .head .bg-topo { position: absolute; inset: 0; opacity: .7; }
        .head > *:not(.bg-topo) { position: relative; }
        .kick { font-family: var(--font-mono); font-size: 9pt; letter-spacing: .3em; text-transform: uppercase; color: var(--color-gold-400); }
        .mark { font-family: var(--font-stencil); font-size: 15pt; letter-spacing: .06em; }
        .title { font-family: var(--font-display); font-weight: 700; font-size: 26pt; letter-spacing: .06em; text-transform: uppercase; line-height: 1.05; margin-top: 10px; }
        .sub { font-family: var(--font-display); font-weight: 600; font-size: 12pt; letter-spacing: .14em; text-transform: uppercase; color: var(--color-sand-200); margin-top: 4px; }
        .rule { display: flex; align-items: center; margin-top: 12px; }
        .rule i { display: block; height: 2px; width: 70px; background: var(--color-gold-500); }
        .rule b { display: block; width: 7px; height: 7px; background: var(--color-gold-500); transform: rotate(45deg); margin-left: 4px; }
        .meta { display: flex; gap: 18px; margin-top: 14px; font-family: var(--font-mono); font-size: 8.5pt; letter-spacing: .12em; text-transform: uppercase; color: var(--color-sand-300); }
        .lyrics { columns: 2; column-gap: 11mm; margin-top: 7mm; }
        .part { break-inside: avoid; margin-bottom: 4mm; }
        .part h2 { font-family: var(--font-mono); font-size: 8.5pt; letter-spacing: .22em; text-transform: uppercase; color: var(--color-gold-700); border-bottom: 1px solid var(--color-sand-200); padding-bottom: 3px; margin-bottom: 5px; }
        .part p { font-size: 10pt; line-height: 1.36; }
        .part p.gap { height: .45em; }
        .part.chorus { background: var(--color-sand-50); border-left: 3px solid var(--color-gold-500); padding: 6px 10px; }
        .part.chorus p { font-weight: 600; }
        .foot { margin-top: 1mm; border-top: 1px solid var(--color-sand-200); padding-top: 3mm; font-family: var(--font-mono); font-size: 7.5pt; letter-spacing: .14em; text-transform: uppercase; color: var(--color-stone-500); display: flex; justify-content: space-between; }
    </style>
</head>
<body>
    <div class="head">
        <div class="bg-topo"></div>
        <p class="mark">AORE/RN</p>
        <p class="title">Canção da AORE/RN</p>
        <p class="sub">Reserva atenta e forte</p>
        <div class="rule"><i></i><b></b></div>
        <p class="meta">
            @foreach ($page['hero_highlights'] ?? [] as $h)
                <span>{{ $h['label'] }}: {{ $h['value'] }}</span>
            @endforeach
        </p>
    </div>

    <div class="lyrics">
        @foreach ($page['lyrics'] as $part)
            <section @class(['part', 'chorus' => str_starts_with($part['title'], 'Refrão')])>
                <h2>{{ $part['title'] }}</h2>
                @foreach ($part['lines'] as $line)
                    @if ($line === '')
                        <p class="gap"></p>
                    @else
                        <p>{{ $line }}</p>
                    @endif
                @endforeach
            </section>
        @endforeach
    </div>

    <div class="foot">
        <span>Associação dos Oficiais da Reserva do Exército do Rio Grande do Norte</span>
        <span>Natal · RN</span>
    </div>
</body>
</html>
