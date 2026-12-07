# syntax=docker/dockerfile:1.7

# ---------------------------------------------------------------------------
# Etapa 1: compilar pdo_mysql. La imagen final no lleva toolchain.
# ---------------------------------------------------------------------------
FROM php:8.4-fpm AS build

SHELL ["/bin/bash", "-o", "pipefail", "-c"]

RUN docker-php-ext-install -j"$(nproc)" pdo_mysql

# ---------------------------------------------------------------------------
# Etapa 2: PHP-FPM únicamente. Caddy será el servidor HTTP.
# El código de la aplicación se monta desde /srv/apps/final-dwes/current.
# ---------------------------------------------------------------------------
FROM php:8.4-fpm

ARG VERSION=dev
ARG REVISION=unknown

LABEL org.opencontainers.image.title="Final DWES PHP-FPM" \
      org.opencontainers.image.description="Runtime PHP-FPM de JTGDWESAplicacionFinal" \
      org.opencontainers.image.source="https://github.com/M3LAR/JTGDWESAplicacionFinal" \
      org.opencontainers.image.version="${VERSION}" \
      org.opencontainers.image.revision="${REVISION}"

COPY --from=build /usr/local/lib/php/extensions/*/pdo_mysql.so /tmp/pdo_mysql.so

RUN install -m 0644 /tmp/pdo_mysql.so "$(php -r 'echo ini_get("extension_dir");')/pdo_mysql.so" \
    && rm -f /tmp/pdo_mysql.so \
    && printf 'extension=pdo_mysql\n' > /usr/local/etc/php/conf.d/docker-php-ext-pdo_mysql.ini

EXPOSE 9000
