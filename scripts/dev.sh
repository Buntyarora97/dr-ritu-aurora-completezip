#!/usr/bin/env bash
set -euo pipefail

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
DATA_DIR="${MARIADB_DATADIR:-$ROOT/.dev-data/mysql}"
DB_PORT="${MARIADB_PORT:-3307}"
SOCKET="$DATA_DIR/mysql.sock"
PID_FILE="$DATA_DIR/mysql.pid"
LOG_FILE="/tmp/dr-ritu-mariadb.log"
DB_PID=""

mkdir -p "$DATA_DIR"

if [[ ! -d "$DATA_DIR/mysql" ]]; then
  mariadb-install-db \
    --datadir="$DATA_DIR" \
    --auth-root-authentication-method=normal \
    --skip-test-db \
    --user="$(id -un)"
fi

if ! mariadb-admin --protocol=socket --socket="$SOCKET" --user=root ping >/dev/null 2>&1; then
  mariadbd \
    --datadir="$DATA_DIR" \
    --socket="$SOCKET" \
    --pid-file="$PID_FILE" \
    --user="$(id -un)" \
    --bind-address=127.0.0.1 \
    --port="$DB_PORT" \
    --log-error="$LOG_FILE" &
  DB_PID=$!

  ready=0
  for _ in $(seq 1 40); do
    if mariadb-admin --protocol=socket --socket="$SOCKET" --user=root ping >/dev/null 2>&1; then
      ready=1
      break
    fi
    sleep 0.25
  done
  if [[ "$ready" != "1" ]]; then
    cat "$LOG_FILE" >&2 || true
    exit 1
  fi
fi

db_cli=(mariadb --protocol=socket --socket="$SOCKET" --user=root)
has_schema="$("${db_cli[@]}" -N -e "SELECT COUNT(*) FROM information_schema.tables WHERE table_schema='dr_ritu_aurora' AND table_name='roles'")"
if [[ "$has_schema" == "0" ]]; then
  "${db_cli[@]}" < "$ROOT/database/schema.sql"
  "${db_cli[@]}" < "$ROOT/database/seed.sql"
fi

export DB_HOST="127.0.0.1:$DB_PORT"
export DB_NAME="dr_ritu_aurora"
export DB_USER="root"
export DB_PASS=""
export APP_ENV="development"
export APP_URL=""

cleanup() {
  if [[ -n "$DB_PID" ]]; then
    kill "$DB_PID" >/dev/null 2>&1 || true
    wait "$DB_PID" 2>/dev/null || true
  fi
}
trap cleanup EXIT
trap 'cleanup; exit 0' INT TERM

php "$ROOT/scripts/migrate.php"
php -S 0.0.0.0:5000 -t "$ROOT" "$ROOT/scripts/router.php"
