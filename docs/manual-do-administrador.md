# Manual do painel da AORE/RN

Este manual explica, passo a passo, como usar o painel administrativo do site da AORE/RN. Não é preciso saber nada de informática além de usar um navegador e o celular.

> **Endereço do painel:** `https://aorern.org/painel`
> O site público fica em `https://aorern.org`. Se uma página não mostrar uma mudança recente, recarregue com **Ctrl+Shift+R** (no celular, feche e abra a aba).

---

## 1. Primeiro acesso

### 1.1 O que você precisa

- O **e-mail** e a **senha** da sua conta. Quem cria as contas é o administrador.
- Um **celular** com um aplicativo autenticador instalado: **Google Authenticator**, **Microsoft Authenticator** ou **Authy**. São gratuitos na loja de aplicativos.

### 1.2 Entrando pela primeira vez

1. Abra o endereço do painel e digite seu e-mail e senha.
2. O painel mostra um **QR code**, o quadrado de pontinhos.
3. No celular, abra o aplicativo autenticador, toque em **"+"** ou **"Adicionar conta"** e aponte a câmera para o QR code.
4. O aplicativo passa a mostrar um **código de 6 números**, que muda a cada 30 segundos. Digite esse código no painel.
5. O painel mostra os **códigos de recuperação**. **Guarde-os em lugar seguro**: imprima ou anote num caderno. Eles servem para entrar se você perder o celular.

### 1.3 Nas próximas vezes

Digite e-mail e senha. Depois, abra o aplicativo no celular e digite o código de 6 números que aparece para "AORE/RN".

> **Por que esse código?** O painel guarda dados pessoais e documentos dos associados. O código no celular garante que, mesmo que alguém descubra sua senha, não conseguirá entrar sem o seu aparelho.

### 1.4 Perdi o celular ou troquei de aparelho

- Use um dos **códigos de recuperação** no lugar do código de 6 números. Cada código só funciona uma vez.
- Sem os códigos, peça ao **administrador** para **zerar a verificação em duas etapas** da sua conta (seção 10). No próximo acesso o painel mostra um novo QR code.

### 1.5 Esqueci a senha

Na tela de login do painel, clique em **"Esqueceu sua senha?"** e informe seu e-mail. Chega uma mensagem com um link para criar uma nova senha.

### 1.6 Atenção: dois logins diferentes

| Endereço | Para quem | Leva para |
|---|---|---|
| `/painel/login` | Diretoria e equipe | Este painel |
| `/entrar` | Associados | Área do associado e carteirinha digital |

Se alguém da equipe usar o login do site (`/entrar`), o sistema mostra o aviso **"Equipe da diretoria: entre pelo painel"** e manda a pessoa para o login do painel.

---

## 2. Perfis de acesso

Cada pessoa vê e faz coisas diferentes no painel, conforme o **perfil**:

| Perfil | O que pode fazer |
|---|---|
| **Administrador** | Tudo, inclusive criar contas, trocar perfis, zerar a verificação em duas etapas e editar o texto do Estatuto. |
| **Gerente** | Conteúdo do site, associados, filiações, anuidades e diretoria. Publica notícias. |
| **Operador** | Escreve notícias e cuida da galeria, documentos e patrocinadores. Só **consulta** associados, filiações e anuidades. As notícias dele passam pela revisão de um gerente. |
| **Associado** | Não entra no painel. Usa apenas a área do associado no site. |

> **Diretoria ganha acesso automaticamente.** Quando um associado ocupa um cargo da diretoria num mandato **em exercício**, ele recebe o perfil definido para o cargo (gerente ou operador). Quando o mandato termina, a conta volta a ser de associado. O perfil de administrador nunca é alterado automaticamente.

---

## 3. Conhecendo a tela

- **Menu lateral (à esquerda):** as seções do painel, agrupadas em **Associados**, **Diretoria**, **Notícias** (notícias e categorias), **Memória** (galeria, turmas do NPOR, documentos, pastas de documentos e hinos e canções), **Site e contato** (mensagens, links úteis, grupos de links e patrocinadores) e **Administração**. No celular, o menu abre pelo botão de três traços no alto.
- **Barra superior:** a busca rápida e, no canto direito, o seu **avatar**. Clicando nele: **Meu perfil e segurança**, **Ver o site** e **Sair**.
- **Página inicial do painel:** quatro números de resumo e a lista dos aniversariantes do mês:
  - **Filiações em análise:** pedidos esperando decisão.
  - **Associados ativos.**
  - **Notícias em revisão:** textos de operadores esperando publicação.
  - **Mensagens não lidas:** recebidas pelo formulário de contato.

### Botões e símbolos comuns

- **Nova / Novo** (canto superior direito de uma lista): cria um registro.
- **Lápis ou "Editar":** abre o registro para alterar.
- **Três pontinhos (⋮):** mais ações daquela linha, como publicar, devolver ou apagar.
- **Funil:** filtros da lista.
- **Lupa:** busca por nome, título etc.
- **Salvar:** grava as alterações. **Sempre clique em Salvar antes de sair da página.**

---

## 4. Filiações (pedidos de novos associados)

Menu **Associados → Filiações**.

A filiação é **exclusiva para formados no NPOR do 16º BI Mtz**. Quem quer se associar preenche o formulário **"Filie-se"** no site, com dados pessoais, dados militares e documentos, e marca obrigatoriamente a declaração de que se formou nesse NPOR. O pedido chega aqui e a secretaria recebe um e-mail **"Nova solicitação de filiação"**.

### 4.1 As abas

- **Em análise:** pedidos pendentes ou aguardando complementação. **É aqui que se trabalha.**
- **Aprovadas**, **Rejeitadas** e **Todas:** histórico.

### 4.2 Analisando um pedido

1. Clique no nome do solicitante para abrir o pedido.
2. Confira os dados e abra os **documentos anexados** (cada um abre em nova aba). O formulário tem dois campos: **Comprovante do NPOR** (obrigatório) e **Identidade** (opcional); na lista, cada arquivo aparece com esse rótulo. Arquivos enviados na complementação aparecem como **Documento**. Em Dados pessoais, **Naturalidade** é a cidade/UF de nascimento (obrigatória no formulário) e **Endereço** é onde a pessoa mora, numa linha só (facultativo: pode vir "Não informado"). Na aprovação, os dois passam para o cadastro do associado. Verifique se os documentos comprovam a formação **no NPOR do 16º BI Mtz**: a declaração do formulário aparece em verde no pedido. O que comprova é o **Certificado de Declaração de Aspirante a Oficial**, o **diploma de conclusão do NPOR** ou a **Certidão de Situação Militar**. O **CAM (Certificado de Alistamento Militar) não serve**, porque todo alistado o recebe. Quem conclui o NPOR também não recebe Certificado de Reservista, que é de praças. Se faltar o documento, use **Pedir complementação**. A seção **Anuidade** do pedido mostra quando o candidato declarou ciência da anuidade (obrigatória no formulário).
3. No alto da página, escolha uma das três decisões:

| Botão | Quando usar | O que acontece |
|---|---|---|
| **Aprovar** | Está tudo certo. | Escolha a **categoria de sócio**. Se quiser, escreva uma mensagem de boas-vindas. O sistema **cria o associado** com matrícula no formato **AAAA-NN** (ano do NPOR e número do aluno, ex.: 2010-10; a matrícula não muda quando a categoria muda), **cria a conta** dele com a senha que ele escolheu no formulário e manda o **e-mail de boas-vindas**. |
| **Pedir complementação** | Falta algum documento ou dado. | Escreva **o que falta**. O solicitante recebe um e-mail e completa pelo site, em "Acompanhar filiação". Quando ele responde, o pedido volta para "Em análise" e a secretaria recebe o e-mail **"Filiação complementada"**. |
| **Rejeitar** | O pedido não pode ser aceito. | Se quiser, escreva o **motivo**, que vai no e-mail ao solicitante. |

> Só **gerentes** e **administradores** veem esses botões. Operadores apenas consultam.

---

## 5. Associados

Menu **Associados → Associados**.

### 5.1 Lista e busca

Busque por nome, nome de guerra, CPF, e-mail ou matrícula. Os filtros permitem ver por **categoria** (Efetivo, Fundador, Honorário, Benemérito, Aluno; as antigas Provisório e Veterano aparecem marcadas como "(antiga)" enquanto houver alguém nelas), **situação** (Ativo, Licenciado, Desligado, Falecido), **carteirinha** (Válida, Vence em até 60 dias, Vencida, Revogada, Sem carteirinha) e **ano do NPOR**.

> A lista abre mostrando **só os associados ativos**. Para ver licenciados, desligados ou falecidos, mude o filtro **Situação**.

**Colunas.** A lista mostra foto, nome (com posto e nome de guerra), matrícula, **contato**, categoria, situação, **carteirinha** e acesso.

- **Contato** junta o telefone e o e-mail. Clique no **telefone** para abrir uma conversa no WhatsApp, ou no **e-mail** para escrever pelo seu programa de e-mail. E-mail longo aparece cortado; o completo fica na ficha.
- **Carteirinha** mostra a situação da última carteirinha emitida, com a data embaixo. Passe o mouse para ver o número.

| Situação | Quando | Data embaixo |
|---|---|---|
| **Válida** (verde) | Ativa, com mais de 60 dias de validade ou sem validade | até quando vale |
| **Vence em breve** (amarelo) | Ativa, vence em até 60 dias (o mesmo prazo do aviso na área do associado) | até quando vale |
| **Vencida** (vermelho) | A validade já passou | quando venceu |
| **Revogada** (vermelho) | A última carteirinha foi revogada e não há outra emitida depois | quando foi revogada |
| **Sem carteirinha** (cinza) | Nenhuma emitida | — |

- Emitir uma nova carteirinha revoga a anterior; a lista passa a mostrar a nova.
- Pelo **ícone de colunas**, no canto da tabela, dá para ligar ou desligar colunas: **NPOR** (o ano já abre a matrícula, por isso vem desligada), **Anuidade** (seção 5.4), **CPF**, **Arma**, **Cidade** e **Adesão**.

> O **CPF aparece mascarado** na lista (\*\*\*.982.247-\*\*), porque a lista é uma tela de passar o olho e pode estar à vista de outras pessoas (LGPD, princípio da necessidade). O CPF completo fica na ficha do associado. A busca pelo CPF completo continua funcionando.

