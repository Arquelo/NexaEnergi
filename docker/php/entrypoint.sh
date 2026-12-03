#!/bin/sh
set -e

# Permisos de escritura en volúmenes montados (si existen)
mkdir -p \
  storage/framework/cache \
  storage/framework/sessions \
  storage/framework/views \
  storage/logs \
  storage/app/public/pdfs \
  storage/app/public/cotizaciones \
  bootstrap/cache \
  2>/dev/null || true

# Caché de config solo si hay APP_KEY (evita fallar en bootstrap vacío)
if [ -n "${APP_KEY:-}" ] && [ -f artisan ]; then
  php artisan storage:link 2>/dev/null || true
  php artisan config:cache 2>/dev/null || true
  php artisan route:cache 2>/dev/null || true
fi

exec "$@"
