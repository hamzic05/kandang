
# FROM php:8.3-cli-bookworm


# RUN apt-get update && apt-get install -y \
#     git \
#     curl \
#     unzip \
#     zip \
#     libzip-dev \
#     libicu-dev \
#     libonig-dev \
#     libxml2-dev \
#     libssl-dev \
#     && docker-php-ext-install -j$(nproc) \
#         pdo_mysql \
#         mbstring \
#         zip \
#         intl \
#         bcmath \
#         pcntl \
#         sockets \
#         opcache \
#     && rm -rf /var/lib/apt/lists/*


# COPY --from=composer:2 /usr/bin/composer /usr/bin/composer


# WORKDIR /var/www/html


# EXPOSE 8000


# CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8000"]



FROM php:8.4-cli-bookworm

RUN apt-get update && apt-get install -y \
    git \
    curl \
    unzip \
    zip \
    libzip-dev \
    libicu-dev \
    libonig-dev \
    libxml2-dev \
    && docker-php-ext-install \
    pdo_mysql \
    mbstring \
    bcmath \
    exif \
    pcntl \
    intl \
    zip \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

EXPOSE 8000

CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8000"]
