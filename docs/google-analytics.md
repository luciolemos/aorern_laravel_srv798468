# Google Analytics (GA4)

O GA4 mostra quantas pessoas visitam o aorern.org, por onde chegam e o que fazem: quais páginas
leem, quantas pedem filiação, quantas chamam no WhatsApp. Complementa o Search Console
(`docs/google-search-console.md`), que mostra só a busca do Google.

## Situação

Ligado na produção em **22/12/2026**.

| | |
|---|---|
| Conta | `AORE/RN` (separada das de outros sites) |
| Propriedade / stream | `aorern.org` / stream Web **AORE/RN**, `https://aorern.org` (ID da stream `16607137413`) |
| ID de medição | `G-NMPSD1RFG5` (não é segredo: aparece no código das páginas) |
| Retenção de dados | 14 meses |
| Google Signals | desligado |
| Search Console | vinculado |

Pendente: marcar `generate_lead` e `whatsapp_click` como eventos principais quando aparecerem na
lista (passo 3.3).

## Como funciona no site

- Ligado por `SITE_GA4_ID` no `.env` (o ID começa com `G-`). **Vazio = nenhum script do Google e
  nenhum banner**, como no desenvolvimento.
- **Nada do Google carrega antes do consentimento.** Na primeira visita aparece o aviso "Cookies de
  medição" com **Recusar** e **Aceitar**. Só no *Aceitar* o `gtag.js` é baixado.
- A escolha fica no navegador (`localStorage`, chave `aorern_analytics_consent`: `granted` ou
  `denied`). O botão **Cookies** no rodapé e o link na seção 8 da Política de Privacidade reabrem o
  aviso. Recusar depois de ter aceitado apaga os cookies `_ga` e recarrega a página sem o Google.
- **Não são medidas:** a tela de entrada, a área do associado (carteirinha e carômetro incluídos),
  a validação da carteirinha (o endereço leva o código dela) e o painel. Nelas não há banner.
- Sinais do Google (Signals) e personalização de anúncios vão desligados no próprio código.
- A Política de Privacidade passa a citar o Google Analytics sozinha quando o ID está preenchido.
- Código: `resources/js/analytics.js`, `resources/views/components/consent-banner.blade.php` e o
  layout `resources/views/components/layouts/site.blade.php`.

## Eventos enviados

| Evento | Quando | Parâmetros |
|---|---|---|
| `page_view` | cada página (automático) | — |
| `whatsapp_click` | clique em qualquer link do WhatsApp | `page_path` |
| `contact_click` | clique em link de e-mail ou telefone | `method` (`mailto`/`tel`), `page_path` |
| `generate_lead` | envio **aceito** pelo servidor | `form` = `contato` ou `filiacao`, `page_path` |

O `generate_lead` não dispara no clique do botão: só na página seguinte, quando o servidor aceitou a
mensagem ou o pedido de filiação (os barrados pelo antispam não contam). Downloads de PDF e cliques
para outros sites o próprio GA4 mede ("Medição otimizada", ligada por padrão).

## 1. Criar a propriedade (uma vez)

Use a mesma conta Google do Search Console, de preferência da associação.

1. Abra [analytics.google.com](https://analytics.google.com) → **Começar a medir** (ou, se a conta
   já tem o natalcode: **Administrador** → **+ Criar** → **Conta**). Crie uma **conta separada**
   chamada `AORE/RN`: assim dá para passar o acesso à Diretoria sem mostrar outros sites.
2. Propriedade: nome `aorern.org`, fuso **Brasil (GMT-03:00) São Paulo**, moeda **Real (R$)**.
3. Detalhes da empresa: categoria **Organizações sem fins lucrativos** (ou "Outros"), tamanho pequeno.
   Objetivos: "Entender o tráfego da Web" e "Gerar leads".
4. Plataforma: **Web** → URL `https://aorern.org`, nome do fluxo `aorern.org` → **Criar fluxo**.
5. Copie o **ID da métrica** (`G-XXXXXXXXXX`), no canto superior direito do fluxo. Não use as
   instruções de instalação que o Google mostra: o site já tem o código.

## 2. Ligar no site

O ID não é segredo (aparece no código da página), mas fica no `.env` da produção, que só se altera
por SSH. No terminal da Hostinger (confira que o prompt mostra `u586998430`):