**Documentos da filiação.** Na ficha do associado, a seção **Documentos da filiação** lista os arquivos que ele enviou no pedido pelo site (Comprovante do NPOR, Identidade e os enviados na complementação), com a data do pedido. Cada um abre em nova aba. O botão **Ver pedido de filiação**, no alto da ficha, abre o pedido completo, com as observações do solicitante e a análise. Quem foi cadastrado direto pelo painel (seção 5.2) não tem pedido: a seção avisa "Cadastrado pelo painel, sem pedido de filiação pelo site". Os mesmos documentos também estão em **Associados → Filiações**, no pedido, inclusive depois de aprovado.

**Situação militar.** É escolhida numa lista, no formulário do site e na ficha: **Reserva de 2ª Classe (R/2)** (declarado Aspirante a Oficial e licenciado ao fim do NPOR), **Oficial Combatente Temporário (OCT), em serviço ativo** (convocado pelo Exército) ou **Outra situação** (o candidato explica nas observações). As fichas preenchidas antes da lista, em texto livre, foram ajustadas em 22/12/2026: o que não se encaixou virou "Outra situação", com o texto original nas **Observações internas**. O pedido de filiação continua mostrando o que o candidato escreveu, e a ficha mostra o cadastro atual. Por isso os dois podem ser diferentes.

### 5.2 Cadastrar um associado sem pedido de filiação

Use **Novo associado** para incluir quem já era sócio antes do site, por exemplo.

**Ficha cadastral em papel.** Quando for colher os dados pessoalmente (num evento, na sede ou com quem não usa internet), clique em **Imprimir ficha cadastral**, no alto da lista de associados ou da tela de novo associado, e escolha a ficha:

- **Sócio efetivo:** para os formados pelo NPOR do 16º BI Mtz.
- **Sócio honorário:** para os honorários do Estatuto (Art. 8). Em vez dos dados do NPOR, traz o **fundamento**: honorário nato pelo cargo (Comandante Militar do Nordeste, Comandante da 7ª Bda Inf Mtz, Comandante do 16º BI Mtz ou Instrutor-Chefe do NPOR de Natal, com a data de início no cargo) ou por relevantes serviços (quem propôs, a data da assembleia e o número da ata). Posto e nome de guerra são opcionais, porque o honorário pode ser civil, e a anuidade aparece como facultativa (Art. 9). No painel, cadastre-o com a categoria **Honorário** e sem ano e número do NPOR: a matrícula sai como ASSOC-AAAA-NNNN.

A ficha de efetivo é uma folha A4 em branco, de uma página, com os mesmos campos do formulário de filiação do site: dados pessoais, endereço, formação no NPOR, documentos entregues, ciência da anuidade, declaração e assinatura. No pé há um quadro **Uso da secretaria** (quem recebeu, quem cadastrou no painel e a matrícula). O associado preenche e assina, e a secretaria lança os dados aqui em **Novo associado**. Guarde a ficha assinada: ela vale como o aceite do estatuto e da política de privacidade. A senha não vai na ficha; o acesso ao site é criado depois, com **Criar acesso** (seção 5.5).

**Matrícula: nunca é digitada.** O sistema a gera do **ano do NPOR** e do **número de aluno** (ex.: 2010 e 10 → **2010-10**), e o formulário mostra a matrícula que vai sair enquanto você preenche. O número de aluno aceita só dígitos (até 3). Se a matrícula já existir, ganha um sufixo (2010-10/2).

**Corrigir ano ou número depois do cadastro:** corrija e salve. A matrícula é **refeita automaticamente** (ex.: ano 1987 corrigido para 2010 → 1987-09 vira **2010-09**) e um aviso mostra a troca. A carteirinha já emitida guarda a matrícula antiga: emita uma nova em seguida (seção 5.6). O botão **Refazer matrícula**, no alto da ficha, continua lá para algum cadastro antigo que ainda esteja com a matrícula desatualizada.

> **Sócios honorários, beneméritos e outros convidados.** A regra "só formados no NPOR do 16º BI Mtz" vale para o **formulário do site**. Pelo painel, **gerentes e administradores** podem cadastrar qualquer pessoa diretamente, escolhendo a categoria (Honorário, Benemérito etc.). Os **dados militares são opcionais**: só o nome, o CPF e a categoria são obrigatórios. Sem ano e número do NPOR, a matrícula sai no formato **ASSOC-AAAA-NNNN**. Para essa pessoa entrar na área do associado, use **Criar acesso** (seção 5.5).

A **foto** é usada na carteirinha. Use uma foto quadrada, com o rosto centralizado. Se a foto enviada na filiação estiver ruim, troque-a aqui na ficha: o pedido de filiação continua guardando a foto que a pessoa mandou, como registro. (Fichas com a foto trocada antes de 25/12/2026 perderam o arquivo da foto enviada; nesses pedidos, a lista de **Filiações** mostra a foto atual do associado.)

> **Naturalidade e endereço são coisas diferentes.** Em **Dados pessoais** ficam a **UF e a cidade de nascimento** (naturalidade). Na seção **Plano de chamada** fica onde o associado **mora hoje**: CEP, logradouro, número, complemento, bairro, UF e cidade. Tudo é facultativo, e ele mesmo pode atualizar na área do associado. Ao digitar o **CEP** e sair do campo, o painel preenche logradouro, bairro, UF e cidade (consulta ao ViaCEP); confira e complete o número. Se o CEP não for encontrado, preencha à mão. No formulário de filiação do site, a naturalidade é obrigatória e o endereço é facultativo. Nas duas partes, escolha primeiro a **UF**: a **Cidade** passa a listar só os municípios dela (dá para digitar parte do nome para achar). Trocar a UF limpa a cidade. Os cadastros feitos antes dessa separação têm a naturalidade em branco: preencha quando o associado informar.

> **Nomes em maiúsculas.** Nome completo, nome da mãe, nome do pai e nome de guerra são gravados sempre em MAIÚSCULAS, como nos documentos militares, mesmo que sejam digitados em minúsculas. Abreviações ficam como digitadas: "L. Lemos" vira **L. LEMOS**. O mesmo vale para o formulário de filiação do site.

### 5.3 Mudar a categoria

As categorias são as do **Estatuto Social** (Art. 8): Efetivo, Fundador, Honorário, Benemérito e Aluno. Um cadastro novo e um pedido aprovado começam como **Efetivo**. As mudanças seguem uma regra:

- **Efetivo** pode ir para Honorário, Fundador ou Benemérito.
- **Aluno** só pode ir para Efetivo.
- Fundador, Honorário e Benemérito são definitivas.

**Provisório e Veterano** não existem no estatuto e saíram da escolha (decisão da Diretoria, 23/12/2026). Os cadastros antigos nessas categorias continuam como estavam até alguém editar: ao abrir a ficha, o campo **Categoria** vem vazio, com um aviso, e é preciso escolher uma categoria do estatuto para salvar. Para achar os que faltam, use o filtro **Categoria** da lista.

### 5.4 Anuidade: regras, pagamentos e situação

A anuidade segue o **Estatuto Social**: vale **1/10 do salário mínimo**, sem centavos (Art. 46, f), e vence em **31 de março** de cada ano. Quem paga vem da **categoria**, sem campo para escolher:

| Categoria | Anuidade | Vota? |
|---|---|---|
| **Efetivo** e **Benemérito** | **Obrigatória** (Art. 11) | Sim, em dia com a anuidade |
| **Fundador** | **Facultativa** (Art. 9): paga se quiser | Sim, em dia com a anuidade |
| **Honorário** | **Facultativa** (Art. 9) | Não (Art. 23, § 2º) |
| **Aluno** | **Isento** até a declaração de Aspirante (Art. 10) | Não (Art. 8, e) |

- Na ficha, **Quadro social → Anuidade** mostra a regra da categoria e, para quem paga obrigatoriamente, a situação. Na lista, a coluna **Anuidade** mostra a situação (ou "Facultativa"/"Isento"). Quem não está ativo não é cobrado: **falecidos** aparecem como "Não se aplica"; **licenciados** e **desligados**, como "Sem cobrança" (passe o mouse para ver desde quando). Na ficha, ao mudar a situação, o campo Anuidade explica o mesmo.
- Cadastros antigos como **Provisório** ou **Veterano** seguem a regra dos efetivos até a troca de categoria (seção 5.3).

#### Situação de quem paga obrigatoriamente

O sistema calcula a situação a partir dos **pagamentos confirmados**. Ninguém precisa marcar nada:

| Situação | Quando | Efeito |
|---|---|---|
| **Em dia** | Todas as anuidades pagas | Vota, é votado e a carteirinha vale |
| **A vencer** | A anuidade do ano ainda está no prazo | Igual a em dia |
| **Suspenso** | Uma anuidade vencida sem pagamento (Art. 18, d) | Não vota; a carteirinha aparece como **suspensa** na validação (Art. 96) |
| **Afastado** | Duas anuidades **seguidas** em aberto (Art. 18, e) | Igual a suspenso. Pelo estatuto, volta por novo cadastro pagando duas: a decisão é da Diretoria, e o sistema **não** desliga ninguém sozinho |

- **Prazo:** 31 de março. Quem entra (ou volta a ficar ativo) depois de 31/03 tem **30 dias** a partir da data de **Na situação atual desde** para pagar a anuidade daquele ano.
- **Início:** o sistema cobra a partir da anuidade de **2027** (decisão da Diretoria, 23/12/2026; `SITE_ANUIDADE_INICIO` no `.env`). Até 31/03/2027, todos os efetivos aparecem como **A vencer**.
- Só vale para associados **ativos**. Licenciados, desligados e falecidos não têm situação de anuidade.
- **Filtro Anuidade** na lista: em dia, a vencer, suspenso, afastado e **Com direito a voto (em dia)**. É a lista de adimplentes para os editais de assembleia e eleição (Art. 25, V e Art. 57, c): fundadores, efetivos e beneméritos ativos e em dia.

#### Conferir comprovantes e lançar pagamentos

Menu **Associados → Anuidades**. O número ao lado do menu conta os comprovantes **aguardando conferência**. Todos do painel consultam; **gerente e administrador** conferem e lançam.

