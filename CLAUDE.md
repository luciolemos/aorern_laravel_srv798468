# AORE/RN: site e painel (Laravel)

Site e painel da Associação dos Oficiais da Reserva do Exército do Rio Grande do Norte.
Laravel 13, painel Filament 5 em `/painel`, site em Blade com Tailwind 4, MySQL.
Converse e escreva textos (interface, documentos, commits) em **português**.

## Ambientes

| | Desenvolvimento | Produção |
|---|---|---|
| Endereço | https://srv798468.hstgr.cloud/aorern-laravel | https://aorern.org (no ar desde 19/12/2026) |
| Onde | esta VPS, esta pasta | Hostinger compartilhada, conta `u586998430`, SSH `46.202.145.253:65002`, pasta `domains/aorern.org/public_html` |
| Banco | `aorern_laravel` (MySQL da VPS) | `u586998430_aore` |
| Branch | `main` | `producao` (cópia de cada pacote em `producao-deploy`) |

- **Os bancos são independentes.** O conteúdo lançado na produção (galeria, turmas, notícias,
  associados) não existe aqui, e vice-versa. **Nunca** importe o banco do desenvolvimento na
  produção: apagaria o que foi lançado lá. Migrações que apagam ou transformam dados pedem cuidado
  redobrado.
- Produção com Google Search Console e Google Analytics (GA4, só com consentimento; ligado por
  `SITE_GA4_ID` no `.env`). Roteiros: `docs/google-search-console.md` e `docs/google-analytics.md`.
- Fotos e arquivos enviados pelo painel (`public/uploads/`) e documentos de filiação
  (`storage/app/private/`) existem só no servidor de cada ambiente, fora do Git. O envio da
  produção os protege.
- Não há acesso SSH à produção por aqui: a chave do deploy só existe no GitHub (ambiente
  `producao`, restrito à branch `producao`). Comandos no servidor são rodados pelo usuário.
  A mesma pessoa tem outra conta Hostinger (`u372181157`, de outro projeto): ao passar comandos
  SSH, peça para conferir que o prompt mostra `u586998430`.
- **`.env` da produção por SSH:** antes de acrescentar uma variável, garanta a quebra de linha no
  fim (`[ -n "$(tail -c1 .env)" ] && echo >> .env`) e faça uma cópia. Nunca peça para mostrar o
  arquivo nem linhas com chaves (no máximo `grep -n NOME .env | cut -c1-30`).

## Como publicar

1. Commit na `main` e push (só quando o usuário pedir).
2. Pull request `main` → `producao` e merge (também só quando pedido). A Action
   "Deploy produção" testa, monta o pacote com `vendor/` e `public/build/`, roda o pré-voo,
   envia por rsync só o que mudou e roda `php artisan deploy:concluir` (migrações e caches).
3. Conferir a execução (`gh run list --workflow=deploy-production.yml`) e o site. Se o pré-voo
   falhar por "Sem conexão SSH" (firewall da Hostinger), o workflow "Repetir deploy bloqueado"
   repete sozinho até 3 vezes: acompanhe com `gh run list --workflow=deploy-retry.yml`.

**Nunca** faça push direto na `producao` nem rode a Action sem "Só verificar" sem pedido: qualquer
push nela publica de verdade. Roteiro completo, histórico da publicação e pendências:
`docs/deploy-producao.md`. Scripts: `deploy/hostinger/`.

## Comandos

- Depois de mudar CSS/JS/Blade: `npm run build` e `php artisan view:clear`.
- Depois de mudar rotas: `php artisan route:cache` (as rotas ficam em cache aqui).
- `php artisan filament:optimize-clear` quando o painel não refletir mudanças.
- Testes: `php artisan test` (SQLite em memória, pelo `phpunit.xml`).
- **Nunca** `php artisan config:cache`: com a configuração em cache, os testes passam a usar o
  MySQL real e o `RefreshDatabase` apaga o banco do desenvolvimento. Na produção também não: o
  `bootstrap/app.php` lê `TRUSTED_PROXIES` direto do `.env`.
- O Pint aponta formatação em ~30 arquivos antigos; não reformate o projeto sem pedido.
- Migrações novas: rode `php artisan migrate --force` no desenvolvimento; na produção elas rodam
  sozinhas na publicação.

## Testes

- Usuário da equipe nos testes do painel precisa de `'app_authentication_secret' => 'JBSWY3DPEHPK3PXP'`.
- Campos de imagem obrigatórios: `Storage::fake('site')` com um arquivo falso.
- Ações de tabela e modais aninhados: `mountAction(TestAction::make('view')->table($record))`, depois
  `mountAction(TestAction::make('...')->table($record))`, `setActionData([...])`, `callMountedAction()`.

## Capturas de tela do painel

Não crie usuários no MySQL real. Use uma cópia isolada:

