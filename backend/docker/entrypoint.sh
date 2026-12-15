#!/usr/bin/env bash
set -euo pipefail

cd /var/www/html

if [ -n "${PORT:-}" ]; then
    sed -i "s/Listen 80/Listen ${PORT}/" /etc/apache2/ports.conf
    sed -i "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf
fi

mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
chmod -R ug+rwx storage bootstrap/cache

if [ -z "${APP_KEY:-}" ]; then
    export APP_KEY="base64:$(php -r 'echo base64_encode(random_bytes(32));')"
fi

if [ "${DB_CONNECTION:-pgsql}" = "pgsql" ]; then
    echo "Esperando conexión a PostgreSQL..."
    for i in $(seq 1 20); do
        if php -r '
            $host = getenv("DB_HOST") ?: "127.0.0.1";
            $port = getenv("DB_PORT") ?: "5432";
            $db   = getenv("DB_DATABASE") ?: "laravel";
            $user = getenv("DB_USERNAME") ?: "root";
            $pass = getenv("DB_PASSWORD") ?: "";
            $ssl  = getenv("DB_SSLMODE") ?: "prefer";
            $dsn  = "pgsql:host=$host;port=$port;dbname=$db;sslmode=$ssl";
            new PDO($dsn, $user, $pass, [PDO::ATTR_TIMEOUT => 3]);
        ' >/dev/null 2>&1; then
            echo "PostgreSQL listo."
            break
        fi
        sleep 2
    done
fi

php artisan migrate --force

if [ "${AUTO_SEED:-true}" = "true" ]; then
    php artisan db:seed --class=EquipoSeeder --force
fi

exec apache2-foreground
