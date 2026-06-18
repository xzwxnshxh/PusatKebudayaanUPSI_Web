#!/usr/bin/env sh
set -eu

mkdir -p \
  storage/framework/cache/data \
  storage/framework/sessions \
  storage/framework/views \
  storage/logs \
  storage/app/public \
  bootstrap/cache

required_env="APP_KEY APP_URL DB_CONNECTION DB_HOST DB_DATABASE DB_USERNAME DB_PASSWORD SUPABASE_URL SUPABASE_ANON_KEY ADMIN_USERNAME ADMIN_PASSWORD"

for name in $required_env; do
  eval "value=\${$name:-}"
  if [ -z "$value" ]; then
    echo "Missing required environment variable: $name" >&2
    exit 1
  fi
done

chown -R www-data:www-data storage bootstrap/cache

php artisan config:clear --no-interaction
php artisan cache:clear --no-interaction || true
php artisan storage:link --no-interaction || true
php artisan migrate --force --no-interaction
php artisan config:cache --no-interaction
php artisan view:cache --no-interaction

exec "$@"
