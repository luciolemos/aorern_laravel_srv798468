# Plano de deploy em produção (aorern.org)

Publicação do AORE/RN em `https://aorern.org`, na hospedagem compartilhada da Hostinger, com o
mesmo modelo usado no emotion-laravel: uma **GitHub Action** testa, monta o pacote (com
`vendor/` e `public/build/`), confere o servidor (**pré-voo**), envia **por SSH** só o que mudou
(rsync) e conclui o deploy no servidor (`php artisan deploy:concluir`: migrações e caches, com o
site em manutenção por alguns segundos). Nada de `git` nem `composer` na Hostinger.

## Situação hoje

| | Desenvolvimento | Produção |
|---|---|---|
| Endereço | `https://srv798468.hstgr.cloud/aorern-laravel` | `https://aorern.org` |
| Servidor | VPS `srv798468` | Hostinger compartilhada, conta `u586998430` |
| O que está no ar | Laravel (este projeto) | Página "Em breve" da Hostinger (nenhum site antigo) |
| Banco | `aorern_laravel` (MySQL da VPS) | `u586998430_aore`, usuário `u586998430_aore` (criado, vazio) |
| Branch | `main` | `producao` (a criar) → `producao-deploy` (cópia de cada pacote) |
| PHP | 8.4 | 8.3 ou 8.4 (o projeto aceita 8.3+), a definir no site |

O que facilita: o domínio já aponta para a Hostinger (DNS `145.79.x.x`) e não há site antigo a
preservar nem rotas antigas a redirecionar.

**Atenção:** a conta `u586998430` também hospeda o `natalcode.com.br` e os projetos de
demonstração. A chave SSH do deploy dá acesso à conta inteira; por isso a parte privada fica só
no GitHub, e o pré-voo recusa enviar para uma pasta que tenha outro projeto.

## Caminho do código

```
main (VPS, desenvolvimento) ──PR──▶ producao ──GitHub Action──▶ SSH/rsync ──▶ aorern.org
                                        └──▶ branch producao-deploy (cópia de cada pacote)
```

- O desenvolvimento continua na `main`, como hoje (commit e push direto).
- Publicar em produção = **pull request `main` → `producao`** e merge. Assim, um push na `main`
  nunca vai para o ar sem querer.
- Alternativa (como no emotion): `main` = produção e o trabalho numa branch `dev`. Muda o hábito
  atual de commitar direto na `main`, por isso não é a recomendada aqui.

## Decisões antes de começar

1. **Dados da produção.** Recomendado: **começar com o conteúdo do desenvolvimento**, que já é
   real (notícias, galeria, turmas, diretoria, associados, carteirinhas e contas). Cópia do banco
   + `public/uploads/` (8 MB hoje), feita uma vez, no dia da publicação (fase 3). Alternativa:
   banco vazio e cadastrar tudo de novo no painel.
2. **Chave da aplicação (`APP_KEY`).** Recomendado: **chave nova** na produção. Ela criptografa o
   2FA das contas; por isso, na cópia do banco, o 2FA é zerado e cada pessoa configura de novo no
   primeiro acesso (são 2 contas hoje). Guarde a chave fora do servidor: sem ela, o 2FA de todos
   fica ilegível.
3. **O desenvolvimento depois da publicação.** Ele guarda dados pessoais reais de associados
   (LGPD). Sugestão: depois da publicação, o desenvolvimento passa a usar dados fictícios e
   `MAIL_MAILER=log` (não envia e-mail de verdade para associados por engano).
4. **E-mail.** Mesmo SMTP de hoje (Gmail `aorern.oficial@gmail.com`, senha de app). Confirmar se
   continua assim ou se haverá caixa `@aorern.org`.
5. **Data e horário** da publicação e quem confere o site depois (fase 4).

## Fase 1: preparar o código (sem tocar no servidor) — feita

Copiado do emotion-laravel e adaptado:

1. **`app/Console/Commands/FinishDeploy.php`** (`deploy:concluir`): migrações, `optimize:clear`,
   `route:cache` e `view:cache`; sem `queue:restart` (os e-mails saem na hora, sem fila) e sem
   `config:cache` (o `bootstrap/app.php` lê `TRUSTED_PROXIES` direto do `.env`). Teste em
   `tests/Feature/FinishDeployTest.php`, com `storage/` temporário para não tirar o
   desenvolvimento do ar.
2. **`routes/console.php`**: `Schedule::command('deploy:concluir')->everyMinute()->withoutOverlapping()`,
   como reserva do envio pela Action.
