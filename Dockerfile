FROM dunglas/frankenphp:1-php8.3

ARG UID=1000
ARG GID=1000

RUN install-php-extensions \
        pdo_mysql mbstring gd zip bcmath opcache redis pcntl \
    && apt-get update && apt-get install -y --no-install-recommends \
        git unzip curl ca-certificates gnupg \
    && curl -fsSL https://deb.nodesource.com/setup_22.x | bash - \
    && apt-get install -y --no-install-recommends nodejs \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

RUN useradd -G www-data,root -u "${UID}" -d /home/laravel laravel \
    && mkdir -p /home/laravel/.composer /var/www/html/vendor /var/www/html/node_modules /tmp/frankenphp-data /tmp/frankenphp-config \
    && chown -R laravel:laravel /home/laravel /var/www/html /tmp/frankenphp-data /tmp/frankenphp-config

ENV XDG_DATA_HOME=/tmp/frankenphp-data
ENV XDG_CONFIG_HOME=/tmp/frankenphp-config

COPY docker/php/php.ini /usr/local/etc/php/conf.d/99-app.ini
COPY docker/entrypoint.sh /usr/local/bin/entrypoint
RUN chmod +x /usr/local/bin/entrypoint

WORKDIR /var/www/html

USER laravel

ENTRYPOINT ["entrypoint"]
CMD ["php", "artisan", "octane:start", "--server=frankenphp", "--host=0.0.0.0", "--port=8000", "--workers=24", "--max-requests=2000"]
