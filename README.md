# AORE/RN — site e painel (Laravel)

Portal da Associação dos Oficiais da Reserva do Exército do Rio Grande do Norte. Laravel 13, PHP 8.3+, MySQL, Tailwind CSS 4 (Vite) e painel Filament 5. Substitui o portal antigo em MVC próprio (`/var/www/aorern`).

## Desenvolvimento

```bash
composer install && npm install
cp .env.example .env && php artisan key:generate
php artisan migrate --seed      # cargos da diretoria e categorias de notícia
php artisan make:filament-user  # primeiro usuário (depois ajuste o perfil para admin, ver abaixo)
npm run build                   # ou npm run dev
php artisan serve
php artisan test
```

Primeiro admin: `php artisan tinker --execute 'App\Models\User::where("email","voce@exemplo.com")->update(["role"=>"admin"]);'`

## Site (público)

| Endereço | O quê |
|---|---|
| `/` | Início: notícias, filiação, diretoria, galeria, patrocinadores |
| `/sobre`, `/diretoria` | Quem somos; diretoria do mandato em exercício |
| `/institucional/...` | Missão, valores, visão, selo, canção, NPOR (patrono, canção, distintivo, histórico), identidade visual, links. Textos em `config/institutional.php` |
| `/institucional/documentos` | Documentos publicados pelo painel |
| `/noticias`, `/galeria`, `/contato` | Conteúdo do painel; mensagens caem em Painel → Mensagens |
| `/filiacao` | Pedido de filiação (dados, foto, documentos, senha) |
| `/filiacao/acompanhar` | Situação do pedido e resposta à complementação (e-mail + CPF) |
| `/entrar`, `/associado` | Área do associado: dados, contatos, senha e carteirinha |
| `/carteirinha/validar/{token}` | Validação pública da carteirinha (QR code) |

Contatos, endereço e listas do formulário (postos, armas, UFs): `config/site.php` e variáveis `SITE_*` do `.env`.

## Painel (`/painel`)

Verificação em duas etapas obrigatória. Perfis:

- **Administrador**: tudo, inclusive Usuários e perfis.
- **Gerente**: conteúdo, associados, filiações (aprovar/complementar/rejeitar), diretoria, publicar notícias.
- **Operador**: conteúdo do site; notícias vão para revisão; só consulta associados e filiações.
- **Associado**: não entra no painel.

O cargo na diretoria pode conceder "operador" ou "gerente" (campo *Acesso ao painel pelo cargo*), enquanto o mandato estiver em exercício. Administradores nunca são alterados por isso.

**Fluxo da filiação:** pendente → (complementação ↔ pendente) → aprovada ou rejeitada. Na aprovação o sistema cria o associado (matrícula `SE-<ano NPOR><nº>`) e a conta de acesso com a senha escolhida no pedido. Cada decisão envia e-mail ao solicitante; falhas de envio aparecem no pedido.

## Manuais

- [`docs/manual-do-administrador.md`](docs/manual-do-administrador.md): uso do painel, para administradores leigos.
- [`docs/identidade-visual.md`](docs/identidade-visual.md): cores, fontes, elementos gráficos, fotos e licenças.

Os dois aparecem também dentro do painel, em **Administração → Manuais**.

## E-mails

Tema próprio em `resources/views/vendor/mail/html/themes/aorern.css` (config `mail.markdown.theme`), com cabeçalho só com o nome "AORE/RN" em estêncil. As fontes vêm de `public/fonts/email/` (com `.htaccess` liberando o uso por outros domínios); onde o programa de e-mail não carrega fontes da web (Gmail), valem as alternativas.

## Arquivos

- `public/uploads/`: imagens enviadas (fora do git; incluir no backup).
- `storage/app/private/filiacao/`: documentos da filiação, nunca públicos; abertos só por quem entra no painel.
- `resources/data/municipios.json`: municípios do IBGE por UF (formulário de filiação).

## Servidor (srv798468)

- Endereço: https://srv798468.hstgr.cloud/aorern-laravel (alias no `srv-hstgr.conf`, nos blocos 80 e 443).
- `.env`: `APP_ENV=staging` (páginas com `noindex`), `APP_DEBUG=false`, banco MySQL `aorern_laravel`.
- `storage/`, `bootstrap/cache/` e `public/uploads/` pertencem ao grupo `www-data` (setgid).
- Views compiladas: `storage/framework/views` (Apache) e `views-cli` (terminal), separadas de propósito.
- **Não use `php artisan config:cache` enquanto rodar testes neste servidor**: com o config em cache, o
  `php artisan test` ignora o `phpunit.xml` e o `RefreshDatabase` apagaria o banco MySQL real.
- Depois de atualizar o código: `composer install && npm run build && php artisan migrate --force && php artisan route:cache`.
  As rotas ficam em cache: **página nova no painel só aparece depois do `route:cache`**.
