#!/usr/bin/env bash
# Pré-voo do deploy na Hostinger: confere o ambiente antes de enviar qualquer arquivo.
# Usado pela Action "Deploy produção" (antes do envio, ou sozinho, com "Só verificar").
#
#   preflight.sh <pasta do pacote>
#
# Variáveis: SSH_HOST, SSH_PORT, SSH_USER, SSH_DEPLOY_PATH, SSH_KEY_FILE, SSH_KNOWN_HOSTS_FILE
# e SITE_URL (endereço público do site, ex.: https://aorern.org).
# PREFLIGHT_LOCAL=1 roda os comandos "remotos" nesta máquina (para testar o script).
#
# Confere o que já deu errado em deploys anteriores: pasta que o site serve de verdade, PHP do
# site diferente do PHP do SSH, .env ausente ou incompleto, senha do banco que não conecta,
# HTTPS. Mostra ✓/✗ com a correção de cada ✗ e termina com erro se houver algum ✗.
set -uo pipefail

PKG="$(cd "$1" && pwd)"
: "${SSH_DEPLOY_PATH:?}" "${SITE_URL:?}"
DEST="${SSH_DEPLOY_PATH%/}"
SITE="${SITE_URL%/}"
FAILS=0

ok()   { printf '  ✓ %s\n' "$1"; }
fail() { printf '  ✗ %s\n    → %s\n' "$1" "$2"; FAILS=$((FAILS + 1)); }

# Roda um script bash no servidor (ou localmente, com PREFLIGHT_LOCAL=1).
remote() {
  if [ "${PREFLIGHT_LOCAL:-}" = 1 ]; then
    bash -s -- "$@"
  else
    ssh -p "$SSH_PORT" -i "$SSH_KEY_FILE" -o IdentitiesOnly=yes -o BatchMode=yes \
      -o UserKnownHostsFile="$SSH_KNOWN_HOSTS_FILE" -o StrictHostKeyChecking=yes \
      -o ConnectTimeout=20 "$SSH_USER@$SSH_HOST" bash -s -- "$@"
  fi
}

# PHP mínimo exigido pelas dependências (o mesmo teste que o Composer faz no site).
REQ_ID="$(grep -o 'PHP_VERSION_ID >= [0-9]*' "$PKG/vendor/composer/platform_check.php" 2>/dev/null | grep -o '[0-9]*$' | sort -n | tail -1)"
REQ_ID="${REQ_ID:-80200}"
REQ="$((REQ_ID / 10000)).$((REQ_ID / 100 % 100)).$((REQ_ID % 100))"

echo "Pré-voo: ${SITE} → ${SSH_USER:-local}@${SSH_HOST:-local}:${DEST} (PHP mínimo ${REQ})"

