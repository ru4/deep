FROM shinsenter/laravel:php8.3
WORKDIR /var/www/html

# Install necessary PHP extensions
#RUN docker-php-ext-install pdo pdo_mysql


# Install Xdebug
# Update package list and install build dependencies
RUN apt-get update && apt-get install -y \
    autoconf \
    build-essential \
    libssl-dev \
    pkg-config \
    && pecl install xdebug \
    && apt-get remove -y autoconf build-essential libssl-dev pkg-config \
    && apt-get autoremove -y \
    && rm -rf /var/lib/apt/lists/* /tmp/* /var/tmp/*
# Copy the Xdebug configuration
COPY ./xdebug.ini /usr/local/etc/php/conf.d/xdebug.ini

# Copy composer files and run composer install
COPY composer.json composer.lock ./

RUN composer install

# Copy existing application code
COPY . .