- **Comprovante enviado pelo associado:** chega como **Aguardando conferência**, com aviso no sininho e e-mail para a secretaria. Abra o **Comprovante**, confira o valor no extrato e clique em **Confirmar** ou **Recusar**. Para recusar, escreva o motivo: o associado recebe por e-mail e pode enviar outro. Só o pagamento **confirmado** conta para a situação.
- **Pagamento recebido pela tesouraria** (dinheiro, ou PIX sem comprovante enviado): **Lançar pagamento** com associado, ano, valor, data, forma e, se houver, o comprovante. Entra já confirmado, em nome de quem lançou.
- O mesmo histórico aparece na ficha do associado, na parte **Anuidades**, com o botão **Lançar pagamento** já preso a ele.
- O sistema não deixa confirmar **dois pagamentos do mesmo ano** para o mesmo associado.
- **Lembrete por e-mail:** todo dia às 9h, o sistema avisa quem tem anuidade obrigatória do ano em aberto: um e-mail **30 dias** antes do vencimento e outro **7 dias** antes, com o valor, a chave PIX e o link para enviar o comprovante. Cada aviso sai uma vez só por ano. Quem já pagou ou já enviou o comprovante não recebe. Ninguém precisa fazer nada no painel.
- Os comprovantes ficam fora do site público e só abrem para quem entra no painel. Confirmações, recusas, lançamentos e exclusões entram no histórico de atividades.

#### Relatório de arrecadação

Menu **Associados → Arrecadação**. Escolha o ano da anuidade nas abas. Todos do painel consultam.

- **Arrecadado:** soma dos pagamentos **confirmados** daquela anuidade, inclusive as contribuições facultativas de fundadores e honorários. Conta pelo **ano da anuidade**: a anuidade de 2027 paga em dezembro de 2026 entra em 2027.
- **Previsto:** associados ativos de anuidade obrigatória que já devem aquele ano × o valor da anuidade.
- **Adimplência:** quantos desses já pagaram.
- **Aguardando conferência:** comprovantes enviados e ainda não confirmados. Não entram no arrecadado.
- **Por mês do pagamento** e **por forma de pagamento**, para conferir com o extrato.
- **Em aberto:** quem ainda deve aquele ano, com link para a ficha e a situação (ou "Comprovante aguardando").
- **Baixar planilha (CSV):** todos os pagamentos do ano (matrícula, nome, valor, data, forma, situação, quem conferiu). Abre no Excel ou no Google Planilhas. A planilha tem nomes de associados: guarde-a só onde a diretoria tem acesso.

O previsto e a adimplência usam o quadro **de hoje**: quem saiu do quadro não entra na conta, mas o que pagou continua no arrecadado.

#### Data da situação e valor
- **Na situação atual desde** (abaixo de Situação) é preenchida com a data do dia quando a situação muda (Ativo, Licenciado, Desligado, Falecido). Se a mudança foi em outro dia, corrija: é a data em que a anuidade começa ou deixa de ser cobrada. Os associados ativos cadastrados antes de 22/12/2026 ficaram com a data de filiação; nos outros, preencha quando souber.
- O valor em reais aparece no formulário de filiação, na área do associado e no lançamento quando o salário mínimo está configurado (`SITE_SALARIO_MINIMO` no `.env`, atualizado todo ano em janeiro); sem ele, aparece só "1/10 do salário mínimo vigente".
- A **chave PIX** e o favorecido mostrados ao associado vêm de `SITE_ANUIDADE_PIX` e `SITE_ANUIDADE_PIX_NOME` no `.env`. Sem eles, a área do associado pede para falar com a secretaria.

### 5.5 Dar acesso ao site a um associado antigo

A conta de acesso à área do associado nasce de dois jeitos:

| Como o associado entrou | Conta de acesso |
|---|---|
| **Pedido de filiação pelo site** | **Automática.** A pessoa escolhe a senha no formulário; ao **aprovar** o pedido, o sistema cria o associado e a conta juntos. Não há nada a fazer. |
| **Cadastro direto no painel** (Associados → Novo: honorários, convidados, ex-presidentes, quem não usa o site) | **Manual**, pelo botão **Criar acesso**, porque o painel não sabe a senha que a pessoa quer. É opcional: um ex-presidente falecido, por exemplo, não precisa de conta. |

Para criar: abra o associado e clique em **Criar acesso** (o botão só aparece para quem ainda não tem conta). Confira o e-mail e a **senha provisória** sugerida (pelo menos 8 caracteres) e passe esses dados ao associado. Ele entra pelo site, em **Entrar**, e troca a senha na área do associado.

- A conta criada tem o perfil **Associado**: dá acesso só à área do associado, **nunca ao painel**.
- Se o e-mail já pertencer a outra conta, aparece o aviso *"Já existe uma conta com este e-mail"*. Use outro e-mail ou, se a conta for da mesma pessoa, ligue-a ao associado em **Usuários e perfis**.

### 5.6 Carteirinha digital

Dentro do cadastro do associado, na parte **Carteirinhas**:

- **Emitir carteirinha:** gera uma carteirinha nova com **QR code** de validação. Se havia uma anterior, ela é revogada automaticamente. A janela mostra, antes de confirmar, **como vai ficar**: frente e verso com os dados e a foto atuais da ficha (o QR code só é gerado na emissão). Confira o enquadramento da foto antes de emitir.
- **Ver carteirinha:** abre a carteirinha emitida exatamente como o associado a vê na área dele, com o botão **Virar** para ver o verso. Avisa se a foto da ficha mudou depois da emissão, ou se a foto da carteirinha não está mais no servidor; nos dois casos, emita uma nova.
- **Revogar:** cancela a carteirinha, por exemplo em caso de desligamento. É preciso informar o motivo.
- **Abrir validação:** mostra a página pública que aparece quando alguém lê o QR code.

O associado vê e baixa a carteirinha na área dele no site.

#### O que a carteirinha mostra, e por quê

A carteirinha é uma **identificação de associado**, não um documento de identidade. Documento de identificação oficial (carteira de identidade, carteira funcional ou profissional, passaporte) só pode ser emitido por órgão público ou conselho de classe (Lei 12.037/2009 e Decreto 10.977/2022). A carteirinha serve para identificar o associado perante a AORE/RN e para qualquer pessoa conferir se ela é válida.

Ela tem o formato de cartão de crédito (85,6 × 54 mm), com frente e verso, e mostra:

| Informação | Para quê |
|---|---|
| Nome da entidade: Associação dos Oficiais da Reserva do Exército, Rio Grande do Norte | Quem emite |
| Foto | Reconhecer o portador |
| Nome completo | Identificar |
| Matrícula | Número único na associação |
| Categoria | Direitos do sócio (efetivo, honorário etc.) |
| Turma do NPOR e arma (verso) | O vínculo que dá direito à filiação |
| Emissão e validade | Saber se está em dia |
| Nº da carteirinha, ex.: 000002-AORE/RN (frente e verso) | Identificar o documento. A matrícula identifica a pessoa; cada emissão recebe o próximo número, que nunca é reaproveitado |
| QR code de validação (verso) | Conferir na hora, na página oficial |
| Aviso "Não substitui documento oficial de identidade" (verso) | Evitar uso indevido como RG |

**O que fica de fora, de propósito:** CPF, RG, data de nascimento, nome dos pais e endereço. A carteirinha é mostrada a qualquer pessoa, e esses dados não são necessários para a finalidade dela (LGPD, princípio da necessidade). Se for preciso confirmar a identidade, peça também um documento oficial. Também não use brasão das Armas da República, brasão do Exército nem dizeres como "identidade militar", para a carteirinha não se passar por documento oficial.

**Opcionais, ainda não incluídos:** assinatura do associado (comum só em carteira impressa) e tipo sanguíneo (útil em eventos e atividades de campo, mas é dado de saúde, sensível na LGPD, e exigiria um campo novo no cadastro com o consentimento do associado).

Os dados são os do momento da emissão. Se o associado mudar de nome, categoria ou foto, **emita uma carteirinha nova** para que ela mostre os dados atualizados. A nova recebe outro número e a anterior é revogada, mas continua registrada com o número dela. A foto é **copiada** para a carteirinha na emissão: trocar a foto na ficha depois não apaga a da carteirinha já emitida. (Carteirinhas emitidas antes de 23/12/2026 não tinham essa cópia e podem ter ficado sem foto quando a da ficha foi trocada: o **Ver carteirinha** avisa, e basta emitir uma nova.) Assim dá para dizer, por exemplo, que a matrícula 2010-10 possui a carteirinha nº 000002 e que a nº 000001 foi revogada.

Na área do associado, a carteirinha mostra um **aviso** quando faltam 60 dias ou menos para vencer, e outro, em vermelho, quando já venceu. Os dois orientam o associado a pedir uma nova à secretaria.

**Carteirinha suspensa pela anuidade.** Pelo estatuto, a carteira vale enquanto o associado estiver em dia (Art. 96). Com anuidade vencida sem pagamento (seção 5.4), a validação pelo QR code mostra **Carteirinha suspensa** e "Situação a regularizar com a secretaria", **sem dizer o motivo** (a página é pública). Não é preciso revogar nem emitir outra: quando o pagamento é confirmado, ela volta a aparecer como válida. O associado vê o motivo na área dele.

### 5.7 O que o associado vê na área dele

A área do associado funciona como um **painel**: uma faixa com foto, nome, matrícula, categoria e situação, e um **menu lateral** com uma página para cada assunto. No celular, o menu fica recolhido no botão **Menu da área**, no alto.

| Grupo | Página | O que tem |
|---|---|---|
| | **Início** | Avisos que pedem ação (anuidade a vencer ou vencida, comprovante recusado ou em conferência, carteirinha vencendo), três cartões-resumo (anuidade, carteirinha, minha turma) e os aniversariantes do dia |
| Meu cadastro | **Meus dados** | Identificação (com anuidade da categoria e cargo na diretoria atual), dados pessoais (CPF e RG **mascarados**, com o botão **Mostrar documentos**), dados da formação e **Plano de chamada** (celular e endereço, editáveis) |
| | **Carteirinha** | O cartão (frente e verso, imprimir), número, expedição, validade e situação. Se não há carteirinha válida, explica o que fazer |
| | **Anuidade** | Situação, valor e vencimento, chave PIX, **envio do comprovante** e histórico com o motivo das recusas |
| Associação | **Prestação de contas** | Escolha do ano: **arrecadado**, **adimplência** e quantos estão **em dia**, só números somados, **nunca nomes**; e **Relatórios da tesouraria** (pasta de prestação de contas, seção 7.4). Mesma conta do relatório **Arrecadação** (seção 5.4) |
| | **Documentos** | Os documentos "Só associados" (seção 7.4), com busca e filtros |
| Entre associados | **Carômetro** | A seguir |
| | **Turma e aniversários** | Aniversariantes do mês e Minha turma |
| Conta | **Senha e privacidade** | Troca de senha e as autorizações de aparecer nas listas e de mostrar o WhatsApp |

O menu marca **Anuidade** com "Em atraso", "Recusado" ou "Em conferência", e **Carteirinha** com "Vence logo", "Vencida" ou "Suspensa", quando for o caso.

