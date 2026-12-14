#!/bin/sh
set -e

php artisan migrate --force
php artisan db:seed --force

export PHP_CLI_SERVER_WORKERS="${PHP_CLI_SERVER_WORKERS:-2}"

exec php artisan serve --host=0.0.0.0 --port="${PORT:-8080}"