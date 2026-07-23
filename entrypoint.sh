#!/bin/sh
set -e

cd /var/www/html

if [ -f composer.json ]; then
    composer install --no-interaction --optimize-autoloader
fi

if [ -f package.json ]; then
    npm install
    npm run build
fi

exec "$@"