**Quem vê o quê:** os grupos **Associação** e **Entre associados**, e a página **Anuidade**, são só de associados **ativos**. Licenciados, desligados e falecidos veem Início, Meus dados, Carteirinha e Senha (e Anuidade, se tiverem pagamentos registrados). Uma conta sem cadastro de associado vê só Início e Senha.

Os links antigos para a página única (por exemplo, `/associado#anuidade`, em e-mails já enviados) levam à página nova.

O associado só altera, ele mesmo, o celular e o endereço (em **Meus dados → Plano de chamada**, com preenchimento pelo CEP) e a senha. Os outros dados só a secretaria corrige, pelo painel: se ele pedir correção pelo contato, ajuste a ficha dele em **Associados**.

#### Aniversariantes, Minha turma e carômetro

Os associados **ativos** veem, na página **Turma e aniversários**, duas listas e, na página **Carômetro**, as fotos:

- **Aniversariantes de hoje** (no **Início**): só aparece nos dias em que alguém faz aniversário, com foto, posto e nome de guerra e o WhatsApp para dar os parabéns (quando autorizado). O próprio aniversariante não se vê na lista.
- **Aniversariantes do mês:** foto, posto e nome de guerra, ano do NPOR, número de aluno, arma e o **dia e mês** do aniversário. O ano de nascimento e a idade nunca aparecem. No dia do aniversário, o próprio associado vê uma mensagem de parabéns.
- **Minha turma:** os colegas do mesmo ano do NPOR que também são associados, com foto, posto e nome de guerra, arma e número de aluno.
- **Carômetro** (página própria, em `/associado/carometro`): a foto de todos os associados que aparecem para os outros, agrupados por **turma do NPOR** (a mais recente primeiro) e, dentro de cada turma, pelo **número de aluno**, em ordem crescente. Cada cartão mostra foto, o número de aluno (ex.: **Al 15**), posto e nome de guerra, nome completo e, para quem está na diretoria em exercício, o cargo. No celular, cada turma é uma faixa que desliza para o lado, um cartão por vez, com o contador (ex.: "3 / 25") ao lado do nome da turma; no computador, as fotos ficam em grade. Tem busca por nome e filtros por turma e por arma; a turma do próprio associado e o cartão dele aparecem destacados. Quem não tem ano do NPOR na ficha fica em "Turma não informada", no fim. Fotos e postos vêm da ficha do associado: para corrigir, ajuste a ficha em **Associados**.

**Falecidos no carômetro (in memoriam).** Quando a ficha passa para a situação **Falecido**, o associado que tinha autorizado aparecer **continua no carômetro**, na turma e na posição dele, com a foto em preto e branco e a tarja **IN MEMORIAM**. O WhatsApp dele some, e ele sai dos aniversariantes e de Minha turma. Quem **não** autorizou em vida só aparece se a família consentir: na ficha dele, com a situação **Falecido**, ligue **Mostrar no carômetro (in memoriam)** e salve. A opção só existe para falecidos, fica registrada com a data e entra no histórico de atividades. Ligue-a **somente com o consentimento da família**; se a família pedir para retirar, desligue.

**Só entra nas listas e no carômetro quem autorizou** (é a mesma autorização). A opção "Aparecer para os associados" vem **desligada** e só o próprio associado liga ou desliga, na área dele, em **Senha e privacidade** (LGPD: data de nascimento é dado pessoal). Na ficha do associado, no painel, a linha **Aparece para os associados** mostra se ele autorizou e desde quando. A secretaria não altera essa opção.

**WhatsApp nas listas: outra autorização.** Quem aparece nas listas pode, além disso, ligar **Mostrar meu WhatsApp**. Aí surge um ícone do WhatsApp ao lado do nome dele: em **Aniversariantes**, a mensagem de parabéns já vai escrita; em **Minha turma** e no **carômetro**, um "Olá". Como o ícone revela o número do celular, essa autorização é separada, vem **desligada** e só o próprio associado liga ou desliga. Quem sai das listas tem o WhatsApp desligado junto. Na ficha, a linha **WhatsApp para os associados** mostra se ele autorizou e desde quando.

As listas e o carômetro não aparecem no site público. Associados licenciados e desligados não aparecem neles; os falecidos aparecem só no carômetro, como explicado acima.

### 5.8 Relatórios

Menu **Relatórios**. Todos da equipe consultam, menos a **Lista nominal** e os **Acessos dos associados** (só gerentes e administradores). As folhas e planilhas que levam nomes de associados para fora do painel ficam registradas no **Histórico de atividades** (seção 10.1); as que só têm contagens, não.

**Quadro de associados.** Os números do quadro social hoje, para o relatório anual da Diretoria e as assembleias. Só contagens, sem nomes, por isso não entra no histórico:

- totais de **ativos**, **com direito a voto**, licenciados, desligados e falecidos;
- tabela de **categoria × situação**. Provisório e Veterano aparecem marcados "fora do Estatuto" enquanto houver cadastros assim;
- **anuidade dos ativos**: obrigatória (em dia, a vencer, suspenso, afastado), facultativa (fundadores e honorários) e isentos (alunos);
- **ativos por turma**, pelo Ano do NPOR, com o nome da turma cadastrada. Quem não tem o ano aparece numa linha à parte (corrija em **Cadastro incompleto**); honorários e beneméritos sem turma, em outra;
- **ativos por cidade** onde moram (as dez mais frequentes, o resto somado);
- **entradas e saídas por ano**: entradas pela data de admissão; desligados e falecidos pela data da situação.

**Imprimir quadro** abre a mesma informação numa folha A4, para imprimir ou salvar em PDF.

**Lista nominal.** Só **gerentes** e **administradores** veem este relatório: ele traz dados pessoais de todos os associados. Filtre por **situação** (abre nos ativos; há a opção "Todas"), **categoria**, **turma** ou busque por nome, matrícula ou CPF. A tela mostra matrícula, nome, CPF, categoria, situação, data de adesão ("Associado desde"), nascimento, telefone, e-mail, cidade e turma. O nome abre a ficha.

- Na **tela** o CPF aparece mascarado (\*\*\*.982.247-\*\*).
- **Imprimir** abre uma folha A4 deitada com o CPF completo e o endereço, e o aviso de documento com dados pessoais.
- **Baixar planilha (CSV)** traz tudo, em colunas: nome de guerra, posto, endereço completo, CEP e número de aluno também.
- Cada impressão e cada planilha ficam no **Histórico de atividades**, com os filtros usados e quantos associados saíram (sem o texto da busca).

Use a lista só para a gestão da associação (cadastro, cobrança, convocação). Não a envie por WhatsApp ou e-mail aberto, não a deixe em computador compartilhado e descarte o papel triturando. Para divulgar alguma coisa aos associados, use os outros relatórios, que não trazem dados pessoais.

**Turmas.** Cada turma do NPOR com o **ano**, o **nome** e quantos associados tem: ativos, licenciados, desligados, falecidos e o total. Conta pelo **Ano do NPOR** da ficha, como a página Turmas do site (lá aparecem só os ativos). A lista junta:

- as turmas cadastradas em **Memória → Turmas**, mesmo as que ainda não têm associados. As não publicadas aparecem marcadas; o nome abre a turma para editar;
- os anos que têm associados mas **nenhuma turma cadastrada**, em destaque: esses associados não aparecem no site até a turma ser cadastrada. A página traz o link para cadastrar.

No alto: turmas cadastradas, ativos em turmas, anos sem turma cadastrada e ativos sem Ano do NPOR. **Imprimir** abre a tabela numa folha A4; **Baixar planilha (CSV)** traz a mesma tabela. Só contagens, sem nomes, por isso não entram no histórico.

**Lista para assembleia.** Mostra quem tem **direito a voto** numa data, pelas regras do Estatuto:

- votam os associados **ativos** das categorias **Fundador**, **Efetivo** e **Benemérito** (Art. 23, § 2º), **em dia com a anuidade** na data da assembleia (Art. 11 e 18);
- marque **É eleição** quando for votar a diretoria: aí só valem os pagamentos feitos até **30 dias antes** da data (Art. 55, § 3º). Quem pagou depois disso aparece em "Sem direito a voto";
- só conta pagamento **confirmado** pela tesouraria. Se houver comprovante aguardando conferência, a página avisa com os nomes: confira em **Anuidades** antes de imprimir;
- quem não vota aparece à parte, com o motivo (categoria ou anuidade). Pode participar da assembleia, sem votar.

Escolha a data e clique em **Imprimir lista de presença**: abre uma folha A4 com os que votam (com espaço para assinatura), os que não votam e linhas em branco para outros presentes. Use o botão **Imprimir** da folha, ou salve em PDF pelo navegador. A folha não traz CPF nem outros dados pessoais. **Baixar planilha (CSV)** traz a mesma lista para o Excel, com a coluna "Direito a voto" e o motivo. O total de quem vota serve para conferir o quórum e para o edital (Art. 25 e 57). Antes de 2027, quando a cobrança começa, todos os fundadores, efetivos e beneméritos ativos aparecem em dia.

**Cadastro incompleto.** Lista os associados **ativos** com dados faltando na ficha e diz só **o que falta**, nunca o valor dos dados. As abas filtram por pendência, com a quantidade de cada uma:

| Pendência | O que atrapalha |
|---|---|
| Sem Ano do NPOR | Fica fora da contagem da turma, do carômetro e de "Minha turma". Não vale para honorários e beneméritos. |
| Sem número de aluno | Fica sem o "Al" e fora da ordem no carômetro. Só para quem tem Ano do NPOR. |
| Sem foto | Carteirinha e carômetro sem foto. |
| Sem data de nascimento | Fica fora dos aniversariantes. |
| Sem telefone / Sem e-mail | Sem WhatsApp para contato; não recebe os e-mails do sistema. |
| Sem acesso ao site | Não entra na área do associado. Crie o acesso pela ficha (seção 5.5). |
| Categoria fora do Estatuto | Provisório ou Veterano: escolha uma categoria do Estatuto (seção 5.3). |

Clique no nome para abrir a ficha e completar. **Baixar planilha (CSV)** traz uma coluna por pendência, marcada com "Falta", para dividir o trabalho na secretaria.

**Aniversariantes.** Escolha o mês e veja os associados **ativos** que fazem aniversário nele, por dia, com o dia e o mês (nunca o ano nem a idade). Clique no nome para abrir a ficha; o link **WhatsApp** abre a conversa com uma mensagem de parabéns já escrita. Cada nome traz uma marca:

