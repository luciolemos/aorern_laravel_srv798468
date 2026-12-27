{{-- Estilo comum das fichas cadastrais em branco (efetivo e honorário). --}}
    <style>
        @page { size: A4; margin: 9mm 13mm 8mm; }
        html, body { background: #fff; }
        body { font-family: var(--font-sans); color: var(--color-olive-950); font-size: 9pt; }
        .sheet { max-width: 184mm; margin: 0 auto; padding: 8mm 0; }
        .head { display: flex; gap: 6mm; align-items: flex-start; border-bottom: 1.5px solid var(--color-olive-950); padding-bottom: 3mm; }
        .head-text { flex: 1; }
        .mark { font-family: var(--font-stencil); font-weight: 400; font-synthesis: none; font-size: 14pt; letter-spacing: .06em; color: var(--color-olive-800); }
        .full { font-family: var(--font-display); font-size: 7.5pt; letter-spacing: .1em; text-transform: uppercase; color: var(--color-stone-600); }
        .title { font-family: var(--font-display); font-weight: 700; font-size: 19pt; letter-spacing: .05em; text-transform: uppercase; line-height: 1.05; margin-top: 4mm; }
        .sub { font-family: var(--font-display); font-weight: 600; font-size: 9.5pt; letter-spacing: .12em; text-transform: uppercase; color: var(--color-gold-700); margin-top: 1mm; }
        .photo { width: 30mm; height: 40mm; border: 1px dashed var(--color-stone-400); display: flex; align-items: center; justify-content: center; text-align: center;
            font-family: var(--font-mono); font-size: 7pt; letter-spacing: .12em; text-transform: uppercase; color: var(--color-stone-500); flex-shrink: 0; }
        h2 { font-family: var(--font-mono); font-size: 8pt; letter-spacing: .2em; text-transform: uppercase; color: var(--color-gold-700); margin: 3.2mm 0 .4mm; }
        .row { display: grid; gap: 0 4mm; }
        .f { padding-top: 1.2mm; }
        .f label { display: block; font-family: var(--font-mono); font-size: 6.5pt; letter-spacing: .12em; text-transform: uppercase; color: var(--color-stone-500); }
        .f .line { border-bottom: 1px solid var(--color-stone-400); height: 5.3mm; }
        .f .line.date::after { content: "/\2003\2003\2003/"; display: block; padding: 1.4mm 0 0 7mm; color: var(--color-stone-400); white-space: pre; }
        .checks { display: flex; flex-wrap: wrap; gap: 1.2mm 6mm; padding-top: 1.6mm; }
        .check { display: inline-flex; gap: 2mm; align-items: flex-start; }
        .box { width: 3.4mm; height: 3.4mm; border: 1px solid var(--color-olive-950); flex-shrink: 0; margin-top: .3mm; }
        .note { font-size: 8pt; color: var(--color-stone-600); line-height: 1.4; margin-top: 1.5mm; }
        .sign { display: grid; grid-template-columns: 1fr 1.4fr; gap: 8mm; margin-top: 8mm; }
        .sign div { border-top: 1px solid var(--color-olive-950); padding-top: 1mm; font-family: var(--font-mono); font-size: 6.5pt; letter-spacing: .12em; text-transform: uppercase; color: var(--color-stone-500); text-align: center; }
        .office { margin-top: 3mm; border: 1px solid var(--color-stone-400); padding: 1mm 3mm 3mm; }
        .office h2 { margin-top: 1.5mm; color: var(--color-stone-600); }
        .foot { margin-top: 2.5mm; border-top: 1px solid var(--color-stone-300); padding-top: 1.5mm; font-family: var(--font-mono); font-size: 6.5pt; letter-spacing: .1em; text-transform: uppercase; color: var(--color-stone-500); display: flex; justify-content: space-between; }
        .print-btn { position: fixed; top: 12px; right: 12px; }
        @media print { .print-btn { display: none; } .sheet { padding: 0; } }
    </style>
