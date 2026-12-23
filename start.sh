#!/usr/bin/env bash
set -e

php artisan config:clear
php artisan storage:link --force || true
php artisan migrate --force
php artisan db:seed --force

exec php artisan serve --host=0.0.0.0 --port="${PORT:-8080}"
