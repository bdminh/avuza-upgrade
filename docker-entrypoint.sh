#!/bin/sh
set -e

cd /var/www/html

if [ -z "$APP_KEY" ]; then
    export APP_KEY="base64:$(php -r 'echo base64_encode(random_bytes(32));')"
fi

export SESSION_DRIVER="${SESSION_DRIVER:-file}"
export CACHE_STORE="${CACHE_STORE:-file}"
export QUEUE_CONNECTION="${QUEUE_CONNECTION:-sync}"

php artisan config:clear >/dev/null 2>&1 || true
php artisan optimize >/dev/null 2>&1 || true

exec apache2-foreground
