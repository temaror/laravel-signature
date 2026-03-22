#!/usr/bin/env bash
set -euo pipefail
cd "$(dirname "$0")/.."
docker compose build
docker compose run --rm app composer install --no-interaction
# key:generate требует существующий .env (иначе ошибка file_get_contents .env)
if [[ ! -f laravel/.env ]]; then
  cp laravel/.env.example laravel/.env
fi
docker compose run --rm app php artisan key:generate --force
docker compose run --rm app php artisan migrate --force
docker compose up -d
echo "Готово: http://localhost:${HTTP_PORT:-8081}"
