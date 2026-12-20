# ---- Tahap 1: build aplikasi dengan Node.js ----
FROM node:22.21-alpine AS build
WORKDIR /app

COPY package.json package-lock.json ./
RUN npm ci

COPY . .
# Alamat API untuk image ini bersifat relatif; Nginx meneruskannya ke service backend.
ARG VITE_API_BASE_URL=/api
RUN npm run build

# ---- Tahap 2: sajikan hasil build dengan Nginx non-root (tanpa node_modules) ----
FROM nginxinc/nginx-unprivileged:1.28-alpine
# root hanya untuk apk; proses akhir tetap nginx (non-root)
USER root
# Modul nginx tidak dipakai (nginx.conf hanya proxy_pass dan try_files). Menghapusnya
# melepas kunci versi nginx sehingga bisa naik, dan memperkecil permukaan serangan.
RUN apk del nginx-module-geoip nginx-module-image-filter nginx-module-njs nginx-module-xslt \
    && apk add --no-cache --upgrade nginx \
    && apk upgrade --no-cache
USER nginx
COPY nginx.conf /etc/nginx/conf.d/default.conf
COPY --from=build --chown=nginx:nginx /app/dist /usr/share/nginx/html
EXPOSE 8080