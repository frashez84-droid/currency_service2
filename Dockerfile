ARG PHP_IMAGE

FROM $PHP_IMAGE AS base
RUN apt-get update -yqq && \
    apt-get install -yqq \
      libmemcached-dev \
      libevent-dev \
      zlib1g-dev \
      libcurl4-openssl-dev \
      unzip \
      libzip-dev \
      libgmp-dev \
      zlib1g-dev \
      libpng-dev \
      libmcrypt-dev \
      git \
      procps && \
      apt-get clean && \
      pecl install \
      memcached-3.2.0 && \
      docker-php-ext-enable \
      memcached
RUN docker-php-ext-install pdo_mysql && \
    docker-php-ext-install bcmath    && \
    docker-php-ext-install gmp       && \
    docker-php-ext-install gd        && \
    docker-php-ext-install zip       && \
    docker-php-ext-install opcache   && \
    docker-php-ext-install sockets
WORKDIR /var/www/html

FROM base AS composer
COPY ./docker/php/composer.sh composer.sh
RUN chmod +x ./composer.sh && ./composer.sh && rm -f ./composer.sh

FROM composer AS local
RUN pecl install xdebug && \
    docker-php-ext-enable xdebug
COPY ./docker/php/php.dev.ini /usr/local/etc/php/php.ini
COPY ./docker/php/opcache.dev.ini /usr/local/etc/php/conf.d/opcache.ini
COPY ./docker/php/xdebug.dev.ini /usr/local/etc/php/conf.d/xdebug.ini

FROM composer AS pipeline
ARG GITLAB_TOKEN
RUN pecl install xdebug && \
    docker-php-ext-enable xdebug
COPY --chown=www-data ./src /var/www/html
COPY ./docker/php/php.dev.ini /usr/local/etc/php/php.ini
COPY ./docker/php/opcache.dev.ini /usr/local/etc/php/conf.d/opcache.ini
COPY ./docker/php/xdebug.dev.ini /usr/local/etc/php/conf.d/xdebug.ini
RUN mkdir -p /var/www/.composer/cache/vcs && chown -R www-data /var/www/.composer
ADD https://binaries.sonarsource.com/Distribution/sonar-scanner-cli/sonar-scanner-cli-5.0.1.3006-linux.zip /tmp
RUN unzip /tmp/sonar-scanner-cli-5.0.1.3006-linux.zip -d /tmp && \
    mv /tmp/sonar-scanner-5.0.1.3006-linux/ /opt/sonar-scanner && \
    rm /tmp/sonar-scanner-cli-5.0.1.3006-linux.zip
USER www-data
RUN composer config http-basic.gitlab.tastyteam.cc gitlab-ci-token $GITLAB_TOKEN && composer install --no-cache --optimize-autoloader --no-dev
RUN composer require phpbench/phpbench --dev --no-scripts

FROM composer AS general
ARG GITLAB_TOKEN
COPY --chown=www-data ./src /var/www/html
USER www-data
RUN composer config http-basic.gitlab.tastyteam.cc gitlab-ci-token $GITLAB_TOKEN && composer install --no-cache --optimize-autoloader --no-dev
