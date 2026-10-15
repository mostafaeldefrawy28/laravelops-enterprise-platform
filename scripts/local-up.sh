#!/usr/bin/env bash
set -Eeuo pipefail

ROOT=$(CDPATH='' cd -- "$(dirname -- "$0")/.." && pwd)
ENV_FILE="${ROOT}/.env.local"
PROJECT="${LOCAL_PROJECT_NAME:-laravelops-local}"
MYSQL_IMAGE='mysql:8.0.46@sha256:7dcddc01f13bab2f15cde676d44d01f61fc9f99fe7785e86196dfc07d358ae2b'
PHASE=prerequisites
BUILD=true

fail() { printf 'Error: %s\n' "$*" >&2; exit 1; }
on_error() {
  local status=$?
  printf 'Local startup failed during %s (exit %s). Existing volumes were preserved.\n' "$PHASE" "$status" >&2
  exit "$status"
}
trap on_error ERR

case "${1:-}" in
  '') ;;
  --no-build) BUILD=false ;;
  --help)
    printf '%s\n' 'Usage: ./scripts/local-up.sh [--no-build]' \
      'Uses .env.local and the laravelops-local Compose project.' \
      'First build downloads pinned images and dependencies inside Docker.'
    exit 0 ;;
  *) fail 'Unknown option. Use --help.' ;;
esac
[[ $# -le 1 ]] || fail 'Pass at most one option.'
[[ "$PROJECT" =~ ^laravelops-local(-[a-z0-9][a-z0-9_-]*)?$ ]] || fail 'LOCAL_PROJECT_NAME must be laravelops-local or start with laravelops-local-.'

for command in docker curl openssl; do
  command -v "$command" >/dev/null 2>&1 || fail "$command is required."
done
docker compose version >/dev/null
DOCKER_ENDPOINT="${DOCKER_HOST:-$(docker context inspect "$(docker context show)" --format '{{.Endpoints.docker.Host}}')}"
case "$DOCKER_ENDPOINT" in
  unix://*|npipe://*) ;;
  *) fail 'Use a local Docker daemon over a Unix socket or named pipe; remote contexts are refused.' ;;
esac
docker info >/dev/null 2>&1 || fail 'Docker daemon is unavailable.'

PHASE=configuration
if [[ ! -e "$ENV_FILE" ]]; then
  if docker volume inspect "${PROJECT}_dbdata" >/dev/null 2>&1 \
    || docker volume inspect "${PROJECT}_app_storage" >/dev/null 2>&1; then
    fail 'Local data already exists but .env.local is missing. Restore its original credentials and encryption key.'
  fi
  (
    umask 077
    set -o noclobber
    {
      printf 'LOCAL_APP_PORT=8081\nLOCAL_APP_KEY=base64:%s\n' "$(openssl rand -base64 32 | tr -d '\n')"
      printf 'LOCAL_DB_PASSWORD=%s\n' "$(openssl rand -hex 24)"
      printf 'LOCAL_DB_ROOT_PASSWORD=%s\n' "$(openssl rand -hex 24)"
    } > "$ENV_FILE"
  )
  printf '%s\n' 'Created .env.local with local-only credentials (not displayed).'
fi
[[ -f "$ENV_FILE" && ! -L "$ENV_FILE" ]] || fail '.env.local must be a regular file, not a symlink.'

# Parse only documented keys as data; never source an environment file.
# Clear inherited values so a shell or a production .env cannot override them.
unset LOCAL_APP_KEY LOCAL_DB_PASSWORD LOCAL_DB_ROOT_PASSWORD LOCAL_APP_PORT
while IFS= read -r line || [[ -n "$line" ]]; do
  [[ -z "$line" || "$line" == \#* ]] && continue
  key=${line%%=*}
  value=${line#*=}
  case "$key" in
    LOCAL_APP_KEY)
      [[ "$value" =~ ^base64:[A-Za-z0-9+/]{43}=$ ]] || fail 'LOCAL_APP_KEY must be a base64-encoded 32-byte key.' ;;
    LOCAL_DB_PASSWORD|LOCAL_DB_ROOT_PASSWORD)
      [[ "$value" =~ ^[A-Za-z0-9_-]{16,}$ ]] || fail 'Local database passwords must contain at least 16 letters, digits, underscores or hyphens.' ;;
    LOCAL_APP_PORT)
      if [[ ! "$value" =~ ^[1-9][0-9]{0,4}$ ]] || (( value > 65535 )); then
        fail 'LOCAL_APP_PORT must be an integer from 1 to 65535.'
      fi ;;
    *) fail '.env.local contains an unsupported key; use .env.example.' ;;
  esac
  export "$key=$value"
done < "$ENV_FILE"
unset line key value
[[ -n "${LOCAL_APP_KEY:-}" && -n "${LOCAL_DB_PASSWORD:-}" && -n "${LOCAL_DB_ROOT_PASSWORD:-}" ]] || fail 'Required local credentials are missing from .env.local.'
export LOCAL_APP_PORT="${LOCAL_APP_PORT:-8081}"

cd "$ROOT"
compose() {
  docker compose --project-name "$PROJECT" --env-file "$ENV_FILE" -f "$ROOT/docker-compose.yml" "$@"
}
compose config --quiet
START=$SECONDS

PHASE=images
if ! docker image inspect "$MYSQL_IMAGE" >/dev/null 2>&1; then
  compose pull db
fi
if "$BUILD"; then
  PHASE=build
  compose build --pull=false app
else
  docker image inspect laravelops:local >/dev/null 2>&1 || fail 'Local app image is missing; run without --no-build first.'
fi
BUILD_SECONDS=$((SECONDS - START))

PHASE='service health (180 second timeout)'
compose up -d --no-build --pull never --wait --wait-timeout 180

PHASE='isolated database verification'
# PHP variables must reach PHP unchanged, without shell interpolation.
# shellcheck disable=SC2016
compose exec -T app php -r '
require "vendor/autoload.php";
$app = require "bootstrap/app.php";
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
$expected = ["driver" => "mysql", "host" => "db", "port" => "3306", "database" => "laravelops_local", "username" => "laravelops"];
if (!$app->environment("local") || config("database.default") !== "mysql" || !empty(config("database.connections.mysql.url"))) {
    fwrite(STDERR, "Refusing migrations: environment is not the isolated local stack.\n"); exit(1);
}
foreach ($expected as $key => $value) {
    if ((string) config("database.connections.mysql.".$key) !== $value) {
        fwrite(STDERR, "Refusing migrations: local database configuration mismatch.\n"); exit(1);
    }
}
if ($app["db"]->connection()->selectOne("SELECT DATABASE() AS db")->db !== "laravelops_local") {
    fwrite(STDERR, "Refusing migrations: unexpected database.\n"); exit(1);
}
'

PHASE=migrations
compose exec -T app php artisan migrate --database=mysql --force --no-interaction

PHASE='HTTP health verification'
HEALTH=$(curl --noproxy '*' -fsS --max-time 10 "http://127.0.0.1:${LOCAL_APP_PORT}/health")
[[ "$HEALTH" == '{"status":"ok"}' ]] || fail 'Unexpected /health response.'
printf 'LaravelOps is healthy at http://localhost:%s (project: %s).\n' "$LOCAL_APP_PORT" "$PROJECT"
printf 'Measured this run: image preparation/build %ss; total through migrations and /health %ss.\n' "$BUILD_SECONDS" "$((SECONDS - START))"
