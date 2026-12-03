# -----------------------------------------------------------------------------
# APIs internas simuladas (mocks) — multi-stage, non-root, Alpine
# -----------------------------------------------------------------------------
FROM node:20-alpine AS build
WORKDIR /app
COPY server.js package.json ./

FROM node:20-alpine AS runtime
WORKDIR /app
COPY --from=build --chown=node:node /app/ ./
USER node
EXPOSE 3200
ENV NODE_ENV=production
CMD ["node", "server.js"]
