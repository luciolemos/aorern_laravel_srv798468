{{--
    Lista nominal para imprimir (painel → Relatórios → Lista nominal). A4 deitado, com dados pessoais completos:
    só gerentes e administradores, e cada impressão fica no histórico de atividades.
--}}
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <title>Lista nominal de associados · AORE/RN</title>
    <meta name="robots" content="noindex">
    @vite(['resources/css/app.css'])
    <style>
        @page { size: A4 landscape; margin: 10mm 10mm 12mm; }
        html, body { background: #fff; }
        body { font-family: var(--font-sans); color: var(--color-olive-950); font-size: 8pt; }
        .sheet { max-width: 277mm; margin: 0 auto; padding: 6mm 0; }
        .head { border-bottom: 1.5px solid var(--color-olive-950); padding-bottom: 8px; display: flex; justify-content: space-between; align-items: flex-end; gap: 8mm; }
        .mark { font-family: var(--font-stencil); font-weight: 400; font-synthesis: none; font-size: 13pt; letter-spacing: .06em; color: var(--color-olive-800); }
        .title { font-family: var(--font-display); font-weight: 700; font-size: 17pt; letter-spacing: .05em; text-transform: uppercase; line-height: 1.05; margin-top: 4px; }
        .sub { font-family: var(--font-display); font-weight: 600; font-size: 10pt; letter-spacing: .1em; text-transform: uppercase; color: var(--color-gold-700); margin-top: 2px; }
        .warn { font-family: var(--font-mono); font-size: 7pt; letter-spacing: .08em; text-transform: uppercase; color: var(--color-stone-600); border: 1px solid var(--color-stone-400); padding: 2mm 3mm; max-width: 80mm; }
        table { width: 100%; border-collapse: collapse; margin-top: 4mm; }
        th { text-align: left; font-family: var(--font-mono); font-size: 6.5pt; letter-spacing: .1em; text-transform: uppercase; color: var(--color-stone-500); font-weight: 400; border-bottom: 1px solid var(--color-stone-400); padding: 1.5mm 1.2mm; }
        td { border-bottom: 1px solid var(--color-stone-300); padding: 1.4mm 1.2mm; vertical-align: top; }
        tr { break-inside: avoid; }
        thead { display: table-header-group; }
        .nw { white-space: nowrap; }
        .n { color: var(--color-stone-500); width: 7mm; }
        .addr { color: var(--color-stone-600); font-size: 7pt; }
        .foot { margin-top: 5mm; border-top: 1px solid var(--color-stone-300); padding-top: 2mm; font-family: var(--font-mono); font-size: 6.5pt; letter-spacing: .1em; text-transform: uppercase; color: var(--color-stone-500); display: flex; justify-content: space-between; }
        .print-btn { position: fixed; top: 12px; right: 12px; }
        @media print { .print-btn { display: none; } .sheet { padding: 0; } }
    </style>
</head>
<body>
    <button type="button" class="print-btn btn-gold px-4 py-2 text-sm" onclick="window.print()">Imprimir</button>
    <div class="sheet">
        <div class="head">
            <div>
                <p class="mark">AORE/RN</p>
                <p class="title">Lista nominal de associados</p>
                <p class="sub">{{ $roster->description() }} · {{ $roster->members->count() }} {{ $roster->members->count() === 1 ? 'associado' : 'associados' }}</p>
            </div>
            <p class="warn">Documento com dados pessoais (LGPD). Uso interno da AORE/RN. Não copie, fotografe nem divulgue. Descarte triturando.</p>
        </div>

        <table>
            <thead>
                <tr><th class="n">Nº</th><th>Matrícula</th><th>Nome · endereço</th><th>CPF</th><th>Categoria</th><th>Situação</th><th>Desde</th><th>Nascimento</th><th>Telefone</th><th>E-mail</th><th>Turma</th></tr>
            </thead>
            <tbody>
                @forelse ($roster->members as $i => $m)
                    <tr>
                        <td class="n">{{ $i + 1 }}</td>
                        <td class="nw">{{ $m->registration }}</td>
                        <td>{{ $m->name }}@if ($addr = \App\Support\MemberRoster::address($m))<br><span class="addr">{{ $addr }}</span>@endif</td>
                        <td class="nw">{{ filled($m->cpf) ? \App\Support\Cpf::format($m->cpf) : '' }}</td>
                        <td class="nw">{{ str_replace('Sócio ', '', $m->category?->getLabel() ?? '') }}</td>
                        <td class="nw">{{ $m->status?->getLabel() }}</td>
                        <td class="nw">{{ $m->joined_on?->format('d/m/Y') }}</td>
                        <td class="nw">{{ $m->birth_date?->format('d/m/Y') }}</td>
                        <td class="nw">{{ filled($m->phone) ? \App\Support\Phone::format($m->phone) : '' }}</td>
                        <td>{{ $m->email }}</td>
                        <td class="nw">{{ $m->npor_year }}</td>
                    </tr>
                @empty
                    <tr><td colspan="11">Nenhum associado com estes filtros.</td></tr>
                @endforelse
            </tbody>
        </table>

        <div class="foot">
            <span>Gerada por {{ auth()->user()->name }} em {{ now()->format('d/m/Y H:i') }}</span>
            <span>Documento com dados pessoais · uso interno</span>
        </div>
    </div>
</body>
</html>
