FROM php:8.3-fpm-bookworm AS base

WORKDIR /var/www

RUN apt-get update && apt-get install -y --no-install-recommends \
    git \
    curl \
    unzip \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    libzip-dev \
    libpq-dev \
    libsqlite3-dev \
    libfcgi-bin \
    && docker-php-ext-install -j"$(nproc)" \
        pdo_mysql \
        pdo_pgsql \
        pdo_sqlite \
        mbstring \
        exif \
        pcntl \
        bcmath \
        gd \
        zip \
    && pecl install redis \
    && docker-php-ext-enable redis \
    && rm -rf /var/lib/apt/lists/* /tmp/pear

FROM base AS vendor

COPY --from=composer:2.8 /usr/bin/composer /usr/bin/composer
COPY composer.json composer.lock ./
RUN composer install \
    --no-dev \
    --prefer-dist \
    --no-interaction \
    --no-progress \
    --no-scripts \
    --optimize-autoloader

FROM base AS runtime

ARG UID=1000
ARG GID=1000

RUN groupadd --gid "${GID}" appuser \
    && useradd --uid "${UID}" --gid appuser --shell /bin/bash --create-home appuser \
    && printf '[global]\npid = /tmp/php-fpm.pid\nerror_log = /proc/self/fd/2\n\n[www]\nping.path = /ping\nping.response = pong\n' > /usr/local/etc/php-fpm.d/zz-runtime.conf

COPY --from=composer:2.8 /usr/bin/composer /usr/bin/composer
COPY --chown=appuser:appuser . /var/www
COPY --from=vendor --chown=appuser:appuser /var/www/vendor /var/www/vendor

RUN mkdir -p \
    /var/www/storage/framework/cache/data \
    /var/www/storage/framework/sessions \
    /var/www/storage/framework/views \
    /var/www/storage/logs \
    /var/www/bootstrap/cache \
    && chown -R appuser:appuser /var/www/storage /var/www/bootstrap/cache

USER appuser

HEALTHCHECK --interval=30s --timeout=5s --start-period=10s --retries=3 \
    CMD SCRIPT_NAME=/ping SCRIPT_FILENAME=/ping REQUEST_METHOD=GET cgi-fcgi -bind -connect 127.0.0.1:9000 | grep -q pong

CMD ["php-fpm"]