```sh
export DB_CONNECTION=sqlite DB_DATABASE=<scratchpad>/painel.sqlite
php artisan tinker --execute='echo config("database.default");' < /dev/null   # deve ser sqlite
php artisan migrate --force   # e crie um usuário de teste com forceCreate e o segredo 2FA acima
cd public && DB_CONNECTION=sqlite DB_DATABASE=... APP_URL=http://127.0.0.1:8123 ASSET_URL=http://127.0.0.1:8123 \
  VIEW_COMPILED_PATH=<scratchpad>/views SESSION_DRIVER=file SESSION_SECURE_COOKIE=false CACHE_STORE=array QUEUE_CONNECTION=sync MAIL_MAILER=log \
  php -S 127.0.0.1:8123 ../vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php
```

- Não use `artisan serve` (pode perder as variáveis e cair no MySQL).
- O `VIEW_COMPILED_PATH` (crie a pasta antes) evita deixar views compiladas com o seu usuário em
  `storage/framework/views`: o www-data não consegue atualizá-las e o site de desenvolvimento dá 500.
- O Playwright fica em `/var/www/aorern/node_modules`: rode o script a partir de `/var/www/aorern` e apague-o depois.
- O código 2FA é calculado em Node a partir do segredo de teste.
- No fim, pare o servidor e apague o SQLite. Não apague `storage/framework/sessions` (derrubaria usuários reais).
- Scripts no tinker: `php artisan tinker --execute='require "arquivo.php";' < /dev/null`.

## Dados pessoais (LGPD)

- Capturas e exemplos só com dados fictícios.
- Ao mostrar registros do banco, mascare CPF, RG, CAM, telefone, e-mail, nascimento e filiação.
- Nunca mostre senhas nem segredos do `.env` (`DB_PASSWORD`, `MAIL_PASSWORD`, `APP_KEY`). O `.env` nunca vai para o Git.
- O desenvolvimento tem só dados fictícios desde 21/12/2026 (`php artisan dados:ficticios`) e
  e-mail em `log`. Se trouxer dados reais de novo, rode o comando como `www-data`
  (`sudo -u www-data php artisan dados:ficticios`): as fotos e documentos enviados são dele. O
  comando se recusa a rodar na produção.

## Identidade visual ("militar moderno")

- **Fontes:** Saira Stencil One (marca e títulos), Saira Condensed (display), Saira (texto) e Share Tech Mono.
- **Cores:** olive-950 `#14180c`, olive-700 `#435325`, gold-500 `#c9a227`, gold-400 `#dfbd4f`, gold-300 `#ecd486`, sand-300 `#cfc29c`.
- **Elementos:** cantoneiras, fundo topográfico e grade tática.
- **Marca:** "AORE/RN" + nome por extenso, **sem ícone** (componente `<x-brand-lockup>`, kit em
  `public/images/brand/kit/01-marca-nominal/aorern-nome-completo-*`). O "A" com cantoneiras
  (`public/images/brand/aorern-icone.svg`) é só ícone: aba, celular, foto de perfil. Detalhes em `docs/identidade-visual.md`.
- Não use o selo/medalhão antigo da AORE como marca nem o cite nas páginas de identidade.
- Não reproduza símbolos oficiais: brasão do Exército, "Braço Forte, Mão Amiga", brasão do estado, marca do Governo.
- Não invente fatos em textos de notícias.

## Armadilhas conhecidas

- **Blade:** num arquivo que usa `@php($x = ...)` em linha, um bloco `@php ... @endphp` quebra a
  compilação ("unexpected endif"). Use só a forma em linha.
- **Filament e as fontes Stencil/Mono:** elas só têm peso 400. O `.fi-logo` e outros elementos
  aplicam negrito, e o navegador o simula. Use `font-weight: 400; font-synthesis: none`.
- **Visibilidade no Filament:** `->visibleOn('edit')` substitui um `->visible(...)` anterior (não soma as
  condições). Para as duas coisas, use um só `->visible(fn (Get $get, string $operation) => $operation === 'edit' && ...)`.
- **Texto com quebras de linha em `TextEntry`:** use `->html()->formatStateUsing(fn ($s) => nl2br(e(trim($s))))`.
  O `whitespace-pre-line` deixa uma linha em branco no começo.
- **Ícones:** usam `?v=2` para furar o cache do navegador. Mude a versão se trocar os ícones.
- **Histórico de atividades** (`AuditLog`, trait `RecordsActivity`):
  - registra só a equipe do painel;
  - campos pessoais entram só pelo nome, sem valor;
  - ações com texto próprio vão em `AuditLog::LABELS`;
  - nome dos campos em `AuditLog::FIELDS`.
- **Documentação para a equipe:** `docs/manual-do-administrador.md`. Atualize-o quando o painel mudar.
