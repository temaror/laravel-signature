#!/bin/sh
# Без set -e: chown/mkdir на bind-mount иногда дают ошибку — не ронять php-fpm
mkdir -p \
  /var/www/html/storage/framework/views \
  /var/www/html/storage/framework/cache \
  /var/www/html/storage/framework/sessions \
  /var/www/html/storage/logs \
  /var/www/html/bootstrap/cache
chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache 2>/dev/null || true
exec /usr/local/bin/docker-php-entrypoint "$@"