3. **`deploy/hostinger/`**:
   - `preflight.sh` e `ssh-deploy.sh`, iguais aos do emotion, com mais uma proteção no rsync:
     `--filter='P /public/uploads/***'`. As fotos e os arquivos enviados pelo painel ficam no
     servidor e **nunca** podem ser apagados pelo envio;
   - `root.htaccess`: encaminha tudo para `public/` e bloqueia `.env`, código, `vendor/` e
     `storage/`; também redireciona `www.aorern.org` → `aorern.org`;
   - `deploy.gitignore`, `env.production.example` (modelo do `.env`, sem senhas) e `known_hosts`
     (impressões digitais de `46.202.145.253:65002`, ED25519
     `SHA256:ET5H3TZJTA0PEwUsNFyi2Hf1QL5aBb4A+5gXn3Fuayo` e ECDSA
     `SHA256:kba/EfKMEXmNiG3s1xeBHPsUNgnXoNEp+4i9YJTVq1o`).
   - **`bootstrap/app.php`**: `TRUSTED_PROXIES` (como no emotion). Atrás da CDN da Hostinger,
     sem isso o histórico de atividades e o "acesso anterior" registrariam o IP da CDN.
4. **`.github/workflows/ci.yml`**: testes (SQLite) a cada push e pull request. Sem o Pint por
   enquanto: ~30 arquivos estão fora do padrão de formatação, e reformatar é uma tarefa à parte.
5. **`.github/workflows/deploy-production.yml`**, a partir do do emotion:
   - gatilho: push na `producao` e botão manual com **"Só verificar"**;
   - ambiente `producao`, pasta `/home/u586998430/domains/aorern.org/public_html`, endereço
     `https://aorern.org`;
   - **a mais que no emotion:** `npm ci && npm run build`, porque o `public/build/` (CSS e JS do
     site e do painel) não vai para o Git;
   - pacote sem `tests/`, `docs/`, `deploy/`, `tools/`, `node_modules/`, `.env*` e **sem
     `public/uploads/`**. As exclusões valem só para a raiz (`--exclude='/docs'`): sem a barra,
     `public/docs/hino-aorern.pdf` ficaria fora do pacote. A Action confere que o pacote tem
     `public/build/manifest.json`, o hino e o `vendor/`.
6. **Testado nesta máquina** (simulação com pasta e SQLite próprias): pré-voo com
   `PREFLIGHT_LOCAL=1` todo ✓; envio com as mesmas proteções do `ssh-deploy.sh` (a foto em
   `public/uploads/` e o `.env` ficaram, um arquivo antigo foi apagado); `deploy:concluir` com
   `state.json` = `ok`; site, painel, hino e fotos respondendo 200, sem `noindex`. Falta testar a
   Action de verdade com "Só verificar" (fase 2).

## Fase 2: preparar GitHub e Hostinger (o site continua "Em breve")

**hPanel** (conta `u586998430`):

1. `aorern.org` como **site próprio** (já existe), raiz `domains/aorern.org/public_html`.
2. **PHP 8.4** no site (Avançado → Configuração do PHP), com `pdo_mysql`, `mbstring`, `sodium`,
   `gd`, `fileinfo`, `intl` e `zip`.
3. **SSL** ativo e válido em `aorern.org` e `www.aorern.org`.
4. Banco `u586998430_aore` / usuário `u586998430_aore`: conferir a senha (vai para o `.env`).
5. **Acesso SSH** (`46.202.145.253`, porta `65002`, usuário `u586998430`): cadastrar a **chave
   pública** nova do deploy (`github-actions-deploy-aorern`).

**GitHub** (repositório `aorern_laravel_srv798468`):

1. Criar a branch `producao` a partir da `main`.
2. Settings → Environments → **`producao`**, que aceita deploy só da branch `producao`; secret
   `SSH_PRIVATE_KEY` com a chave **privada** do deploy.
3. Variables do ambiente: não precisa. A Action já tem como padrão `46.202.145.253`, `65002`,
   `u586998430`, a pasta do `aorern.org` e `https://aorern.org`.

**`.env` de produção** (preparado fora do servidor, num gerenciador de senhas), a partir de
`deploy/hostinger/env.production.example`:

- `APP_ENV=production` (liga a indexação do Google: o `noindex` só sai em produção),
  `APP_DEBUG=false`, `APP_URL=https://aorern.org`;
- `APP_KEY` **nova** (`php artisan key:generate --show`), com cópia fora do servidor;
- `DB_DATABASE=u586998430_aore`, `DB_USERNAME=u586998430_aore`, `DB_PASSWORD="..."` (entre
  aspas se tiver `#`, espaço ou `$`);
