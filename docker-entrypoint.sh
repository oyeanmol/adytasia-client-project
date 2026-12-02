#!/bin/sh
set -e

export PORT="${PORT:-10000}"

mkdir -p /run/nginx /var/www/html/database /var/www/html/uploads/tickets
chown -R www-data:www-data /var/www/html/database /var/www/html/uploads

if [ -n "${SQLITE_DB_PATH:-}" ]; then
  mkdir -p "$(dirname "$SQLITE_DB_PATH")"
  chown -R www-data:www-data "$(dirname "$SQLITE_DB_PATH")"
fi

# Initialize SQLite schema & public catalogue seed as www-data
su -s /bin/sh www-data -c 'php -r "require '\''/var/www/html/includes/db.php'\''; get_db();"'

# Render Nginx site config with dynamic $PORT
envsubst '${PORT}' < /var/www/html/docker/nginx.render.conf.template > /etc/nginx/http.d/default.conf

php-fpm -D
exec nginx -g "daemon off;"
