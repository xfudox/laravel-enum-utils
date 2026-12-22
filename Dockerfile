FROM composer:2.9.5 AS composer

FROM php:8.2-cli-bookworm AS php-build

RUN apt-get update \
    && apt-get install -y --no-install-recommends $PHPIZE_DEPS \
    && rm -rf /var/lib/apt/lists/*

RUN pecl install pcov \
    && docker-php-ext-enable pcov

FROM php:8.2-cli-bookworm

ARG UID=1000
ARG GID=1000

RUN apt-get update \
    && apt-get install -y --no-install-recommends git unzip \
    && rm -rf /var/lib/apt/lists/*

COPY --from=php-build /usr/local/lib/php/extensions/ /usr/local/lib/php/extensions/
COPY --from=php-build /usr/local/etc/php/conf.d/docker-php-ext-pcov.ini /usr/local/etc/php/conf.d/docker-php-ext-pcov.ini
COPY --from=composer /usr/bin/composer /usr/local/bin/composer

RUN groupadd --gid "${GID}" app \
    && useradd --uid "${UID}" --gid "${GID}" --create-home --shell /bin/bash app \
    && mkdir -p /app /tmp/composer-cache \
    && chown "${UID}:${GID}" /app /tmp/composer-cache

USER app

WORKDIR /app

ENV COMPOSER_CACHE_DIR=/tmp/composer-cache

CMD ["bash"]