- `SESSION_DRIVER=database`, `CACHE_STORE=database`, `QUEUE_CONNECTION=sync`,
  `TRUSTED_PROXIES=*`, `SESSION_SECURE_COOKIE=true`;
- SMTP: o mesmo do desenvolvimento (decisão 4);
- `SITE_*`: e-mails, telefone e WhatsApp da associação; `SITE_GA4_ID` (Google Analytics,
  `docs/google-analytics.md`).

O `.env` deve terminar com uma quebra de linha: um `echo ... >> .env` num arquivo sem ela gruda a
variável nova no fim da última linha (aconteceu em 22/12/2026, ver `docs/google-analytics.md`).

Com o `.env` criado em `public_html/.env`, rodar a Action com **"Só verificar"** e corrigir o que o
pré-voo apontar (pasta real do site, PHP do site, `.env`, banco, HTTPS).

## Fase 3: dia da publicação — feita em 19/12/2026

Ordem usada (diferente do primeiro rascunho): **banco e arquivos importados antes do primeiro
envio**, para o site já entrar no ar com o conteúdo, sem passar pelo ar com o banco vazio.

**Na VPS:**

1. Cópia do banco do desenvolvimento, em dois passos: todos os dados, menos `sessions`, `cache`,
   `cache_locks`, `jobs`, `job_batches`, `failed_jobs`, `password_reset_tokens` e `audit_logs`; e
   a **estrutura** dessas tabelas, sem dados (sem ela o site quebra: as migrações constam como
   feitas). No fim do arquivo, os ajustes da produção:

   ```
   UPDATE users SET app_authentication_secret = NULL, app_authentication_recovery_codes = NULL;
   UPDATE posts SET body = REPLACE(body, 'https://srv798468.hstgr.cloud/aorern-laravel', 'https://aorern.org');
   ```

   (o 2FA zerado por causa da `APP_KEY` nova; o endereço do desenvolvimento só aparecia no texto
   de 4 notícias, no link de filiação). O histórico de atividades começa vazio na produção.
   Tabelas em `utf8mb4_unicode_ci`, compatível com MySQL e MariaDB.

   Mais dois arquivos: `public/uploads` (fotos) e `storage/app/private/filiacao` (documentos dos
   pedidos de filiação, pasta do `www-data`, copiada com `sudo`).

2. Os três arquivos enviados por `scp -P 65002 ... u586998430@46.202.145.253:~/`.

**Por SSH na Hostinger** (`ssh -p 65002 u586998430@46.202.145.253`; confira que o prompt mostra
`u586998430`, e não outra conta):

3. Em `~/domains/aorern.org/public_html` (até então só com o `.env`):

   ```
   gunzip < ~/aorern-para-producao.sql.gz | mysql -u u586998430_aore -p u586998430_aore
   mkdir -p storage/app/private && tar xzf ~/aorern-filiacao.tar.gz -C storage/app/private
   mkdir -p public && tar xzf ~/aorern-uploads.tar.gz -C public
   chmod 600 .env
   ```

   Conferido: 4 notícias, 4 associados, 22 fotos, nenhuma conta com 2FA, nenhum link antigo.
   As fotos só podem ir antes do envio se a pasta **não** tiver `.htaccess`: com ele, o pré-voo
   procura o arquivo de teste em `public/` e barra o envio.

**No GitHub:**

4. Como `main` e `producao` estavam no mesmo commit, a publicação foi pelo botão **Run workflow**
   da Action "Deploy produção" (branch `producao`, sem "Só verificar"). Envio de 18.931 arquivos,
   nenhum apagado; `deploy:concluir` sem migrações pendentes; caches refeitos; site no ar.

5. **Cron** no hPanel da conta `u586998430`, a cada minuto (`* * * * *`):

   ```
   cd /home/u586998430/domains/aorern.org/public_html && /opt/alt/php84/usr/bin/php artisan schedule:run >> /dev/null 2>&1
   ```

   O agendador (`routes/console.php`) roda o `deploy:concluir` de reserva e, todo dia às 9h, o
   `anuidade:lembretes` (e-mail 30 e 7 dias antes do vencimento da anuidade). Sem esse cron, os
   lembretes não saem. Para ver quem receberia hoje, sem enviar: `php artisan anuidade:lembretes --simular`.

6. Cópias apagadas da VPS e da Hostinger.

## Fase 4: conferência logo após a publicação

