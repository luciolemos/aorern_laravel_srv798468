#!/usr/bin/env bash
# Envia o pacote de deploy para a Hostinger por SSH (rsync) e conclui o deploy.
# Usado pela Action "Deploy produção" (.github/workflows/deploy-production.yml).
#
#   ssh-deploy.sh <pasta do pacote>
#
# Variáveis: SSH_HOST, SSH_PORT, SSH_USER, SSH_DEPLOY_PATH (pasta do site no servidor),
# SSH_KEY_FILE (chave privada) e SSH_KNOWN_HOSTS_FILE (impressões digitais do servidor).
#
# 1. rsync de tudo, menos o REVISION, comparando pelo conteúdo e apagando o que saiu do
#    pacote. Nunca apaga o que é do servidor: .env, public/uploads/ (fotos e arquivos enviados
#    pelo painel), storage/ (logs, estado do deploy), caches e arquivos que a Hostinger cria
#    (.user.ini, .well-known, error_log).
# 2. REVISION por último (sinal para o deploy:concluir).
# 3. php artisan deploy:concluir --force na hora (migrações e caches); o cron fica como reserva.
set -euo pipefail

PKG="$(cd "$1" && pwd)"
: "${SSH_HOST:?}" "${SSH_PORT:?}" "${SSH_USER:?}" "${SSH_DEPLOY_PATH:?}" "${SSH_KEY_FILE:?}" "${SSH_KNOWN_HOSTS_FILE:?}"

SSH="ssh -p $SSH_PORT -i $SSH_KEY_FILE -o IdentitiesOnly=yes -o UserKnownHostsFile=$SSH_KNOWN_HOSTS_FILE -o StrictHostKeyChecking=yes -o ServerAliveInterval=15"
REMOTE="$SSH_USER@$SSH_HOST"
DEST="${SSH_DEPLOY_PATH%/}"

# Arquivos do servidor que o --delete nunca pode apagar.
PROTECT=(
  --filter='P /.env'
  --filter='P /storage/**'
  --filter='P /public/uploads/***'
  --filter='P /bootstrap/cache/*.php'
  --filter='P /.user.ini'
  --filter='P /php.ini'
  --filter='P /.well-known/***'
  --filter='P /public/.well-known/***'
  --filter='P error_log'
  --filter='P /REVISION'
)

echo "Enviando para $REMOTE:$DEST"
$SSH "$REMOTE" "mkdir -p '$DEST'"

rsync -rlptz --checksum --delete --stats --human-readable \
  "${PROTECT[@]}" --exclude='/REVISION' --exclude='/.git' \
  -e "$SSH" "$PKG/" "$REMOTE:$DEST/"

rsync -rlptz --checksum -e "$SSH" "$PKG/REVISION" "$REMOTE:$DEST/REVISION"

# PHP 8.4 (ou 8.3, o mínimo do projeto) no servidor: o "php" do SSH pode ser outra versão.
$SSH "$REMOTE" bash -s -- "$DEST" <<'REMOTE_SCRIPT'
set -euo pipefail
cd "$1"
PHP=php
for candidate in /opt/alt/php84/usr/bin/php /opt/alt/php83/usr/bin/php /usr/bin/php8.4 php; do
  if command -v "$candidate" > /dev/null 2>&1 && "$candidate" -r 'exit(version_compare(PHP_VERSION, "8.3.0", ">=") ? 0 : 1);'; then
    PHP="$candidate"; break
  fi
done
"$PHP" -r 'version_compare(PHP_VERSION, "8.3.0", ">=") || exit(print("PHP 8.3+ não encontrado (achado: ".PHP_VERSION.")\n") && 1);'
echo "PHP: $("$PHP" -r 'echo PHP_VERSION;') ($PHP)"
if [ ! -f .env ]; then
  echo "Sem .env em $(pwd): crie o .env (modelo em deploy/hostinger/env.production.example) e rode de novo."
  exit 1
fi
# --force: rodar o deploy pela Action (inclusive "Re-run") é uma decisão explícita de
# tentar de novo; só o cron respeita o "não tentar de novo depois de falhar".
"$PHP" artisan deploy:concluir --force
REMOTE_SCRIPT

echo "Deploy concluído."
