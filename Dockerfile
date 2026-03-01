FROM node:20-alpine AS base

WORKDIR /app

# Dependencies
COPY package.json package-lock.json ./
RUN npm ci --omit=dev

# Source
COPY . .

# Generate Prisma client
RUN npx prisma@5.22.0 generate

# Build Next.js
RUN npm run build

# Build Worker
RUN npm run worker:build

# Production
FROM node:20-alpine AS runner
WORKDIR /app

ENV NODE_ENV=production

COPY --from=base /app/package.json ./
COPY --from=base /app/node_modules ./node_modules
COPY --from=base /app/.next ./.next
COPY --from=base /app/public ./public
COPY --from=base /app/dist ./dist
COPY --from=base /app/prisma ./prisma
COPY --from=base /app/next.config.ts ./

EXPOSE 3000

CMD ["npm", "start"]