- [x] `https://aorern.org` abre com o site novo: marca, notícias, galeria, turmas e diretoria.
- [x] Fotos aparecem (notícias, galeria, turmas, fotos dos associados no painel).
- [ ] No painel, um pedido de filiação abre os documentos enviados.
- [x] O hino em PDF (`/docs/hino-aorern.pdf`) abre.
- [x] `https://www.aorern.org` redireciona (301) para `https://aorern.org`.
- [x] Código-fonte **sem** `noindex`; `robots.txt` liberado.
- [x] `/vendor/`, `/storage/`, `/artisan`, `/composer.json` e `/REVISION` respondem 404; `/.env`
      responde 403 (bloqueio da própria Hostinger), sem mostrar o conteúdo.
- [ ] Painel `https://aorern.org/painel`: entrar, configurar o 2FA de novo, abrir um associado e o
      **Histórico de atividades**.
- [ ] Formulário de contato e pedido de filiação de teste: os e-mails chegam; depois, excluir o
      pedido de teste no painel.
- [ ] Carteirinha: o QR code abre a validação em `aorern.org` (ele é gerado na hora, com o
      `APP_URL`).
- [x] Links dentro das notícias apontam para `aorern.org`, e não para o desenvolvimento.
- [ ] Prévia de link (WhatsApp/Instagram) com a imagem da marca.
- [x] `deploy:concluir` com "Deploy concluído" no log da Action (state.json `ok`).
- [x] Ícone do site e kit de marca (`/images/brand/aorern-kit-de-marca.zip`) baixam.

## Se der errado

- **Pré-voo com ✗:** nada foi enviado. Corrija o que ele apontar e use **Re-run jobs**.
- **"Sem conexão SSH" (timeout na porta 65002):** o firewall automático da Hostinger bloqueia por
  reputação alguns IPs das máquinas do GitHub (aconteceu nos PRs #3, #4, #5, #17, #29, #32, #33,
  #38, #39, #47 e #48). Em 21/12/2026 o suporte confirmou que não há como liberar as faixas do
  GitHub no plano compartilhado, nem IPs com score de abuso alto. Por isso o workflow
  **"Repetir deploy bloqueado"** (`.github/workflows/deploy-retry.yml`) repete sozinho o que
  falhou, em outra máquina, até 3 vezes, **só quando o pré-voo mostra "Sem conexão SSH"**. Outras
  falhas não são repetidas. Se as 3 falharem, use **Re-run failed jobs** mais tarde. A integração
  Git nativa da Hostinger **não serve**: ela apaga o que não está no repositório (`.env`,
  `public/uploads/`, `storage/app/private/`) e não roda composer, build nem migrações.
- **Migração falhou:** o site volta ao ar e o `state.json` mostra o erro. Corrija e rode
  `php artisan deploy:concluir --force` por SSH (ou **Re-run jobs**).
- **"Em manutenção" por mais de 2 minutos:** `php artisan up` por SSH.
- **Voltar ao "Em breve":** como não havia site antes, basta `php artisan down` enquanto se
  investiga (logs em `storage/logs/`).

## Fase 5: depois da publicação

- **Cópia de segurança diária do banco** para a VPS, criptografada, como no emotion
  (`deploy/backup/backup-banco.sh` + cron na VPS). O plano da Hostinger só faz backup semanal.
  Também copiar `public/uploads/` (fotos) e `storage/app/private/` (documentos de filiação), que
  não estão no Git.
- **Guardião (assistente virtual com IA):** o código já vai no pacote, mas ele só aparece com
  `ANTHROPIC_API_KEY` no `.env` de produção. Criar a chave em console.anthropic.com, definir lá um
  limite de gasto mensal e colar no `.env` (por SSH, conferindo o prompt `u586998430`). Não precisa
  publicar de novo: vale no próximo acesso. Para desligar, apagar a linha. Feito; a chave foi
  trocada em 22/12/2026 (a antiga ficou exposta).
- **Google Search Console:** feito em 22/12/2026 (domínio verificado por DNS, `sitemap.xml`
  enviado). Roteiro: `docs/google-search-console.md`.
- **Google Analytics (GA4)** com aviso de cookies: ligado em 22/12/2026 (`SITE_GA4_ID`), retenção
  de 14 meses, vinculado ao Search Console. Roteiro: `docs/google-analytics.md`.
- **Desenvolvimento:** decisão 3 aplicada em 21/12/2026: dados pessoais trocados por fictícios
  (`sudo -u www-data php artisan dados:ficticios`) e `MAIL_MAILER=log` no `.env` da VPS.
- **Rotina:** desenvolver na `main` → PR `main` → `producao` → a Action publica. Nunca editar
  arquivos direto no servidor, a não ser o `.env`.
