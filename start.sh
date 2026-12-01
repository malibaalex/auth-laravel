#!/bin/sh
set -e

php artisan config:clear

i=0
until php artisan migrate --force; do
  i=$((i+1))
  if [ "$i" -ge 5 ]; then
    echo "Migration failed after 5 tries"
    exit 1
  fi
  echo "Database not ready, retrying in 5s..."
  sleep 5
done

php artisan db:seed --force

exec php artisan serve --host=0.0.0.0 --port=${PORT:-10000}