- **Autorizou aparecer**: o associado ligou, na área dele, a opção de aparecer aos outros associados (a mesma das listas e do carômetro, seção 5.7);
- **Não vai para a folha**: não autorizou. Ele aparece aqui só para a equipe dar os parabéns.

**Imprimir lista** abre uma folha A4 com **só quem autorizou**: dia, posto e nome de guerra, nome e turma. Ninguém que não autorizou vai para o papel. A folha pode ser afixada no **mural da sede** e enviada (impressa ou salva em PDF) aos **grupos de WhatsApp da associação**: a política de privacidade e o texto da autorização na área do associado preveem esse uso. Não acrescente à lista nada além do que a folha traz (ano de nascimento, idade, foto, telefone) e não a envie a grupos de fora da associação. Cada impressão fica no **Histórico de atividades**. Quem não tem data de nascimento não aparece em nenhum mês: a página mostra quantos são, e eles estão em **Cadastro incompleto**.

**Filiações em números.** Escolha o período (**De** e **Até**; abre do começo do ano até hoje) e veja:

- **pedidos recebidos** no período, **aprovados** e **rejeitados** (pela data da decisão, então um pedido de dezembro aprovado em janeiro conta em janeiro);
- **dias até a decisão**: média, mediana e o maior prazo, do pedido à aprovação ou rejeição. Inclui os dias em que o pedido esperou a complementação do solicitante;
- **em aberto agora**, qualquer que seja o período: os **pendentes** (a vez é da secretaria) primeiro, do que espera há mais tempo ao mais recente, e depois os que **aguardam complementação** (a vez é do solicitante). Os dias contam desde quando o pedido passou a esperar: o envio, ou a resposta à complementação. Pendentes há **7 dias ou mais** ficam em vermelho. Clique no nome para abrir o pedido;
- **mês a mês**: recebidos, aprovados e rejeitados.

**Baixar planilha (CSV)** traz os pedidos recebidos no período: data, nome, Ano do NPOR, situação, data da última decisão e dias até ela. Sem CPF, e-mail ou telefone. Cada planilha fica no **Histórico de atividades**.

**Carteirinhas.** Mostra o que fazer com as carteirinhas (seção 5.6). No alto: quantas carteirinhas estão válidas, quantos ativos estão em ordem, quantos não têm carteirinha e quantos precisam de uma nova. As abas filtram por situação:

| Situação | O que fazer |
|---|---|
| Falta emitir | Associado ativo sem carteirinha válida. Emita na ficha; a lista avisa quando a ficha não tem foto. |
| Vencida | Passou da validade: emita uma nova. |
| Vence em breve | Vence nos próximos 60 dias (o associado já vê o aviso na área dele). Emita uma nova quando ele pedir, ou antes. |
| Desatualizada | Nome, matrícula, categoria, turma, arma ou foto mudaram depois da emissão. A lista diz o que mudou. Emita uma nova. |
| Suspensa pela anuidade | Anuidade vencida. Não precisa fazer nada: volta a valer quando o pagamento for confirmado. |
| Revogar (não está ativo) | Licenciado, desligado ou falecido com carteirinha ainda válida. Revogue na ficha, informando o motivo. |

Clique no nome para abrir a ficha e emitir ou revogar. A página não tem impressão nem planilha.

**Acessos dos associados.** Só **gerentes** e **administradores**. Mostra quem usa a área do associado no site. O sistema anota o **dia** em que cada associado entrou, uma vez por dia, mesmo que ele volte pelo "Lembrar de mim" sem fazer login. Não anota quais páginas abriu, a hora nem o IP. Cada registro fica **12 meses** e depois é apagado sozinho, como diz a política de privacidade.

No alto: ativos com conta, quantos entraram neste mês, quantos nos últimos 30 dias e quantos nunca entraram. A tabela traz cada associado ativo com o **último acesso** e os **dias de uso** nos últimos 30 e 90 dias; o nome abre a ficha. As abas separam:

| Situação | O que fazer |
|---|---|
| Usaram nos últimos 30 dias | Nada: estão usando. |
| Sem acesso há mais de 6 meses | Já entraram, mas não voltam. Vale um lembrete pelo botão **WhatsApp**, por exemplo antes do vencimento da anuidade. |
| Nunca entraram | Têm conta e nunca usaram. Talvez não tenham recebido o login ou a senha provisória: confira o e-mail na ficha e passe de novo. |
| Sem conta no site | Ativos sem conta ou com a conta bloqueada. Crie o acesso pela ficha (seção 5.5). |

A contagem por dia começou em 25/12/2026. Antes disso, o último acesso vem do último login guardado na conta. No fim da página, **Mês a mês** mostra quantos associados diferentes entraram em cada um dos últimos 12 meses. A página não tem impressão nem planilha.

---

## 6. Diretoria

### 6.1 Cargos

Menu **Diretoria → Cargos**. Lista os cargos (Presidente, Vice-presidente, Secretário, Conselho Fiscal etc.), o **grupo** de cada um (Diretoria executiva, Conselho fiscal) e as **vagas**.

**Vagas** é quantas pessoas ocupam o cargo no mesmo mandato. O padrão é 1. Para cargos com mais de uma pessoa, como conselheiros fiscais e suplentes, informe o número previsto no estatuto.

A ordem da lista (arraste pelo ícone de reordenar) é a ordem em que os cargos aparecem na página **Diretoria** do site.

### 6.2 Mandatos

Menu **Diretoria → Mandatos**.

1. Clique em **Novo mandato** e informe o período (**início** e **fim**) e, se houver, o **nome da chapa** (ex.: "AORE/RN unida, jamais será vencida"). O site monta o título sozinho a partir das datas, como **Mandato 2025–2026**: não repita os anos no nome da chapa. Sem nome de chapa, aparece só o título. Para aparecer "2019–2021", a data de fim precisa estar em 2021 (por exemplo, o dia da posse da diretoria seguinte).
2. Na parte **Composição**, clique em **Adicionar à diretoria** e escolha o **cargo** e o **associado**. Repita para cada cargo.
3. Marque o mandato como **em exercício**. **Só um mandato fica em exercício por vez**: marcar um novo encerra o anterior.

**Regras da composição:**

- Os cargos aparecem separados por grupo. Um cargo sem vaga livre aparece como **(ocupado)** e não pode ser escolhido. Cargos com mais de uma vaga mostram quantas ainda estão livres.
- Só aparecem **associados ativos**. Cada associado ocupa **um cargo por mandato**: quem já está na composição aparece desabilitado.
- **Acesso ao painel pelo cargo:** escolha **gerente**, **operador** ou nenhum. O acesso vale enquanto o mandato estiver em exercício. Se o associado ainda não tiver conta no site, o formulário avisa: o acesso só passa a valer quando ele tiver uma. Administradores não mudam de perfil.

A página **Diretoria** do site mostra automaticamente o mandato em exercício, na ordem dos cargos, e, embaixo, os **mandatos anteriores** (período e chapa). Enquanto o mandato não tiver ninguém, a página avisa que a composição será publicada em breve. Os acessos ao painel são ajustados sozinhos (seção 2).

---

## 7. Conteúdo do site

### 7.1 Notícias

Menu **Notícias → Notícias**.

**Escrever uma notícia:**

1. Clique em **Nova notícia**.
2. Preencha o **título** e o **texto**. O texto aceita negrito, listas, links e imagens.
3. Se quiser, escreva um **resumo**, que aparece na lista de notícias e quando o link é compartilhado. Em branco, o sistema usa o começo do texto.
4. Envie uma **imagem de capa** horizontal (formato 16:9, com pelo menos 1200 pixels de largura).
5. Escolha a **categoria** e a **situação**, e clique em **Salvar**.

**Situações de uma notícia:**

| Situação | Significado |
|---|---|
| **Rascunho** | Ainda em edição. Não aparece no site. |
| **Em revisão** | O autor (operador) terminou. Espera um gerente publicar. |
| **Publicada** | Está no site. |
| **Devolvida** | O gerente pediu ajustes. A observação aparece na notícia. |

**Para operadores:** quando terminar, mude a situação para **"Em revisão"** e salve. Um gerente vai publicar ou devolver com observações.

**Para gerentes e administradores**, pelo menu **⋮** da linha:

- **Publicar:** coloca no ar. Uma **data de publicação futura** agenda a notícia.
- **Devolver ao autor:** escreva o que ajustar.
- **Despublicar:** tira do site e a notícia volta a rascunho.
- **Destaque na página inicial:** a notícia aparece com destaque no início do site.

> Depois de publicada, **evite mudar o endereço (identificador)** da notícia: links já compartilhados no WhatsApp deixam de funcionar.

### 7.2 Categorias de notícias

Menu **Notícias → Categorias**. Crie ou renomeie as categorias, como "Eventos" ou "Comunicados", e escolha a cor da etiqueta. Também é possível criar uma categoria direto na tela da notícia.

### 7.3 Galeria de fotos

Menu **Memória → Galeria**.

1. **Novo álbum:** informe o nome, o **ano**, a data do evento e uma descrição curta.
2. Salve e, na parte **Fotos**, clique em **Enviar fotos**. Dá para mandar **até 40 fotos de uma vez**, com até 4 MB cada. O sistema reduz e otimiza as imagens sozinho.
3. Em cada foto, você pode escrever uma **legenda** de até 1.000 caracteres. Use **Enter** para separar o contexto da lista de nomes, por exemplo "Da esquerda para a direita: …". O site respeita essas quebras de linha.
4. A opção **Publicado no site** já vem ligada. Desligue enquanto o álbum não estiver pronto. Na lista de álbuns, a chave **No site** liga e desliga rapidamente.

**Como os álbuns aparecem no site.** A página **Galeria** separa os álbuns em **Turmas do NPOR** e **Eventos e acervo**, do **ano mais recente para o mais antigo**, com busca (por turma, evento ou ano), filtro por ano e botões para mostrar só um dos grupos. Cada álbum mostra o ano num selo sobre a capa. O sistema descobre o ano e o grupo sozinho:

- **Ano:** o campo **Ano** do álbum (para álbum de turma, o ano da formação). Se ficar vazio, vale o ano da turma que usa o álbum (campo **Álbum da galeria**, na turma) e, por último, o ano da **data do evento**. Álbum sem nenhum deles (ex.: "Acervo histórico") fica no fim. A lista de álbuns do painel mostra a coluna **Ano**. Os álbuns que já existiam em 25/12/2026 receberam o ano sozinhos, pela turma ligada ou pelo ano no começo do nome; confira na lista.
- **Grupo:** é de **Turmas do NPOR** o álbum ligado a uma turma ou com a palavra "Turma" no nome; os demais vão para **Eventos e acervo**.
- **Ordem da lista do painel** (arrastar pelo ícone ⇅): vale só entre álbuns do mesmo ano.

