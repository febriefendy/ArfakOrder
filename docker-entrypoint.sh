#!/bin/bash
set -e

PORT="${PORT:-80}"
sed -i "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -i "s/:80>/:${PORT}>/g" /etc/apache2/sites-available/000-default.conf

if [ -n "${MYSQLHOST}" ] || [ -n "${DB_HOST}" ] || [ -n "${MYSQL_URL}" ] || [ -n "${DATABASE_URL}" ]; then
    php /var/www/html/database/init_cloud.php || true
fi

exec apache2-foreground
