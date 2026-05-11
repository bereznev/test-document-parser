FROM php:8.5-fpm-bookworm

RUN set -eux; \
  apt-get update; \
  buildDeps=" \
    autoconf \
    pkg-config \
    build-essential \
    libtool \
    re2c \
    file \
  "; \
  apt-get install -y --no-install-recommends \
    $buildDeps \
    $PHPIZE_DEPS \
    tzdata \
    libargon2-1 libargon2-dev \
    libicu-dev \
    libpq-dev \
    libmemcached-dev \
    librabbitmq-dev \
    libfreetype6-dev \
    libjpeg62-turbo-dev \
    libpng-dev \
    libxml2-dev \
    libzip-dev \
    imagemagick \
    libmagickwand-dev \
    zlib1g-dev \
    inkscape  \
    memcached \
    unzip ca-certificates curl wget gnupg nano mc vim; \
    pecl install; \
    docker-php-ext-configure gd --with-freetype --with-jpeg; \
    docker-php-ext-install -j"$(nproc)" \
    pdo_mysql \
    pdo_pgsql \
    pgsql \
    intl \
    gd \
    zip; \
    pecl install memcached; \
    docker-php-ext-enable memcached; \
    apt-get clean; \
    rm -rf /var/lib/apt/lists/*

# redis install
RUN pecl install redis && docker-php-ext-enable redis;

RUN docker-php-ext-install bcmath;

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

COPY ./docker/php-fpm/docker-fpm-entrypoint /usr/local/bin/
RUN chmod +x /usr/local/bin/docker-fpm-entrypoint

RUN usermod --non-unique --uid 33 www-data && groupmod --non-unique --gid 33 www-data; \
    apt-get purge -y --auto-remove $buildDeps; \
  rm -rf /var/lib/apt/lists/* /tmp/*

RUN mkdir -p /var/www/.config/psysh /var/www/.local/share/psysh &&  \
    chown -R www-data:www-data /var/www/.config /var/www/.local;

RUN useradd -u 1000 -g www-data -m appuser
USER appuser

WORKDIR /app

ENTRYPOINT ["docker-fpm-entrypoint"]

CMD []
