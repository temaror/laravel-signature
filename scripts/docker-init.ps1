# Первый запуск в Docker (из корня nu_laravel):
#   docker compose build
#   docker compose run --rm app composer install
#   copy .env:  copy laravel\.env.example laravel\.env   (обязательно до key:generate)
#   docker compose run --rm app php artisan key:generate --force
#   docker compose run --rm app php artisan migrate --force
#   docker compose up -d
# Приложение: http://localhost:8081 (или HTTP_PORT из .env рядом с compose)

Set-Location $PSScriptRoot\..
docker compose build
docker compose run --rm app composer install --no-interaction
if (-not (Test-Path "laravel\.env")) {
    Copy-Item "laravel\.env.example" "laravel\.env"
}
docker compose run --rm app php artisan key:generate --force
docker compose run --rm app php artisan migrate --force
docker compose up -d
$hp = if ($env:HTTP_PORT) { $env:HTTP_PORT } else { "8081" }
Write-Host "Готово: http://localhost:$hp"