# 1. SSH
# O firewall automático da Hostinger bloqueia alguns IPs de máquinas do GitHub (timeout na porta).
# O bloqueio vale para o IP, então insistir da mesma máquina pouco adianta: tenta poucas vezes
# (PREFLIGHT_SSH_WAITS, em segundos) e, se não conectar, mostra o IP público desta máquina e o
# horário, para pedir a liberação ao suporte da Hostinger. Chave recusada ou impressão digital
# diferente não melhoram com o tempo e param na hora.
echo "1. Conexão"
SSH_OK=0
WAITS=(${PREFLIGHT_SSH_WAITS-20 40})
for attempt in $(seq 1 $(( ${#WAITS[@]} + 1 ))); do
  if remote <<< 'true' 2> /tmp/preflight-ssh.err; then
    SSH_OK=1
    break
  fi
  if grep -qi -e 'host key' -e 'permission denied' /tmp/preflight-ssh.err || [ "$attempt" -gt "${#WAITS[@]}" ]; then
    break
  fi
  wait_s="${WAITS[$((attempt - 1))]}"
  printf '  … tentativa %d sem conexão (%s); nova tentativa em %ss\n' "$attempt" "$(head -c 120 /tmp/preflight-ssh.err | tr '\n' ' ')" "$wait_s"
  sleep "$wait_s"
done

if [ "$SSH_OK" = 1 ]; then
  ok "SSH conecta e o servidor tem a impressão digital esperada$([ "$attempt" -gt 1 ] && echo " (na tentativa $attempt)")"
else
  if grep -qi 'host key' /tmp/preflight-ssh.err; then
    fail "O servidor apresentou outra impressão digital" "confirme com a Hostinger e atualize deploy/hostinger/known_hosts (ssh-keyscan)"
  elif grep -qi 'permission denied' /tmp/preflight-ssh.err; then
    fail "A chave SSH foi recusada" "cadastre a chave pública no hPanel (Acesso SSH) e confira o secret SSH_PRIVATE_KEY"
  else
    fail "Sem conexão SSH depois de $attempt tentativas: $(head -c 200 /tmp/preflight-ssh.err)" "use Re-run jobs (outra máquina, outro IP) e peça ao suporte da Hostinger a liberação do IP abaixo"
    RUNNER_IP="$(curl -s --max-time 10 https://api.ipify.org || true)"
    echo "  IP público desta máquina do GitHub: ${RUNNER_IP:-não foi possível descobrir}"
    echo "  Horário: $(TZ=America/Sao_Paulo date '+%d/%m/%Y %H:%M:%S') (Brasília)"
    if [ -n "${GITHUB_STEP_SUMMARY:-}" ]; then
      printf '### Sem conexão SSH com a Hostinger\n\nIP de origem bloqueado: `%s`  \nHorário: %s (Brasília)\n\nPeça a liberação desse IP ao suporte da Hostinger e use **Re-run jobs**.\n' \
        "${RUNNER_IP:-desconhecido}" "$(TZ=America/Sao_Paulo date '+%d/%m/%Y %H:%M:%S')" >> "$GITHUB_STEP_SUMMARY"
    fi
  fi
  echo "Pré-voo interrompido: sem SSH não há como verificar o resto."
  exit 1
fi

# 2 a 6: tudo o que roda no servidor, numa conexão só. Cada linha da saída: OK|FAIL|INFO;texto;correção
REMOTE_OUT="$(remote "$DEST" "$REQ_ID" "$SITE" <<'REMOTE_SCRIPT'
DEST="$1"; REQ_ID="$2"; SITE="$3"
say() { printf '%s;%s;%s\n' "$1" "$2" "${3:-}"; }

if [ -d "$DEST" ] && [ -w "$DEST" ]; then
  say OK "Pasta de destino existe e aceita gravação"
else
  say FAIL "Pasta $DEST não existe ou não aceita gravação" "confira SSH_DEPLOY_PATH e o site no hPanel"
  exit 0
fi

# Outro projeto PHP na pasta (a conta também hospeda outros sites): o envio com --delete o
# apagaria. Só segue com a pasta vazia, com a página padrão da Hostinger ou com este projeto.
if [ -f "$DEST/composer.json" ] && [ ! -f "$DEST/artisan" ]; then
  say FAIL "A pasta $DEST tem outro projeto (composer.json sem artisan), que o envio apagaria" "confira SSH_DEPLOY_PATH: a pasta deve ser a do aorern.org (domains/aorern.org/public_html)"
  exit 0
fi

PHP=""
for c in /opt/alt/php84/usr/bin/php /opt/alt/php83/usr/bin/php /opt/alt/php85/usr/bin/php /usr/bin/php8.4 php; do
  if command -v "$c" > /dev/null 2>&1 && "$c" -r "exit(PHP_VERSION_ID >= $REQ_ID ? 0 : 1);"; then PHP="$c"; break; fi
done
if [ -n "$PHP" ]; then
  say OK "PHP no SSH: $("$PHP" -r 'echo PHP_VERSION;') ($PHP)"
else
  say FAIL "Nenhum PHP compatível no SSH" "a Hostinger precisa oferecer PHP com a versão mínima exigida"
  PHP=php
fi
command -v rsync > /dev/null && say OK "rsync disponível" || say FAIL "rsync ausente no servidor" "peça à Hostinger ou use outro método de envio"

# Arquivo de teste para a web: na pasta public/ se o projeto já estiver lá (o .htaccess da raiz
# encaminha tudo para public/), senão na raiz.
TOKEN="pv$(date +%s)$RANDOM$RANDOM"
PROBE_DIR="$DEST"; [ -f "$DEST/.htaccess" ] && [ -d "$DEST/public" ] && PROBE_DIR="$DEST/public"
printf '<?php echo "%s|".PHP_VERSION_ID."|".PHP_VERSION;\n' "$TOKEN" > "$PROBE_DIR/$TOKEN.php"
say PROBE "$TOKEN" ""

if [ -f "$DEST/.env" ]; then
  say OK ".env presente"
  "$PHP" -r '
    $env = [];
    foreach (file($argv[1], FILE_IGNORE_NEW_LINES) as $line) {
        if (preg_match("/^\s*([A-Z0-9_]+)\s*=\s*(.*)$/", $line, $m) !== 1) continue;
        $v = trim($m[2]);
        if (preg_match("/^\"(.*)\"$/s", $v, $q)) $v = stripcslashes($q[1]);
        elseif (preg_match("/^\x27(.*)\x27$/s", $v, $q)) $v = $q[1];
        else $v = trim(preg_replace("/\s+#.*$/", "", $v));
        $env[$m[1]] = $v;
    }
    $say = fn ($s, $t, $h = "") => print("$s;$t;$h\n");
    $key = $env["APP_KEY"] ?? "";
    str_starts_with($key, "base64:") && strlen(base64_decode(substr($key, 7))) === 32
        ? $say("OK", "APP_KEY preenchida")
        : $say("FAIL", "APP_KEY vazia ou inválida", "gere com php artisan key:generate --show e cole no .env");
    rtrim($env["APP_URL"] ?? "", "/") === $argv[2]
        ? $say("OK", "APP_URL = ".$argv[2])
        : $say("FAIL", "APP_URL é \"".($env["APP_URL"] ?? "")."\", esperado ".$argv[2], "corrija APP_URL (e SITE_URL) no .env");
    $driver = $env["DB_CONNECTION"] ?? "sqlite";
    try {
        if ($driver === "sqlite") {
            $db = $env["DB_DATABASE"] ?? "database/database.sqlite";
            $db = str_starts_with($db, "/") ? $db : dirname($argv[1])."/".$db;
            new PDO("sqlite:".$db);
        } else {
            new PDO(sprintf("%s:host=%s;port=%s;dbname=%s", $driver === "mariadb" ? "mysql" : $driver, $env["DB_HOST"] ?? "localhost", $env["DB_PORT"] ?? "3306", $env["DB_DATABASE"] ?? ""),
                $env["DB_USERNAME"] ?? "", $env["DB_PASSWORD"] ?? "", [PDO::ATTR_TIMEOUT => 10]);
        }
        $say("OK", "Banco conecta ($driver, ".($env["DB_DATABASE"] ?? "").")");
    } catch (Throwable $e) {
        $say("FAIL", "Banco não conecta: ".str_replace(";", ",", $e->getMessage()),
            "confira DB_DATABASE, DB_USERNAME e DB_PASSWORD; senha com #, espaço ou $ vai entre aspas: DB_PASSWORD=\"...\"");
    }
  ' "$DEST/.env" "$SITE"
else
  say FAIL ".env ausente em $DEST" "crie a partir de deploy/hostinger/env.production.example, com APP_KEY e dados do banco"
fi
REMOTE_SCRIPT
)"

echo "2. Servidor"
TOKEN=""
while IFS=';' read -r status text hint; do
  case "$status" in
    OK) ok "$text" ;;
    FAIL) fail "$text" "$hint" ;;
    PROBE) TOKEN="$text" ;;
  esac
