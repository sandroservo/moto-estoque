FROM php:8.2-cli

RUN apt-get update && apt-get install -y \
    libxml2-dev \
    libssl-dev \
    libgd-dev \
    libzip-dev \
    unzip \
    git \
    && docker-php-ext-install xml soap gd zip \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app

COPY . .

# Install sped-nfe dependencies if composer.json exists in subdirs
RUN if [ -f sped-nfe-master/composer.json ]; then \
    cd sped-nfe-master && composer install --no-dev --no-interaction --optimize-autoloader; \
    fi

RUN if [ -f sped-da-master/composer.json ]; then \
    cd sped-da-master && composer install --no-dev --no-interaction --optimize-autoloader; \
    fi

RUN mkdir -p /data/nfe /certs

EXPOSE 8080

CMD ["php", "-S", "0.0.0.0:8080", "-t", "public", "public/index.php"]
