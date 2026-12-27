{{--
    Ficha cadastral em branco (painel → Associados → Imprimir ficha cadastral). Os mesmos dados do formulário de
    filiação do site, para a secretaria colher à mão e depois cadastrar o associado no painel. Folha A4 limpa,
    como as dos relatórios; abre numa aba e o navegador imprime ou salva em PDF.
--}}
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <title>Ficha cadastral de associado · AORE/RN</title>
    <meta name="robots" content="noindex">
    @vite(['resources/css/app.css'])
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
</head>
<body>
    <button type="button" class="print-btn btn-gold px-4 py-2 text-sm" onclick="window.print()">Imprimir ficha cadastral</button>
    <div class="sheet">
        <div class="head">
            <div class="head-text">
                <p class="mark">AORE/RN</p>
                <p class="full">Associação dos Oficiais da Reserva do Exército · Rio Grande do Norte</p>
                <p class="title">Ficha cadastral de associado</p>
                <p class="sub">Exclusiva para formados pelo NPOR do 16º BI Mtz · Natal/RN</p>
                <p class="note">Preencha com letra de forma, de preferência em maiúsculas. Campos com * são obrigatórios.</p>
            </div>
            <div class="photo">Foto<br>3 × 4</div>
        </div>

        <h2>// Dados pessoais</h2>
        <div class="row" style="grid-template-columns: 1fr">
            <div class="f"><label>Nome completo *</label><div class="line"></div></div>
        </div>
        <div class="row" style="grid-template-columns: 1fr 1fr 1fr">
            <div class="f"><label>Data de nascimento *</label><div class="line date"></div></div>
            <div class="f"><label>CPF *</label><div class="line"></div></div>
            <div class="f"><label>RG * (número e órgão emissor)</label><div class="line"></div></div>
        </div>
        <div class="row" style="grid-template-columns: 1fr 2fr">
            <div class="f"><label>Celular (WhatsApp) *</label><div class="line"></div></div>
            <div class="f"><label>E-mail * (recebe o acesso à área do associado e à carteirinha)</label><div class="line"></div></div>
        </div>
        <div class="row" style="grid-template-columns: 1.3fr .4fr 1.3fr 1.3fr">
            <div class="f"><label>Cidade de nascimento *</label><div class="line"></div></div>
            <div class="f"><label>UF *</label><div class="line"></div></div>
            <div class="f"><label>Nome da mãe</label><div class="line"></div></div>
            <div class="f"><label>Nome do pai</label><div class="line"></div></div>
        </div>

        <h2>// Endereço (plano de chamada)</h2>
        <div class="row" style="grid-template-columns: .7fr 2.3fr .6fr">
            <div class="f"><label>CEP</label><div class="line"></div></div>
            <div class="f"><label>Logradouro (rua, avenida, travessa…)</label><div class="line"></div></div>
            <div class="f"><label>Número</label><div class="line"></div></div>
        </div>
        <div class="row" style="grid-template-columns: 1fr 1fr 1.2fr .4fr">
            <div class="f"><label>Complemento</label><div class="line"></div></div>
            <div class="f"><label>Bairro</label><div class="line"></div></div>
            <div class="f"><label>Cidade</label><div class="line"></div></div>
            <div class="f"><label>UF</label><div class="line"></div></div>
        </div>

        <h2>// Formação (NPOR do 16º BI Mtz)</h2>
        <div class="checks">
            <span class="check"><span class="box"></span><span><strong>Declaro que me formei no NPOR do 16º Batalhão de Infantaria Motorizado</strong> (16º BI Mtz, Natal/RN). *</span></span>
        </div>
        <div class="row" style="grid-template-columns: .8fr 1.6fr .9fr">
            <div class="f"><label>Ano de formação no NPOR *</label><div class="line"></div></div>
            <div class="f"><label>Turma</label><div class="line"></div></div>
            <div class="f"><label>Número de aluno *</label><div class="line"></div></div>
        </div>
        <div class="row" style="grid-template-columns: .8fr 1.2fr 1.3fr">
            <div class="f"><label>Posto/graduação *</label><div class="line"></div></div>
            <div class="f"><label>Nome de guerra * (como no NPOR)</label><div class="line"></div></div>
            <div class="f"><label>Arma/quadro/serviço *</label><div class="line"></div></div>
        </div>
        <div class="checks">
            <span style="font-family: var(--font-mono); font-size: 6.5pt; letter-spacing: .12em; text-transform: uppercase; color: var(--color-stone-500); padding-top: .6mm">Situação militar *</span>
            <span class="check"><span class="box"></span>Reserva de 2ª Classe (R/2)</span>
            <span class="check"><span class="box"></span>OCT, em serviço ativo</span>
            <span class="check"><span class="box"></span>Outra: ____________________</span>
        </div>


        <h2>// Documentos entregues</h2>
        <div class="checks">
            <span class="check"><span class="box"></span>Foto de rosto</span>
            <span class="check"><span class="box"></span>Comprovante do NPOR * (certificado, diploma ou certidão)</span>
            <span class="check"><span class="box"></span>RG ou CNH</span>
        </div>

        <h2>// Anuidade e declaração</h2>
        <p class="note">Valor: <strong>{{ \App\Enums\AnnualFee::amountText() }}</strong>, com vencimento em 31 de março de cada ano. O sócio efetivo vota, é votado e participa das assembleias estando em dia. Sem pagamento até 31 de março, é suspenso; com duas anuidades seguidas em aberto, afastado. Quem se filia depois de 31 de março tem 30 dias, a contar da aprovação, para pagar a do ano.</p>
        <div class="checks"><span class="check"><span class="box"></span>Estou ciente da anuidade da AORE/RN e das regras do estatuto sobre o pagamento. *</span></div>

        <div class="checks"><span class="check"><span class="box"></span><span>Declaro que as informações são verdadeiras, aceito o estatuto e os termos de adesão da AORE/RN e autorizo o tratamento dos meus dados para fins de filiação, conforme a política de privacidade do site. *</span></span></div>
        <div class="f" style="margin-top: 1mm"><label>Observações</label><div class="line"></div></div>

        <div class="sign">
            <div>Local e data</div>
            <div>Assinatura do associado</div>
        </div>

        <div class="office">
            <h2>// Uso da secretaria</h2>
            <div class="row" style="grid-template-columns: 1.3fr 1fr 1.3fr 1fr">
                <div class="f"><label>Recebida por</label><div class="line"></div></div>
                <div class="f"><label>Em</label><div class="line date"></div></div>
                <div class="f"><label>Cadastrado no painel por</label><div class="line"></div></div>
                <div class="f"><label>Em</label><div class="line date"></div></div>
            </div>
            <div class="row" style="grid-template-columns: 1fr 2fr">
                <div class="f"><label>Matrícula (ano do NPOR-número)</label><div class="line"></div></div>
                <div class="f"><label>Observações da secretaria</label><div class="line"></div></div>
            </div>
        </div>

        <div class="foot">
            <span>AORE/RN · Ficha cadastral de associado</span>
            <span>{{ parse_url(url('/'), PHP_URL_HOST) }}</span>
        </div>
    </div>
</body>
</html>
