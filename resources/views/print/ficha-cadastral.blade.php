{{--
    Ficha cadastral do sócio efetivo, em branco (painel → Associados → Imprimir ficha cadastral). Os mesmos dados do formulário de
    filiação do site, para a secretaria colher à mão e depois cadastrar o associado no painel. Folha A4 limpa,
    como as dos relatórios; abre numa aba e o navegador imprime ou salva em PDF.
--}}
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <title>Ficha cadastral · Sócio efetivo · AORE/RN</title>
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
                <p class="sub">Sócio efetivo · Exclusiva para formados pelo NPOR do 16º BI Mtz · Natal/RN</p>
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
            <span>AORE/RN · Ficha cadastral · Sócio efetivo</span>
            <span>{{ parse_url(url('/'), PHP_URL_HOST) }}</span>
        </div>
    </div>
</body>
</html>
