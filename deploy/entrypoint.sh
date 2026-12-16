#!/bin/sh
set -e
cd /var/www/backend
mkdir -p storage/app/public/products storage/framework/cache storage/framework/sessions storage/framework/views storage/logs
chown -R www-data:www-data storage
# wait for MySQL
i=0; until php -r 'try{new PDO("mysql:host=".getenv("DB_HOST").";port=".(getenv("DB_PORT")?:3306), getenv("DB_USERNAME"), getenv("DB_PASSWORD"));}catch(Exception $e){exit(1);}'; do i=$((i+1)); [ $i -gt 60 ] && echo "MySQL not reachable" && exit 1; sleep 2; done
php artisan migrate --force
php artisan db:seed --force
php artisan config:cache && php artisan route:cache && php artisan view:cache
exec "$@"
