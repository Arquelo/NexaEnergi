# -----------------------------------------------------------------------------
# Reverse proxy / front del orchestrator — Alpine, non-root
# -----------------------------------------------------------------------------
FROM nginx:1.27-alpine AS runtime

RUN rm -f /etc/nginx/conf.d/default.conf \
    && addgroup -g 1000 -S appgroup 2>/dev/null || true \
    && adduser -u 1000 -S appuser -G appgroup 2>/dev/null || true \
    && mkdir -p /var/cache/nginx /var/run \
    && chown -R nginx:nginx /var/cache/nginx /var/run /var/log/nginx

COPY docker/nginx/default.conf /etc/nginx/conf.d/default.conf
COPY docker/nginx/nginx.conf /etc/nginx/nginx.conf

# Solo assets públicos (el PHP lo atiende php-fpm)
COPY --chown=nginx:nginx public /var/www/html/public

USER nginx

EXPOSE 8080

CMD ["nginx", "-g", "daemon off;"]
