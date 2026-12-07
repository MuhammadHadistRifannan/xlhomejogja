#!/bin/sh
set -e
cd /var/www

# Render memberi port lewat $PORT
sed -i "s/__PORT__/${PORT:-10000}/" /etc/nginx/http.d/default.conf

mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views \
         storage/logs storage/app/public public/uploads/posters database
[ -f database/database.sqlite ] || touch database/database.sqlite

chown -R www-data:www-data storage bootstrap/cache public/uploads database
chmod -R 775 storage bootstrap/cache public/uploads database

php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache

php-fpm -D
exec nginx -g 'daemon off;'