done <<< "$REMOTE_OUT"

# 3. Web: o arquivo de teste aparece no endereço? Com qual PHP?
echo "3. Site"
if [ -n "$TOKEN" ]; then
  BODY="$(curl -sS --max-time 20 "$SITE/$TOKEN.php?nocache=$RANDOM" 2> /tmp/preflight-curl.err)"
  CURL_EXIT=$?
  remote "$DEST" "$TOKEN" <<< 'rm -f "$1/$2.php" "$1/public/$2.php"' > /dev/null 2>&1
  if [ $CURL_EXIT -ne 0 ]; then
    if grep -qi 'certificate\|SSL' /tmp/preflight-curl.err; then
      fail "HTTPS com problema: $(head -c 160 /tmp/preflight-curl.err)" "ative o SSL do site no hPanel (Segurança → SSL)"
    else
      fail "Endereço não responde: $(head -c 160 /tmp/preflight-curl.err)" "confira o DNS e se o site existe no hPanel"
    fi
  elif [[ "$BODY" == "$TOKEN|"* ]]; then
    ok "HTTPS válido e o endereço serve a pasta de destino"
    IFS='|' read -r _ WEB_ID WEB_VER <<< "$BODY"
    if [ "$WEB_ID" -ge "$REQ_ID" ]; then
      ok "PHP do site: $WEB_VER"
    else
      fail "PHP do site é $WEB_VER, o projeto exige $REQ ou mais" "no hPanel, mude o PHP do site; se for subdomínio dentro de outro site, crie-o como site próprio (herda o PHP do site principal)"
    fi
  else
    fail "O endereço não serve a pasta de destino (o arquivo de teste não apareceu)" "descubra a pasta real do site no hPanel e ajuste SSH_DEPLOY_PATH"
  fi
fi

echo
if [ "$FAILS" -gt 0 ]; then
  echo "Pré-voo: $FAILS problema(s). Nada foi enviado."
  exit 1
fi
echo "Pré-voo: tudo certo."