Como o ano aparece no selo da capa e no topo da página do álbum, ele **não precisa estar no nome**: "Turma Humaitá" com o ano 1985 fica melhor que "1985 - Turma Humaitá". Renomear um álbum não muda o endereço dele (`/galeria/...`), então links já compartilhados continuam funcionando. Mantenha a palavra **Turma** no nome dos álbuns de turma. A **data do evento** é a da solenidade ou do encontro; não use a data em que as fotos foram enviadas.

No site, cada foto abre num visualizador com a legenda embaixo e as miniaturas do álbum. O botão **Ampliar** mostra só a foto, com zoom para ver detalhes. O endereço indica a foto aberta, por exemplo `…/galeria/acervo-historico#foto-3`. Mande esse link para abrir direto aquela foto, com a legenda.

### 7.4 Documentos oficiais

Menu **Memória → Documentos**. Estatuto, atas, ofícios, formulários, arquivos da marca etc., organizados em **pastas**.

**Cadastrar um documento:** clique em **Novo documento** e preencha:

1. **Título** (o **Identificador** é preenchido sozinho e vira o nome do arquivo ao baixar).
2. **Pasta**. Para criar uma pasta nova sem sair da tela, use o **+** ao lado do campo.
3. **Resumo** (opcional): aparece abaixo do título e entra na busca do site.
4. O **arquivo** (PDF, imagem, Word ou Excel, até 20 MB) **ou** um **link externo**.
5. **Quem vê**:

| Opção | Onde aparece |
|---|---|
| **Público** | Página **Institucional → Documentos**, para qualquer pessoa. O Guardião também conhece esses documentos. |
| **Só associados** | Só na **área do associado**, na página **Documentos**, para associados **ativos**. Quem abrir o endereço sem ter entrado é levado ao login. Bom para atas e relatórios internos. |
| **Oculto** | Só aqui no painel. Use para rascunhos e documentos antigos que saíram do site. |

6. **Data do documento**: a lista mostra os mais recentes primeiro e o site tem filtro por ano.

> **Link externo não é protegido.** Um documento "Só associados" com **link externo** (Google Drive, por exemplo) só aparece na área do associado, mas o link em si abre para qualquer pessoa que o tiver. Para proteger de verdade, envie o arquivo.

Na lista do painel, filtre por **Pasta**, **Quem vê** e **Ano**, e busque pelo título ou resumo. O botão **Abrir** mostra o arquivo (a equipe abre qualquer um, até os ocultos). Para trocar o arquivo, edite o documento e envie o novo: o antigo é apagado.

**No site**, os documentos aparecem agrupados por pasta, com busca, filtro de pastas, de **formato** (PDF, Word, Imagem...) e de **ano**. Cada linha mostra formato, tamanho e data.

**Pastas:** em **Memória → Pastas de documentos** você renomeia as pastas e define a ordem em que aparecem no site (arraste pelo ícone ⇅). Pasta sem documento visível não aparece. Uma pasta só pode ser excluída depois de vazia: mova os documentos para outra pasta antes.

**Estatuto Social.** O PDF registrado do Estatuto fica aqui, como documento **Público**. O texto do Estatuto, com busca e impressão, é cuidado em **Administração → Estatuto** (seção 10.2), onde a versão em vigor aponta para esse PDF.

**Pasta de prestação de contas.** Ao editar uma pasta, ligue **Pasta de prestação de contas** (por exemplo, numa pasta "Prestação de contas"). Os documentos dela marcados como **Público** ou **Só associados** aparecem também na página **Prestação de contas** da área do associado, em **Relatórios da tesouraria** (os 6 mais recentes). Publique ali os balancetes, o relatório anual da tesouraria e o parecer do Conselho Fiscal. Documentos ocultos continuam só no painel. Na lista de pastas, o ícone de cédulas mostra qual está marcada.

### 7.5 Patrocinadores e apoiadores

> **A seção está oculta no site.** Desde 21/12/2026, a seção **Patrocinadores e parceiros** da página inicial só aparece quando a configuração do servidor tem `SITE_SHOW_SPONSORS=true` (no arquivo `.env`). Enquanto isso, os patrocinadores podem ser cadastrados e preparados normalmente aqui no painel: nada aparece para os visitantes, nem nas respostas do Guardião. Para exibir, peça a quem administra o servidor para ligar a opção; vale no próximo acesso, sem publicar de novo.

Menu **Site e contato → Patrocinadores**. Nome, descrição, logotipo e banner. Se o apoio for só temporário, desligue **Exibir no site** em vez de apagar.

**Logo nivelada automaticamente.** Ao salvar, o sistema trata a logo para ela ficar do mesmo tamanho das outras no site:

- **fundo de cor sólida** (branco, cinza, preto...) vira transparente, inclusive no miolo das letras (o meio do "a", do "o", do "B"). Áreas grandes da mesma cor dentro do desenho ficam, porque podem fazer parte da logo;
- as **margens vazias** são recortadas;
- a logo vai para uma moldura padrão, com o tamanho ajustado pelo **peso visual**: uma logo larga fica mais baixa e uma quadrada maior, e lado a lado parecem do mesmo tamanho.

Fundo de foto, degradê ou textura não sai: nesses casos, peça ao patrocinador a logo em **PNG com fundo transparente** (ou SVG). Também não é limpa a "sujeira" em volta de uma logo mal recortada; se aparecer, peça um arquivo melhor.

**Fundo da logo no site: Claro ou Escuro.** Escolha **Escuro** para logos brancas ou feitas para fundo preto: o cartão no site fica oliva-escuro, com cantoneiras douradas. As demais ficam no cartão branco (**Claro**, o padrão). Na lista do painel, a miniatura já aparece com o fundo escolhido.

Logos cadastradas antes de 24/12/2026 não foram tratadas. Para nivelar essas, reenvie a logo no patrocinador, ou peça a quem administra o servidor para rodar `php artisan patrocinadores:nivelar-logos` (o arquivo original fica guardado no servidor).

Na página inicial, cada patrocinador aparece num cartão só com a logo. Os contatos preenchidos em **Contatos e redes sociais** (site, Instagram, Facebook, WhatsApp, TikTok, YouTube, LinkedIn, telefone e e-mail) aparecem como botões na ficha que abre ao clicar na logo. Quem não tem site pode ter só as redes. Campo vazio não vira botão. **Telefone** e **e-mail** aparecem escritos no próprio botão (ex.: "(84) 3200-0000") e são **copiados** ao clicar, com o aviso "Telefone copiado" ou "E-mail copiado": no celular, o clique também abre o discador ou o app de e-mail; no computador, onde muitas vezes nada abre, o visitante já tem o contato para colar. O e-mail já vem com o assunto *"Contato pelo site da AORE/RN"*.

- **Instagram, Facebook, TikTok e YouTube:** pode pôr só o perfil (`@padaria` ou `padaria`) ou o endereço completo.
- **Site e LinkedIn:** endereço completo, começando com `https://`.
- **WhatsApp e telefone:** com DDD; o site acrescenta o +55.
- **Mensagem do WhatsApp:** texto que já vem escrito quando o visitante abre a conversa (ele pode mudar antes de enviar). Em branco, vale o padrão: *"Olá! Encontrei {nome} no site da AORE/RN e gostaria de mais informações."* Escreva `{nome}` onde quiser o nome do patrocinador.

A **ficha do patrocinador** mostra o banner no alto (horizontal, 3:1), a logo, o nome, a descrição e os botões de contato com o nome de cada rede. Sem banner, a ficha abre sem ele.

### 7.6 Mensagens do formulário de contato

Menu **Site e contato → Mensagens do site**.

- As mensagens **não lidas** aparecem em **negrito**. Ao abrir, passam a lidas.
- A mensagem abre como uma conversa: em cima, **Mensagem recebida** (quem escreveu, quando, e-mail, telefone, assunto e texto); embaixo, **Resposta enviada** (quando, quem respondeu e o texto) ou **Ainda sem resposta**.
- **Responder por e-mail** (no rodapé da mensagem aberta) abre um formulário com o assunto já preenchido ("Re: …") e um começo de texto com a sua assinatura. Escreva a resposta e clique em **Enviar resposta**.
  - A resposta sai pelo **e-mail do site** (o mesmo dos avisos de filiação), com a mensagem original citada embaixo. Uma cópia fica na pasta **Enviados** desse e-mail, e a pessoa responde direto para ele.
  - Funciona em qualquer computador ou celular: não precisa de programa de e-mail instalado.
  - Enviada a resposta, as janelas fecham e você volta à lista, onde a mensagem passa a mostrar **Respondida**. Ao abri-la de novo, a resposta aparece embaixo da mensagem. O envio também entra no **Histórico de atividades**.
  - Se o servidor de e-mail recusar o envio, aparece um aviso e o formulário continua aberto com o seu texto: tente de novo em alguns minutos.
  - Para responder de novo, use **Responder de novo**: o painel guarda só a última resposta.
- Os filtros **Lidas / Não lidas** e **Respondidas / Sem resposta** ajudam a organizar.

### 7.7 Turmas do NPOR

Menu **Memória → Turmas do NPOR**. Alimenta a página **Turmas** do site: as turmas formadas pelo NPOR do 16º BI Mtz, por década, da mais recente para a mais antiga, **uma linha por turma** (ano, denominação, quantos associados e se tem foto e álbum). A turma que tem foto, texto ou álbum abre ao clicar e mostra a foto (que amplia ao ser clicada), o texto e o botão **Fotos da turma**. Um link como `aorern.org/turmas#turma-2010` abre direto a turma daquele ano. Turma sem denominação aparece como "Turma 2010".

1. **Nova turma:** informe o **ano de formação** e, se houver, a **denominação ou o patrono** (ex.: Turma Tiradentes).
2. Envie uma **foto da turma** (de preferência na horizontal) e escreva um **texto** curto: comandante, número de formandos, fatos marcantes.
3. Se a turma tiver um álbum na galeria, escolha-o em **Álbum da galeria**. O site mostra o link **Fotos da turma**.

**A contagem de associados é automática.** O sistema conta os associados com a situação **Ativo** cujo **Ano do NPOR**, no cadastro, é igual ao ano da turma. O site mostra só **quantos** são, nunca os nomes. Ficam de fora da contagem:

