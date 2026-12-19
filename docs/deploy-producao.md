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
- `SITE_*`: e-mails, telefone e WhatsApp da associação.

Com o `.env` criado em `public_html/.env`, rodar a Action com **"Só verificar"** e corrigir o que o
pré-voo apontar (pasta real do site, PHP do site, `.env`, banco, HTTPS).

## Fase 3: dia da publicação

Tempo estimado: 30 a 45 minutos. Até o passo 4, o endereço continua mostrando "Em breve".

**Na VPS:**

1. Cópia do banco do desenvolvimento, sem as tabelas de sessão, cache e fila:

   ```
   mysqldump --single-transaction --no-tablespaces aorern_laravel \
     --ignore-table=aorern_laravel.sessions --ignore-table=aorern_laravel.cache \
     --ignore-table=aorern_laravel.cache_locks --ignore-table=aorern_laravel.jobs \
     --ignore-table=aorern_laravel.job_batches --ignore-table=aorern_laravel.failed_jobs \
     | gzip > ~/aorern-para-producao.sql.gz
   tar czf ~/aorern-uploads.tar.gz -C /var/www/aorern-laravel/public uploads
   sudo tar czf ~/aorern-filiacao.tar.gz -C /var/www/aorern-laravel/storage/app/private filiacao
   sudo chown "$USER" ~/aorern-filiacao.tar.gz
   ```

   O terceiro arquivo leva os documentos enviados nos pedidos de filiação
   (`storage/app/private/filiacao`, só o painel abre). A pasta é do `www-data`, por isso o `sudo`.

2. Enviar os três arquivos para a Hostinger:

   ```
   scp -P 65002 ~/aorern-para-producao.sql.gz ~/aorern-uploads.tar.gz ~/aorern-filiacao.tar.gz u586998430@46.202.145.253:~/
   ```

**No GitHub:**

3. Pull request **`main` → `producao`** e merge. A Action testa, monta o pacote, roda o pré-voo,
   envia e roda o `deploy:concluir` (migrações no banco vazio). O primeiro envio leva alguns
   minutos.

**Por SSH na Hostinger** (`ssh -p 65002 u586998430@46.202.145.253`):

4. Importar o banco e as fotos, zerar o 2FA (chave nova) e limpar os caches:

   ```
   cd ~/domains/aorern.org/public_html
   /opt/alt/php84/usr/bin/php artisan down
   gunzip < ~/aorern-para-producao.sql.gz | mysql -u u586998430_aore -p u586998430_aore
   tar xzf ~/aorern-uploads.tar.gz -C public
   mkdir -p storage/app/private && tar xzf ~/aorern-filiacao.tar.gz -C storage/app/private
   /opt/alt/php84/usr/bin/php artisan migrate --force
   /opt/alt/php84/usr/bin/php artisan tinker --execute='DB::table("users")->update(["app_authentication_secret" => null, "app_authentication_recovery_codes" => null]);'
   /opt/alt/php84/usr/bin/php artisan tinker --execute='DB::table("posts")->update(["body" => DB::raw("REPLACE(body, \"https://srv798468.hstgr.cloud/aorern-laravel\", \"https://aorern.org\")")]);'
   /opt/alt/php84/usr/bin/php artisan optimize:clear && /opt/alt/php84/usr/bin/php artisan up
   rm ~/aorern-para-producao.sql.gz ~/aorern-uploads.tar.gz ~/aorern-filiacao.tar.gz
   ```

   O dump vem com o `DROP TABLE` de cada tabela e substitui o que o primeiro deploy criou.
   A segunda linha do `tinker` troca, no texto das notícias, os links que apontam para o
   endereço do desenvolvimento (hoje, 3 notícias com o link de filiação).

5. **Cron** no hPanel, a cada minuto (`* * * * *`):

   ```
   cd /home/u586998430/domains/aorern.org/public_html && /opt/alt/php84/usr/bin/php artisan schedule:run >> /dev/null 2>&1
   ```

6. Apagar da VPS as cópias do passo 1 (`~/aorern-para-producao.sql.gz`, `~/aorern-uploads.tar.gz`
   e `~/aorern-filiacao.tar.gz`).

## Fase 4: conferência logo após a publicação

- [ ] `https://aorern.org` abre com o site novo: marca, notícias, galeria, turmas e diretoria.
- [ ] Fotos aparecem (notícias, galeria, turmas, fotos dos associados no painel).
- [ ] No painel, um pedido de filiação abre os documentos enviados.
- [ ] O hino em PDF (`/docs/hino-aorern.pdf`) abre.
- [ ] `https://www.aorern.org` redireciona (301) para `https://aorern.org`.
- [ ] Código-fonte **sem** `noindex`; `robots.txt` liberado.
- [ ] `/.env`, `/vendor/`, `/storage/` e `/artisan` respondem com a página 404 do site.
- [ ] Painel `https://aorern.org/painel`: entrar, configurar o 2FA de novo, abrir um associado e o
      **Histórico de atividades**.
- [ ] Formulário de contato e pedido de filiação de teste: os e-mails chegam; depois, excluir o
      pedido de teste no painel.
- [ ] Carteirinha: o QR code abre a validação em `aorern.org` (ele é gerado na hora, com o
      `APP_URL`).
- [ ] Links dentro das notícias apontam para `aorern.org`, e não para o desenvolvimento.
- [ ] Prévia de link (WhatsApp/Instagram) com a imagem da marca.
- [ ] `storage/app/deploy/state.json` com `ok` e o commit certo.
- [ ] Ícone do site e kit de marca (`/images/brand/aorern-kit-de-marca.zip`) baixam.

## Se der errado

- **Pré-voo com ✗:** nada foi enviado. Corrija o que ele apontar e use **Re-run jobs**.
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
- **Google Search Console** (propriedade de domínio por DNS) e envio do endereço do site.
- **Desenvolvimento:** aplicar a decisão 3 (dados fictícios e e-mail em `log`).
- **Rotina:** desenvolver na `main` → PR `main` → `producao` → a Action publica. Nunca editar
  arquivos direto no servidor, a não ser o `.env`.
