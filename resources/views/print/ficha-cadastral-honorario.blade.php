{{--
    Ficha cadastral do sócio honorário, em branco (painel → Associados → Imprimir ficha cadastral → Sócio honorário).
    Estatuto, Art. 8: são honorários natos o Comandante Militar do Nordeste, o Comandante da 7ª Bda Inf Mtz, o
    Comandante do 16º BI Mtz e o Instrutor-Chefe do NPOR de Natal/RN, além de quem prestou relevantes serviços à
    Associação, por proposta de sócio aprovada em assembleia. Sem dados do NPOR; anuidade facultativa (Art. 9).
--}}
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <title>Ficha cadastral · Sócio honorário · AORE/RN</title>
    <meta name="robots" content="noindex">
    @vite(['resources/css/app.css'])
    @include('print._ficha-estilo')
</head>
<body>
    <button type="button" class="print-btn btn-gold px-4 py-2 text-sm" onclick="window.print()">Imprimir ficha cadastral</button>
    <div class="sheet">
        <div class="head">
            <div class="head-text">
                <p class="mark">AORE/RN</p>
                <p class="full">Associação dos Oficiais da Reserva do Exército · Rio Grande do Norte</p>
                <p class="title">Ficha cadastral de associado</p>
                <p class="sub">Sócio honorário · Estatuto Social, Art. 8</p>
                <p class="note">Preencha com letra de forma, de preferência em maiúsculas. Campos com * são obrigatórios.</p>
            </div>
            <div class="photo">Foto<br>3 × 4</div>
        </div>

        <h2>// Fundamento</h2>
        <div class="checks" style="flex-direction: column">
            <span class="check"><span class="box"></span><span><strong>Honorário nato, pelo cargo:</strong></span></span>
        </div>
        <div class="checks" style="padding-left: 5.4mm">
            <span class="check"><span class="box"></span>Comandante Militar do Nordeste</span>
            <span class="check"><span class="box"></span>Comandante da 7ª Brigada de Infantaria Motorizada</span>
            <span class="check"><span class="box"></span>Comandante do 16º Batalhão de Infantaria Motorizado</span>
            <span class="check"><span class="box"></span>Instrutor-Chefe do NPOR de Natal/RN</span>
        </div>
        <div class="row" style="grid-template-columns: .9fr 2.1fr; padding-left: 5.4mm">
            <div class="f"><label>No cargo desde</label><div class="line date"></div></div>
            <div></div>
        </div>
        <div class="checks" style="margin-top: 2mm">
            <span class="check"><span class="box"></span><span><strong>Relevantes serviços prestados à Associação</strong>, por proposta de sócio aprovada em assembleia:</span></span>
        </div>
        <div class="row" style="grid-template-columns: 1.8fr .9fr .6fr; padding-left: 5.4mm">
            <div class="f"><label>Proposto por</label><div class="line"></div></div>
            <div class="f"><label>Aprovado em assembleia de</label><div class="line date"></div></div>
            <div class="f"><label>Ata nº</label><div class="line"></div></div>
        </div>

        <h2>// Dados pessoais</h2>
        <div class="row" style="grid-template-columns: 1fr">
            <div class="f"><label>Nome completo *</label><div class="line"></div></div>
        </div>
        <div class="row" style="grid-template-columns: .8fr 1.2fr 1fr">
            <div class="f"><label>Posto (se militar)</label><div class="line"></div></div>
            <div class="f"><label>Nome de guerra (se militar)</label><div class="line"></div></div>
            <div class="f"><label>Organização militar ou instituição</label><div class="line"></div></div>
        </div>
        <div class="row" style="grid-template-columns: 1fr 1fr 1fr">
            <div class="f"><label>Data de nascimento</label><div class="line date"></div></div>
            <div class="f"><label>CPF *</label><div class="line"></div></div>
            <div class="f"><label>RG ou identidade militar</label><div class="line"></div></div>
        </div>
        <div class="row" style="grid-template-columns: 1fr 2fr">
            <div class="f"><label>Celular (WhatsApp)</label><div class="line"></div></div>
            <div class="f"><label>E-mail (recebe o acesso à área do associado e à carteirinha)</label><div class="line"></div></div>
        </div>

        <h2>// Endereço para correspondência</h2>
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

        <h2>// Anuidade e declaração</h2>
        <p class="note">Para o sócio honorário, a anuidade é <strong>facultativa</strong> (Estatuto Social, Art. 9). Se quiser contribuir: {{ \App\Enums\AnnualFee::amountText() }}.</p>
        <div class="checks"><span class="check"><span class="box"></span><span>Aceito o título de sócio honorário da AORE/RN e autorizo o tratamento dos meus dados para fins de cadastro, conforme a política de privacidade do site.</span></span></div>
        <div class="f" style="margin-top: 1mm"><label>Observações</label><div class="line"></div></div>

        <div class="sign">
            <div>Local e data</div>
            <div>Assinatura do sócio honorário</div>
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
                <div class="f"><label>Matrícula (ASSOC-ano-número)</label><div class="line"></div></div>
                <div class="f"><label>Observações da secretaria</label><div class="line"></div></div>
            </div>
        </div>

        <div class="foot">
            <span>AORE/RN · Ficha cadastral · Sócio honorário</span>
            <span>{{ parse_url(url('/'), PHP_URL_HOST) }}</span>
        </div>
    </div>
</body>
</html>