- quem está **licenciado**, **desligado** ou **falecido**;
- quem está com o **Ano do NPOR** em branco. O campo é opcional porque sócios honorários e beneméritos não têm ano de formação. Para um ex-aluno do NPOR, preencha o ano ao cadastrar pelo painel: o pedido de filiação já traz o ano, mas o cadastro direto não. Sem o ano, ele também não aparece na turma do carômetro nem em "Minha turma".

Se uma turma mostrar menos associados do que deveria, ative a coluna **NPOR** na lista de **Associados** (ícone de colunas, acima da tabela) e procure quem está com o ano vazio ou errado.

**Anos sem turma cadastrada também aparecem.** Se houver associados ativos de um ano sem turma cadastrada, o ano aparece mesmo assim, só com a contagem. Para esconder um ano, cadastre a turma e desligue **Publicada no site**.

---

### 7.8 Datas militares

O bloco "Datas militares" da página inicial mostra sozinho as quatro próximas datas, com a contagem de dias. A lista tem o Dia do Magistério Militar (8 de fevereiro, Marechal Trompowsky), a Tomada de Monte Castello (21 de fevereiro, FEB, 1945), o Dia do Exército, os dias das Armas e Serviços com seus patronos (Infantaria, Cavalaria, Artilharia, Engenharia, Comunicações, Intendência, Saúde, Material Bélico, QEM), o Dia do Soldado, o do Reservista, o **Dia do Oficial da Reserva** (4 de novembro, Ten Cel Correia Lima), a Patrona da Família Militar (Dona Rosa da Fonseca, 18 de setembro), o **aniversário da AORE/RN** (10 de dezembro, fundada em 1993, com a contagem de anos feita sozinha) e datas cívicas como a Independência e a Proclamação da República. A lista não fica no painel: está no arquivo `config/military_dates.php`. Para incluir uma data (por exemplo o aniversário do 16º BI Mtz), peça ao responsável técnico que acrescente uma linha com mês, dia, nome e uma frase curta.

### 7.9 Guardião, o assistente virtual do site

No canto de baixo das páginas públicas do site aparece o botão **"Dúvidas? Fale com o Guardião"** (no celular, só o rosto dele, com o selo "IA"). Ele não aparece na tela de entrada nem na área do associado (carteirinha e carômetro incluídos): ali o associado já tem o caminho na tela, e o Guardião não conhece os dados de quem está logado. O Guardião é uma **inteligência artificial** (da empresa Anthropic) que responde, por escrito, dúvidas gerais de visitantes sobre a AORE/RN. Ele não é uma pessoa da associação e diz isso quando perguntam.

**Ele só sabe o que está publicado no site.** O conteúdo que ele usa é atualizado sozinho, a cada pergunta, a partir do que a equipe lança no painel:

| O Guardião conhece | De onde vem |
|---|---|
| A diretoria em exercício (cargo, posto e nome de guerra) | **Diretoria → Mandatos**, o mandato **Em exercício** |
| As turmas do NPOR | **Turmas do NPOR**, só as marcadas **Publicada no site** |
| As 15 notícias mais recentes (título, data e resumo) | **Notícias** com situação **Publicada** |
| Os documentos oficiais (título, pasta, data e resumo) | **Documentos** marcados como **Público** (os "Só associados" e ocultos ele não vê) |
| O **Estatuto Social** inteiro: responde citando o artigo e o link dele | **Administração → Estatuto**, a versão **Em vigor no site** (rascunhos não entram) |
| Os patrocinadores | **Patrocinadores** com **Exibir no site** ligado |
| Missão, valores, visão, NPOR, canções, links, como se filiar e contatos | Textos fixos do site (mudam só com o responsável técnico) |

Rascunhos, notícias agendadas para o futuro e conteúdo despublicado ficam de fora. **Manter o site em dia é manter o Guardião em dia:** se ele não sabe responder algo que deveria saber, o caminho é publicar essa informação no site.

**O que ele não faz, de propósito:**
- **Não tem acesso ao painel:** cadastros, pedidos de filiação, carteirinhas e mensagens. Para saber a situação de um pedido, ele indica a página **Acompanhar filiação**; para o resto, o contato da secretaria.
- **Não informa valores** nem prazos que não estejam no site. A anuidade ele explica pelo Estatuto (1/10 do salário mínimo, vence em 31/03) e, com o salário mínimo configurado, informa o valor em reais.
- **Sobre o Estatuto, só diz o que o texto diz:** cita o artigo, lembra que vale o registrado em cartório e, em casos pessoais (punição, exclusão, elegibilidade) ou dúvida de interpretação, encaminha à secretaria ou à Diretoria.
- **Não fala em nome do Exército nem da diretoria**, não dá orientação jurídica nem sobre convocação ou situação militar de alguém, e **não opina sobre política**.
- **Não guarda dados pessoais:** se o visitante escrever CPF, telefone ou senha, ele pede para não enviar por ali e indica o formulário de contato ou o WhatsApp.

**As conversas não ficam guardadas.** Duram só enquanto o visitante está no site e **não aparecem no painel**: a equipe não lê o que foi perguntado. A Política de Privacidade explica isso ao visitante.

**Limites contra abuso e gasto:** cada visitante pode fazer até 6 perguntas por minuto e 40 por dia, e o site todo responde até 300 perguntas por dia. Passado o limite, o Guardião pede que a pessoa use o formulário de contato ou o WhatsApp.

**Saudação:** ao abrir, o Guardião se apresenta e oferece três perguntas prontas ("Como me filiar?", "Quem pode votar?", "Como funciona a anuidade?"), que somem depois da primeira pergunta e voltam em **Nova conversa**. Sem Estatuto publicado, a saudação não o menciona e as sugestões mudam.

**Ligar, desligar e custo:** o Guardião não tem configuração no painel. Quem liga, desliga e acompanha o gasto (há um teto mensal definido na conta da Anthropic) é o **responsável técnico**.

### 7.10 Links úteis

Menu **Site e contato → Links úteis**. Alimenta a página **Institucional → Links úteis** do site, uma lista separada em grupos (ex.: AORE/RN, Exército e Defesa, AOREs do Brasil), com busca e botões de filtro por grupo. O número de **Referências selecionadas**, no topo da página, conta os links sozinho.

1. **Criar link:** informe o **título** (ex.: *AORE/PE · Recife*), escolha o **grupo** e cole o **endereço** completo, começando com `https://`. Para uma página deste site, comece com `/` (ex.: `/contato`). A **descrição** é opcional: uma frase curta sobre o que a pessoa encontra lá.
2. **Grupo novo:** use o **+** ao lado do campo **Grupo**, sem sair do formulário.
3. **Ordem:** dentro de cada grupo, os links aparecem no site na ordem da lista do painel. Para mudar, clique no ícone ⇅ no alto da tabela e arraste as linhas; filtre por grupo para facilitar quando a lista estiver grande.
4. **Tirar do ar por um tempo:** desligue **No site** em vez de excluir.

Ao lado de cada link o site mostra para onde ele leva (ex.: `eb.mil.br`, `gov.br/defesa`, `@16bimtz · instagram.com`), para o visitante saber antes de clicar.

**Grupos de links** (logo abaixo de Links úteis, no menu): renomeie e use o ícone ⇅ para mudar a ordem em que os grupos aparecem no site. Grupo sem nenhum link visível não aparece. Um grupo só pode ser excluído depois que os links dele forem movidos para outro grupo ou excluídos.

**Confira antes de publicar:** só cadastre endereços conferidos (por exemplo, o site ou o perfil oficial de outra AORE). O botão **Ver no site**, no alto da lista, abre a página para conferir.

### 7.11 Hinos e canções

Menu **Memória → Hinos e canções**. Alimenta a página **Institucional → Hinos e canções** do site (`aorern.org/hinos-e-cancoes`), separada em **Hinos** e **Canções militares**. Cada canção tem a sua página, com o áudio (se houver), a letra e o botão **Imprimir a letra**. Os quatro hinos nacionais (Nacional, à Bandeira, da Independência e da Proclamação da República) já vêm cadastrados, com a letra oficial da Presidência da República e ainda sem áudio. A **Canção do NPOR** e a **Canção da AORE/RN** continuam só nas páginas institucionais delas: não as cadastre aqui.

1. **Nova canção:** informe o **título**, o **grupo** e os autores da **letra** e da **música**. **Sobre a canção** é opcional: um pouco da história, que aparece acima da letra.
2. **Letra:** copie da fonte oficial, **sem mudar nada**. Uma **linha em branco** separa as estrofes. Para dar título a uma estrofe, escreva-o entre colchetes na primeira linha dela, como `[Parte II]`. Estrofe com o título `[Estribilho]` ou `[Refrão]` aparece destacada, com um filete dourado; repita o título a cada vez que o estribilho volta. Indicações de canto entre parênteses, como `(bis)`, saem em itálico.
3. **Fonte da letra:** o endereço da página oficial ou a publicação de onde a letra foi copiada. Aparece embaixo da letra.
4. **Áudio:** envie um **MP3** de até 12 MB e escreva o **crédito da gravação** (quem gravou e, se for o caso, a autorização). Em vez do arquivo, ou além dele, pode colar o **link de um vídeo** em canal oficial; ele abre fora do site.
5. **Ordem:** dentro de cada grupo, as canções aparecem da menor para a maior ordem (os hinos usam 10, 20, 30 e 40). **Publicada no site** desligada guarda a canção só no painel.

**Direitos autorais.** Os hinos nacionais (letra e música) são de domínio público. Já a **gravação** tem dono, mesmo de um hino: só envie áudio gravado pela própria AORE/RN, de domínio público ou com autorização de quem gravou. Muitas **canções militares** ainda têm direitos de autor, que duram até 70 anos depois da morte do autor. Antes de publicar uma, confira a autoria. Na dúvida, publique só a letra com a fonte e use o **link de vídeo** do canal oficial do Exército no lugar do MP3.

## 8. Imagens: dicas rápidas

- **Capa de notícia:** horizontal, 16:9, com pelo menos 1200 px de largura.
- **Foto de associado:** quadrada, rosto no centro, fundo neutro.
- **Logotipo de patrocinador:** de preferência com fundo transparente; fundo de cor sólida é removido sozinho (seção 7.5).
- **Não use fotos de internet sem permissão.** Fotos de tropa devem ser do **Exército Brasileiro**, com licença livre (veja o manual de identidade visual).
- O sistema converte e reduz as imagens automaticamente. Não é preciso editar antes.
- **Para trocar uma imagem**, remova a atual no campo (botão **×**), envie a nova e clique em **Salvar**. A imagem antiga é apagada sozinha depois que a nova é gravada. Se a prévia não aparecer, recarregue a página (F5).

---

## 9. Meu perfil e segurança

