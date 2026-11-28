#!/bin/bash
set -e

# Adaptar el puerto de Apache al puerto asignado por Render (variable $PORT)
PORT="${PORT:-80}"
sed -i "s/80/$PORT/g" /etc/apache2/sites-available/000-default.conf /etc/apache2/ports.conf

# Crear .env a partir de .env.example si no existe
if [ ! -f /var/www/html/.env ]; then
    cp /var/www/html/.env.example /var/www/html/.env
fi

# Generar APP_KEY si está vacía
php artisan key:generate --force --no-interaction

# Limpiar y optimizar cachés de Laravel
php artisan config:clear
php artisan route:cache
php artisan view:cache

# Iniciar Apache en primer plano
exec apache2-foreground
