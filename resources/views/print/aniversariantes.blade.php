{{--
    Aniversariantes do mês para imprimir (painel → Relatórios → Aniversariantes). Só quem autorizou aparecer aos
    associados, com dia e mês (nunca o ano). Folha A4 limpa, no padrão das outras folhas do painel.
--}}
@php($list = $birthdays->shared())
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <title>Aniversariantes de {{ $birthdays->monthName() }} · AORE/RN</title>
    <meta name="robots" content="noindex">
    @vite(['resources/css/app.css'])
    <style>
        @page { size: A4; margin: 13mm 14mm 14mm; }
        html, body { background: #fff; }
        body { font-family: var(--font-sans); color: var(--color-olive-950); font-size: 11pt; }
        .sheet { max-width: 190mm; margin: 0 auto; padding: 8mm 0; }
        .head { border-bottom: 1.5px solid var(--color-olive-950); padding-bottom: 10px; }
        .mark { font-family: var(--font-stencil); font-weight: 400; font-synthesis: none; font-size: 14pt; letter-spacing: .06em; color: var(--color-olive-800); }
        .title { font-family: var(--font-display); font-weight: 700; font-size: 22pt; letter-spacing: .05em; text-transform: uppercase; line-height: 1.05; margin-top: 6px; }
        .sub { font-family: var(--font-display); font-weight: 600; font-size: 11pt; letter-spacing: .12em; text-transform: uppercase; color: var(--color-gold-700); margin-top: 3px; }
        table { width: 100%; border-collapse: collapse; margin-top: 6mm; }
        th { text-align: left; font-family: var(--font-mono); font-size: 7.5pt; letter-spacing: .12em; text-transform: uppercase; color: var(--color-stone-500); font-weight: 400; border-bottom: 1px solid var(--color-stone-400); padding: 2mm 1.5mm; }
        td { border-bottom: 1px solid var(--color-stone-300); padding: 2.4mm 1.5mm; }
        tr { break-inside: avoid; }
        th.day { width: 18mm; }
        td.day { width: 18mm; font-family: var(--font-display); font-weight: 700; font-size: 13pt; }
        .yr { width: 30mm; color: var(--color-stone-600); }
        .muted { color: var(--color-stone-500); }
        .empty { margin-top: 8mm; color: var(--color-stone-500); }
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
            <p class="title">Aniversariantes de {{ $birthdays->monthName() }}</p>
            <p class="sub">Parabéns aos associados</p>
        </div>

        @if ($list->isEmpty())
            <p class="empty">Nenhum aniversariante em {{ $birthdays->monthName() }} entre os associados que autorizaram aparecer.</p>
        @else
            <table>
                <thead><tr><th class="day">Dia</th><th>Associado</th><th class="yr">Turma</th></tr></thead>
                <tbody>
                    @foreach ($list as $member)
                        <tr>
                            <td class="day">{{ $member->birth_date->format('d/m') }}</td>
                            <td>{{ $member->displayName() }}@if ($member->displayName() !== $member->name) <span class="muted">· {{ $member->name }}</span>@endif</td>
                            <td class="yr">{{ $member->npor_year ? 'Turma '.$member->npor_year : '' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif

        <div class="foot">
            <span>Associação dos Oficiais da Reserva do Exército do Rio Grande do Norte</span>
            <span>Só associados que autorizaram aparecer</span>
        </div>
    </div>
</body>
</html>