Clique no seu avatar (canto superior direito) → **Meu perfil e segurança**. Ali você:

- muda **nome**, **e-mail** e **foto**;
- troca a **senha** (digite a atual e a nova duas vezes);
- vê ou gera novos **códigos de recuperação** da verificação em duas etapas.

---

## 10. Usuários, histórico e Estatuto (somente administrador)

Menu **Administração → Usuários**.

- **Novo usuário:** nome, e-mail, senha e **perfil** (seção 2).
- **Conta ativa:** desligue para **bloquear** o acesso de alguém sem apagar a conta. A pessoa deixa de entrar no site e no painel.
- **Zerar 2FA:** use quando a pessoa perdeu o celular e os códigos de recuperação. No próximo acesso, ela cadastra o aplicativo de novo.
- A coluna **Último acesso** mostra quando a pessoa entrou pela última vez.

> **Lembre-se:** membros da diretoria em exercício recebem o perfil do cargo automaticamente. Não é preciso mudar o perfil deles à mão.

### 10.1 Histórico de atividades

Menu **Administração → Histórico de atividades** (só administradores). Mostra **quem fez o quê no painel**, do mais recente para o mais antigo:

- **Entradas:** quem entrou e saiu do painel, e as **tentativas de entrada recusadas** (com o e-mail digitado; a senha nunca é guardada).
- **Cadastros:** o que a equipe **criou, alterou ou excluiu** em associados, filiações, carteirinhas, diretoria, notícias, galeria, documentos, turmas, links úteis, patrocinadores, mensagens e usuários.
- **Ações com nome próprio:** aprovar, recusar ou pedir complemento de filiação; emitir e revogar carteirinha; publicar, tirar do ar e devolver notícia; publicar versão do Estatuto; trocar senha, mudar perfil e zerar 2FA de usuário.
- **Consultas a dados pessoais:** abrir a ficha de um associado ou um pedido de filiação.

Cada linha traz **quando**, **quem** (com o perfil), **o que** (e em qual registro), os **detalhes** e a **origem** (IP e aparelho, como "Chrome no Android").

- Em **Detalhes**, situação, perfil, publicação, categoria, matrícula, datas e vagas aparecem com **antes → depois**. **Dados pessoais** (CPF, RG, telefone, e-mail, nomes dos pais, textos, fotos) aparecem só pelo nome do campo, **sem o conteúdo** (LGPD).
- Em **vermelho**, os alertas: tentativa de entrada recusada, 2FA zerado e exclusão de associado, de filiação ou de usuário.
- **Filtros:** período (padrão: últimos 30 dias), tipo, pessoa e "só alertas". O **Tipo** segue os grupos do menu: Entradas no painel; Associados, filiações, carteirinhas e anuidades; Diretoria; **Notícias** (notícias e categorias); **Memória e Estatuto** (galeria, turmas do NPOR, documentos, pastas e versões do Estatuto); **Site e contato** (mensagens, links úteis, grupos de links e patrocinadores); Usuários e perfis.
- Ficam de fora as ações do **público** (pedido de filiação e mensagens pelo site) e as do **associado** na área dele.
- Os registros **não podem ser editados nem apagados** pelo sistema.

### 10.2 Estatuto Social

Menu **Administração → Estatuto** (só administradores). Guarda o **texto do Estatuto** que aparece no site em
**Institucional → Estatuto Social** (`/institucional/estatuto`), com **uma versão por reforma**.

| Situação | O que significa |
|---|---|
| **Rascunho** | Não aparece no site. Só a equipe vê, pelo botão **Ver** ou **Pré-visualizar**. |
| **Em vigor no site** | A versão publicada mais recente: é a que o site mostra. |
| **Anterior** | Versão que já valeu, guardada para consulta. |

- **Publicar:** a versão passa a aparecer no site no lugar da atual, que vira **Anterior**. Confira o texto com o
  documento registrado antes. A publicação entra no histórico de atividades.
- **Reforma aprovada em assembleia:** abra a versão em vigor e use **⋮ → Nova versão a partir desta**. O texto é
  copiado como rascunho; lance as mudanças, preencha a data da assembleia, a do registro e o resumo em **O que mudou**,
  e publique depois do registro em cartório.
- **Correção de digitação** na versão em vigor: edite e salve; a mudança aparece no site na hora.
- **PDF registrado:** escolha o documento cadastrado em **Memória → Documentos** (o original digitalizado). Ele só
  aparece no site se o documento for **público**.
- **Como escrever o texto:** um parágrafo por linha.
  - `## CAPÍTULO I — Dos Objetivos` abre um capítulo, com o rótulo e o título separados por travessão (—);
  - uma linha que começa com `**Art. 4º**` (ou `**Artigo 43**`) abre um artigo e ganha endereço próprio
    (`/institucional/estatuto#art-4`), usado no sumário e no botão de copiar o link;
  - `# TÍTULO` abre uma parte (ex.: "DA ASSOCIAÇÃO E SEUS FINS");
  - `---` separa o fecho (local, data e assinaturas);
  - para começar uma linha com traço (listas do Art. 47 e 79), escreva `\-`.

**No site**, a página tem sumário por capítulo, **busca** (palavra ou número do artigo), link de cada artigo e o botão
**Imprimir ou salvar em PDF**, que gera uma versão em A4 com capa (marca, nome da versão, datas, cartório e QR code
para a página online), sumário, cada capítulo em página nova e o número das páginas no rodapé. Um aviso lembra que o texto é
de referência: **vale o Estatuto registrado em cartório**.

> O texto em vigor é a transcrição do Estatuto de 2015, publicada em 23/12/2026. Ela mantém a redação do original, inclusive
> deslizes do documento registrado (o capítulo da reforma numerado "XIII", alíneas do Art. 13 que pulam de d para i).
> Corrija-os só se a Diretoria decidir; o texto do site deve seguir o registrado.

---

## 11. E-mails que o sistema envia

Todos saem do endereço oficial **aorern.oficial@gmail.com**, com a identidade visual da AORE/RN.

| Quando | Para quem | Assunto |
|---|---|---|
| Alguém pede filiação | Solicitante | Confirmação de recebimento |
| Alguém pede filiação | Secretaria | Nova solicitação de filiação |
| A secretaria pede complementação | Solicitante | O que falta enviar |
| O solicitante complementa | Secretaria | Filiação complementada |
| A filiação é aprovada | Novo associado | Boas-vindas, matrícula e como entrar |
| A filiação é rejeitada | Solicitante | Comunicação da decisão |
| Faltam 30 e 7 dias para vencer a anuidade (sem pagamento nem comprovante) | Associado | Valor, chave PIX e link para enviar o comprovante |
| O associado envia comprovante de anuidade | Secretaria | Comprovante de anuidade, com link para conferir |
| A tesouraria confirma o pagamento | Associado | Anuidade confirmada |
| A tesouraria recusa o comprovante | Associado | O motivo e o link para enviar outro |
| Alguém usa "Esqueceu sua senha?" | A própria pessoa | Link para nova senha |

Se um e-mail não chegar, peça para a pessoa olhar a **caixa de spam** ou **lixo eletrônico**.

### 11.1 Assinatura de e-mail da diretoria e da secretaria

Quem escreve em nome da AORE/RN pode montar a própria assinatura em **aorern.org/identidade-visual#assinatura**: preencha nome, cargo, celular (opcional) e e-mail, confira a prévia, clique em **Copiar assinatura** e cole no Gmail (**Configurações → Ver todas as configurações → Geral → Assinatura**). A assinatura traz a marca da AORE/RN e os links do site e do Instagram. Nada do que se digita fica gravado no site.

### 11.2 Busca do Google (Search Console)

O site publica sozinho a lista das páginas públicas em **aorern.org/sitemap.xml**: cada notícia publicada e cada álbum com fotos entram nela automaticamente, sem nada a fazer no painel. Rascunhos, área do associado e painel nunca aparecem. Quem cuida do site acompanha no Google Search Console por quais buscas as pessoas chegam e quais páginas estão no Google; o passo a passo da configuração está em `docs/google-search-console.md`.

### 11.3 Perfil da Empresa no Google

O quadro da AORE/RN na busca e no Google Maps (telefone, WhatsApp, site, horário, fotos e avaliações) é editado em **business.google.com**, com a conta Google da associação. Capa, logo e textos prontos ficam em **aorern.org/identidade-visual#perfil-google**, cada texto com o botão **Copiar**. O perfil não mostra o endereço da sede. Passo a passo: `docs/perfil-google.md`.

### 11.4 Estatísticas de visitas (Google Analytics)

Com o Google Analytics ligado, quem visita o site vê na primeira vez um aviso **"Cookies de medição"** com **Recusar** e **Aceitar**: só quem aceita é contado, e o aviso pode ser revisto pelo botão **Cookies** no rodapé. A área do associado, a tela de entrada e o painel nunca são medidos. Os números (visitas, páginas mais lidas, pedidos de filiação e contatos enviados, cliques no WhatsApp) ficam no site do Google Analytics, para quem tiver acesso à conta da AORE/RN. Configuração: `docs/google-analytics.md`.

---

## 12. Problemas comuns

| Problema | O que fazer |
|---|---|
| "Código inválido" ao entrar | Confira se a **hora do celular** está automática (Configurações → Data e hora). Digite o código antes que ele mude. |
| Não vejo um menu que outra pessoa vê | Seu perfil não dá acesso. Fale com o administrador. |
| Não consigo editar um associado ou filiação | Operadores só consultam. Peça a um gerente. |
| A notícia não aparece no site | Confira se a situação é **Publicada** e se a data de publicação não está no futuro. |
| A imagem não sobe | Confira o tamanho: até 4 MB por foto. Tente uma foto menor. |
| O painel pede login toda hora | Marque **"Lembre de mim"** na tela de login (não faça isso em computador compartilhado). |
| Saí sem salvar | As alterações se perdem. Sempre clique em **Salvar**. |
| O Guardião deu uma informação errada ou desatualizada | Confira no site a página do assunto (diretoria, turmas, notícias, documentos): ele repete o que está publicado. Corrija ou publique no painel e ele passa a responder certo na hora. Se o site estiver certo e ele continuar errando, avise o responsável técnico. |
| O Guardião responde "Não consegui responder agora" | Pode ser o limite diário do site (300 perguntas) ou uma falha passageira do serviço de IA. Se durar mais de um dia, avise o responsável técnico. |
| O botão do Guardião sumiu do site | Ele foi desligado. Fale com o responsável técnico. |

---

*Dúvidas que este manual não responde: fale com o administrador do sistema.*
