# -----------------------------------------------------------------------------
# Servicio auxiliar: recolector de logs (mock) — multi-stage, non-root, Alpine
# -----------------------------------------------------------------------------
FROM node:20-alpine AS build
WORKDIR /app
COPY server.js package.json ./

FROM node:20-alpine AS runtime
WORKDIR /app
COPY --from=build --chown=node:node /app/ ./
USER node
EXPOSE 3100
ENV NODE_ENV=production
CMD ["node", "server.js"]
