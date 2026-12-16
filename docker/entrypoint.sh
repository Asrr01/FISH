#!/bin/sh
set -e

sed -i "s/__PORT__/${PORT:-8080}/g" /etc/nginx/http.d/default.conf

php /var/www/html/artisan config:cache
php /var/www/html/artisan route:cache
php /var/www/html/artisan view:cache

exec /usr/bin/supervisord -c /etc/supervisord.conf