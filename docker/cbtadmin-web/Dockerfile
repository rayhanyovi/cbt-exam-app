FROM php:7.4-apache-bullseye

RUN set -eux; \
    apt-get update -o Acquire::Retries=5; \
    apt-get install -y --no-install-recommends --fix-missing -o Acquire::Retries=5 \
        ca-certificates \
        curl \
        libcurl4-openssl-dev \
        libfreetype6-dev \
        libicu-dev \
        libjpeg62-turbo-dev \
        libonig-dev \
        libpq-dev \
        libpng-dev \
        libxslt1-dev \
        libxml2-dev \
        libzip-dev \
        unzip \
        zip; \
    rm -rf /var/lib/apt/lists/*

RUN set -eux; \
    docker-php-ext-configure gd --with-freetype --with-jpeg; \
    docker-php-ext-install -j"$(nproc)" \
        bcmath \
        curl \
        exif \
        gd \
        intl \
        mbstring \
        mysqli \
        opcache \
        pdo_pgsql \
        pdo_mysql \
        pgsql \
        soap \
        xsl \
        zip

RUN set -eux; \
    a2enmod headers rewrite expires remoteip; \
    echo "ServerName localhost" > /etc/apache2/conf-available/servername.conf; \
    a2enconf servername

RUN mkdir -p /var/www/html/cbtadmin /home/ujian/www/moodle /home/ujian/www/moodledata

COPY apache-vhost.conf /etc/apache2/sites-available/000-default.conf
COPY php.ini /usr/local/etc/php/conf.d/zz-cbt.ini
