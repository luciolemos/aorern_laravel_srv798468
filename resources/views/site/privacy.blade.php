@php($hasAssistant = app(\App\Services\SiteAssistant::class)->isEnabled())
@php($assistantName = config('assistant.name'))
@php($hasAnalytics = filled(config('site.analytics.ga4')))
<x-legal title="Política de Privacidade" kicker="Proteção de dados" updated="25/12/2026">
    <p>Este documento explica como o portal da AORE/RN trata dados pessoais de visitantes, interessados, solicitantes de filiação e associados, nos termos da Lei nº 13.709/2018 (LGPD).</p>

    <h2>1. Quais dados tratamos</h2>
    <ul>
        <li><strong>Formulário de contato:</strong> nome, e-mail, telefone (opcional), assunto e mensagem.</li>
        <li><strong>Pedido de filiação:</strong> dados pessoais (nome, CPF, RG, data de nascimento, naturalidade, filiação), plano de chamada (telefone e, se você informar, endereço), dados da formação (ano e turma do NPOR, número de aluno, posto/graduação, nome de guerra, arma/quadro/serviço e situação militar), foto, documentos de comprovação (comprovante de conclusão do NPOR, como o Certificado de Declaração de Aspirante a Oficial ou o diploma, e, se você enviar, documento de identidade), a declaração de ciência da anuidade, e-mail e senha (guardada apenas de forma criptografada).</li>
        <li><strong>Área do associado:</strong> os dados acima, a categoria de sócio, a situação (ativo, licenciado, desligado ou falecido) e desde quando, a matrícula e a carteirinha digital.</li>
        <li id="anuidade"><strong>Anuidade:</strong> os pagamentos (ano, valor, data e forma de pagamento), o comprovante que você envia pela área do associado e a situação calculada a partir deles (em dia, a vencer, suspenso ou afastado). O comprovante fica guardado fora do site público e só a equipe do painel o abre.</li>
        @if ($hasAssistant)
            <li id="assistente"><strong>Perguntas feitas ao {{ $assistantName }}</strong>, o assistente virtual do site: o texto que você escreve e as respostas. O {{ $assistantName }} é uma <strong>inteligência artificial</strong> que responde dúvidas gerais sobre a AORE/RN com base no conteúdo publicado no portal; as respostas podem ter erros e não substituem o atendimento da secretaria. A conversa fica só na sua sessão (some quando a sessão expira ou ao clicar em "Nova conversa") e não é gravada em outro lugar do portal. Para responder, o texto é enviado à Anthropic, empresa que fornece o modelo de IA. Não escreva dados pessoais nas perguntas.</li>
        @endif
        <li><strong>Dados técnicos:</strong> endereço IP, data e hora de acesso, para segurança e prevenção de abuso.</li>
        <li id="acessos"><strong>Uso da área do associado:</strong> os dias em que você entrou na área do associado (só o dia: não registramos as páginas abertas nem a hora), para a diretoria saber se o serviço está sendo usado e lembrar quem não entra há muito tempo ou nunca entrou. Só gerentes e administradores do painel veem esse registro.</li>
        @if ($hasAnalytics)
            <li><strong>Dados de navegação, só se você aceitar os cookies de medição:</strong> páginas visitadas, tempo na página, cliques em WhatsApp, e-mail e telefone, envio dos formulários (sem o conteúdo), cidade aproximada, tipo de aparelho e navegador, coletados pelo Google Analytics. Não identificam você pelo nome.</li>
        @endif
    </ul>

    <h2>2. Para que usamos</h2>
    <ul>
        <li>responder às mensagens enviadas à AORE/RN;</li>
        @if ($hasAssistant)
            <li>responder, pelo {{ $assistantName }}, às dúvidas gerais de quem visita o portal;</li>
        @endif
        <li>analisar a filiação, comprovar a formação no NPOR do 16º BI Mtz e manter o quadro social;</li>
        <li>emitir e validar a carteirinha digital;</li>
        <li>controlar a anuidade prevista no estatuto e os direitos que dependem dela;</li>
        <li>mostrar, só aos associados ativos logados e só de quem autorizou na própria área, os aniversariantes do mês (dia e mês, nunca o ano), os colegas da mesma turma do NPOR e o carômetro (as fotos dos associados, por turma);</li>
        <li>divulgar entre os associados, no mural da sede e nos grupos de WhatsApp da associação, a lista dos aniversariantes do mês, só de quem autorizou;</li>
        <li>manter, in memoriam, no carômetro o associado falecido que autorizou em vida ou cuja família consentiu;</li>
        <li>comunicar decisões, avisos e atividades da associação ao associado;</li>
        @if ($hasAnalytics)
            <li>com o seu consentimento, medir de forma estatística como o portal é usado, para melhorar páginas e conteúdos;</li>
        @endif
        <li>proteger o portal contra spam, fraude e incidentes de segurança;</li>
        <li>cumprir obrigações legais e estatutárias.</li>
    </ul>

    <h2>3. Bases legais</h2>
    <p>Execução de procedimentos preliminares e do vínculo associativo a pedido do titular (filiação), consentimento (formulário de contato, listas de aniversariantes e de turma, lista de aniversariantes no mural e no WhatsApp, carômetro{{ $hasAnalytics ? ', cookies de medição' : '' }} e, para associado falecido que não autorizou em vida, consentimento da família), legítimo interesse (segurança do portal, registro dos dias de uso da área do associado{{ $hasAssistant ? ' e respostas do '.$assistantName.', o assistente virtual' : '' }}) e cumprimento de obrigação legal ou regulatória.</p>

    <h2>4. Quem tem acesso</h2>
    <p>Somente a secretaria e os membros da diretoria com acesso ao painel, protegido por senha e verificação em duas etapas. Os documentos de comprovação não ficam em área pública do site. A AORE/RN não vende dados pessoais. Podem ter acesso técnico os prestadores essenciais (hospedagem e envio de e-mail) e autoridades, quando houver obrigação legal.</p>
    <p>Ao digitar o CEP no formulário de filiação ou na área do associado, só o CEP é consultado no <strong>ViaCEP</strong>, serviço público de consulta de endereços, para preencher rua, bairro e cidade. Nenhum outro dado é enviado.</p>
    @if ($hasAnalytics)
        <p>Se você aceitar os cookies de medição, os dados de navegação são enviados ao <strong>Google</strong> (Google Analytics), que pode tratá-los em servidores fora do Brasil. O endereço IP não é guardado pelo Google Analytics e a AORE/RN não usa recursos de publicidade nem cruza esses dados com os do cadastro. A área do associado, a tela de entrada e o painel não são medidos.</p>
    @endif
    @if ($hasAssistant)
        <p>As perguntas digitadas no {{ $assistantName }} são enviadas à <strong>Anthropic</strong>, que gera as respostas com o seu modelo de inteligência artificial.</p>
    @endif

    <h2>5. O que é público</h2>
    <p>A página de validação da carteirinha (acessada pelo QR code) mostra apenas nome, matrícula, categoria, validade e se ela está válida, suspensa, vencida ou revogada, sem o motivo. Membros da diretoria têm nome, cargo e foto publicados na página Diretoria.</p>
    <p>As listas de aniversariantes e de "Minha turma" e o <strong>carômetro</strong> não são públicos: aparecem só para associados ativos logados, e só com quem ativou essa opção na área do associado (foto, posto e nome de guerra, nome completo, arma, ano do NPOR e número de aluno, cargo na diretoria em exercício e, nas listas de aniversariantes, dia e mês do aniversário). É uma única opção para as listas, o carômetro e a lista de aniversariantes divulgada (abaixo); ela vem desligada e pode ser desligada a qualquer momento.</p>
    <p><strong>Lista de aniversariantes no mural e no WhatsApp.</strong> Com a mesma opção, o associado entra na lista dos aniversariantes do mês que a secretaria afixa no <strong>mural da sede</strong> e envia aos <strong>grupos de WhatsApp da associação</strong>. A lista traz só o dia e o mês do aniversário, posto e nome de guerra, nome completo e turma: nunca o ano de nascimento, a idade, a foto, o telefone ou outro dado. Quem não ativou a opção não entra. Uma mensagem enviada a um grupo fica nos celulares dos participantes e não pode ser recolhida: desligar a opção tira o associado das listas seguintes.</p>
    <p><strong>Associados falecidos.</strong> Quem autorizou em vida continua no carômetro, in memoriam, com a foto em preto e branco, e sai das listas de aniversariantes e de turma. Quem não autorizou só aparece no carômetro se a família consentir, registrado pela secretaria. A família pode pedir a retirada a qualquer momento, pelo e-mail indicado na seção 7.</p>
    <p>Em separado, quem aparece nessas listas pode escolher mostrar o próprio <strong>WhatsApp</strong>: os associados logados passam a ver um botão para chamá-lo, e por ele ficam sabendo o número do celular. Essa opção também vem desligada, é ligada só pelo próprio associado e se desliga a qualquer momento (e junto com a outra).</p>

    <h2>6. Por quanto tempo guardamos</h2>
    <p>Mensagens de contato: pelo tempo necessário ao atendimento.{{ $hasAssistant ? ' Conversa com o '.$assistantName.': só enquanto durar a sua sessão no portal; na Anthropic, pelo prazo da política de dados dela para o uso da API.' : '' }} {{ $hasAnalytics ? 'Dados de navegação no Google Analytics: no máximo 14 meses. ' : '' }}Dias de uso da área do associado: 12 meses, apagados automaticamente depois disso. Pedidos de filiação rejeitados: até 1 ano, para eventual reanálise. Dados de associados: enquanto durar o vínculo e pelo prazo exigido pelo estatuto e pela lei; no caso de associado falecido, a foto e os dados exibidos no carômetro in memoriam ficam enquanto valer a autorização dada em vida ou o consentimento da família. Depois disso, os dados são eliminados ou anonimizados.</p>

    <h2>7. Seus direitos</h2>
    <p>Você pode pedir confirmação do tratamento, acesso, correção, eliminação, informação sobre compartilhamento e revogação do consentimento (art. 18 da LGPD), escrevendo para <a href="mailto:{{ config('site.contact.email') }}">{{ config('site.contact.email') }}</a>. Para sua segurança, podemos pedir informações que confirmem sua identidade.</p>

    <h2 id="cookies">8. Cookies</h2>
    @if ($hasAnalytics)
        <p>O portal usa cookies essenciais (sessão e proteção de formulários), que não dependem de consentimento, e, <strong>só se você aceitar</strong> no aviso exibido na primeira visita, cookies de medição do Google Analytics (<code>_ga</code> e <code>_ga_*</code>). Antes da sua escolha nenhum script do Google é carregado. Não usamos cookies de publicidade.</p>
        <p>A escolha fica guardada no seu navegador. Para mudá-la a qualquer momento, use o botão <strong>Cookies</strong> no rodapé ou <button type="button" class="cursor-pointer font-semibold text-olive-700 underline underline-offset-2 hover:text-olive-900" data-consent-open>reveja suas preferências aqui</button>. Ao recusar depois de ter aceitado, os cookies do Google são apagados.</p>
    @else
        <p>O portal usa apenas cookies essenciais (sessão e proteção de formulários). Não usamos cookies de publicidade nem de rastreamento.</p>
    @endif

    <h2>9. Alterações</h2>
    <p>Esta política pode ser atualizada. A versão vigente é sempre a publicada nesta página.</p>
</x-legal>