```sh
cd ~/domains/aorern.org/public_html
cp .env .env.bak
[ -n "$(tail -c1 .env)" ] && echo >> .env
grep -q '^SITE_GA4_ID=' .env && sed -i 's/^SITE_GA4_ID=.*/SITE_GA4_ID=G-XXXXXXXXXX/' .env || echo 'SITE_GA4_ID=G-XXXXXXXXXX' >> .env
grep -n 'SITE_GA4_ID' .env
/opt/alt/php84/usr/bin/php artisan optimize:clear && /opt/alt/php84/usr/bin/php artisan route:cache && /opt/alt/php84/usr/bin/php artisan view:cache
```

Troque `G-XXXXXXXXXX` pelo ID. O `grep -n` deve mostrar a variável **numa linha só dela**; se
estiver tudo certo no site, apague a cópia (`rm .env.bak`). **Não** rode `php artisan config:cache`
(ver `CLAUDE.md`).

> **Atenção ao `.env`.** A terceira linha garante a quebra de linha no fim do arquivo. Sem ela, em
> 22/12/2026 o ID foi grudado no fim da linha da `ANTHROPIC_API_KEY`: o GA4 não ligou e o Guardião
> parou de responder. Para mexer em chaves e senhas use `nano .env`, e nunca mostre (`cat`, `grep`
> sem `cut`) nem cole o `.env` em conversas: se uma chave aparecer, troque-a.

## 3. Configurar no GA4 (uma vez)

Tudo em **Administrador** / **Administração** (engrenagem no canto inferior esquerdo). Os nomes
entre parênteses são os do GA4 em português de Portugal.

1. **Retenção de dados:** Coleta e modificação de dados (Recolha e modificação de dados) →
   **Retenção de dados** → **14 meses** (o padrão é 2). A Política de Privacidade fala em "no
   máximo 14 meses".
2. **Google Signals:** Coleta e modificação de dados → **Coleta de dados** (Recolha de dados) →
   bloco "Coleta de dados do Google Signals". Se mostra **Começar**/**Ativar**, já está desligado
   (o padrão em propriedades novas); se o interruptor estiver ligado, desligue. Não ative nada de
   anúncios nessa tela.
3. **Eventos principais:** Exibição de dados → **Eventos** → marque `generate_lead` e
   `whatsapp_click` como **evento principal**. Eles só aparecem na lista depois do primeiro disparo
   (até 24 h).
4. **Ver contato e filiação separados (opcional):** Exibição de dados → **Definições
   personalizadas** → **Criar dimensão personalizada**: nome `Formulário`, escopo **Evento**,
   parâmetro `form`. Depois, em Relatórios → Engajamento → Eventos → `generate_lead`, aparecem
   `contato` e `filiacao`.
5. **Ligar ao Search Console** (com a conta Google que verificou o domínio): Links de produtos
   (Ligações de produtos) → **Links do Search Console** → **Vincular** → Escolher contas →
   `aorern.org` → Confirmar → Próximo → stream **AORE/RN** → Próximo → **Enviar**.
   Para ver as buscas no GA4: Relatórios → **Biblioteca** → card "Search Console" → ⋮ →
   **Publicar** (aparece a seção Search Console no menu; os dados levam alguns dias).

O aviso "A recolha de dados não está ativa para o seu Website" some sozinho depois da primeira
visita de alguém que clicou em Aceitar (pode levar até 48 h).

### Não contar as próprias visitas

Nos seus navegadores e no celular, clique em **Recusar** no aviso (se já aceitou, use o botão
**Cookies** no rodapé). Faça isso depois de terminar os testes abaixo.

## 4. Testar

1. Abra o site numa **janela anônima** e clique em **Aceitar**.
2. GA4 → Relatórios → **Tempo real**: a visita aparece em segundos.
3. Clique num botão de WhatsApp e veja o `whatsapp_click` em Tempo real.
4. No navegador (F12 → Console): `localStorage.getItem('aorern_analytics_consent')` mostra a
   escolha; `localStorage.removeItem('aorern_analytics_consent')` e recarregar faz o aviso voltar.

## Trocar ou desligar

- Outra propriedade: troque o ID no `.env` e rode de novo a última linha do passo 2.
- Desligar: deixe `SITE_GA4_ID=` vazio e rode a mesma linha. Somem o script, o aviso e o botão
  Cookies, e a Política de Privacidade volta ao texto sem o Google.
