# syntax=docker/dockerfile:1.7

# ---------------------------------------------------------------------------
# Etapa 1: compilar pdo_mysql e intl. La imagen final no lleva toolchain.
# ---------------------------------------------------------------------------
FROM php:8.4-fpm AS build

SHELL ["/bin/bash", "-o", "pipefail", "-c"]

RUN apt-get update \
    && apt-get install -y --no-install-recommends libicu-dev \
    && docker-php-ext-install -j"$(nproc)" pdo_mysql intl \
    && rm -rf /var/lib/apt/lists/*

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

# libicu es necesaria en runtime para IntlDateFormatter.
RUN apt-get update \
    && apt-get install -y --no-install-recommends libicu-dev \
    && rm -rf /var/lib/apt/lists/*

COPY --from=build /usr/local/lib/php/extensions/*/pdo_mysql.so /tmp/pdo_mysql.so
COPY --from=build /usr/local/lib/php/extensions/*/intl.so /tmp/intl.so

RUN install -m 0644 /tmp/pdo_mysql.so "$(php -r 'echo ini_get("extension_dir");')/pdo_mysql.so" \
    && install -m 0644 /tmp/intl.so "$(php -r 'echo ini_get("extension_dir");')/intl.so" \
    && rm -f /tmp/pdo_mysql.so /tmp/intl.so \
    && printf 'extension=pdo_mysql\nextension=intl\n' > /usr/local/etc/php/conf.d/zz-app.ini

EXPOSE 9000
