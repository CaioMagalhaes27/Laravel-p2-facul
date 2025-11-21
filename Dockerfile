FROM php:8.3-fpm

# Instalação de extensões do PHP e dependências
RUN apt-get update && apt-get install -y \
    build-essential \
    libpng-dev \
    libjpeg62-turbo-dev \
    libfreetype6-dev \
    locales \
    zip \
    jpegoptim optipng pngquant gifsicle \
    unzip \
    git \
    curl \
    libonig-dev \
    libxml2-dev \
    libzip-dev \
    libicu-dev \
    sudo

# Limpa o cache
RUN apt-get clean && rm -rf /var/lib/apt/lists/*

# Configurações de extensões para o Laravel
RUN docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install pdo pdo_mysql mbstring exif pcntl bcmath gd sockets zip intl

# Instalação do Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Configuração de timezone e locale
RUN echo "date.timezone=America/Sao_Paulo" >> /usr/local/etc/php/conf.d/docker-php-ext-date.ini
RUN locale-gen en_US.UTF-8

WORKDIR /var/www