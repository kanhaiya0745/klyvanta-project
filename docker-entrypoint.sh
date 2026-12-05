#!/bin/sh
set -eu

cd /var/www/html

if [ "${DB_CONNECTION:-sqlite}" = "sqlite" ]; then
    sqlite_path="${DB_DATABASE:-database/database.sqlite}"
    case "$sqlite_path" in
        /*) ;;
        *) sqlite_path="/var/www/html/$sqlite_path" ;;
    esac
    mkdir -p "$(dirname "$sqlite_path")"
    touch "$sqlite_path"
    chown www-data:www-data "$sqlite_path"
fi

php artisan config:cache
php artisan migrate --force

exec php artisan serve --host=0.0.0.0 --port="${PORT:-10000}"
