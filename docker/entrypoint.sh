#!/usr/bin/env sh
set -eu

PORT="${PORT:-8080}"

sed -ri "s/Listen [0-9]+/Listen ${PORT}/" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:[0-9]+>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache

# Inisialisasi skema & data demo sekali otomatis bila database Railway masih kosong
if [ -n "${DB_HOST:-}" ] && [ -n "${DB_DATABASE:-}" ] && [ -n "${DB_USERNAME:-}" ] && [ -f database/pacific_jaya_railway.sql ]; then
    DB_PORT_VAL="${DB_PORT:-3306}"
    if [ -n "${DB_PASSWORD:-}" ]; then
        export MYSQL_PWD="${DB_PASSWORD}"
    else
        unset MYSQL_PWD || true
    fi

    i=0
    until mariadb -h "$DB_HOST" -P "$DB_PORT_VAL" -u "$DB_USERNAME" -e "SELECT 1" "$DB_DATABASE" >/dev/null 2>&1; do
        i=$((i + 1))
        if [ "$i" -ge 15 ]; then
            echo "Menunggu koneksi MariaDB/MySQL gagal setelah 15 percobaan; lanjut start Apache."
            break
        fi
        sleep 1
    done

    HAS_BARANG=$(mariadb -h "$DB_HOST" -P "$DB_PORT_VAL" -u "$DB_USERNAME" -N -s -e "SHOW TABLES LIKE 'barang';" "$DB_DATABASE" 2>/dev/null || true)
    if [ -z "$HAS_BARANG" ]; then
        echo "Mengimpor database/pacific_jaya_railway.sql ke ${DB_DATABASE}..."
        mariadb -h "$DB_HOST" -P "$DB_PORT_VAL" -u "$DB_USERNAME" "$DB_DATABASE" < database/pacific_jaya_railway.sql
        echo "Impor skema Pacific Jaya selesai."
    fi

    unset MYSQL_PWD || true
fi

php artisan config:clear >/dev/null 2>&1 || true
php artisan view:cache >/dev/null 2>&1 || true

exec apache2-foreground
