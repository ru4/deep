FROM shinsenter/laravel:latest
WORKDIR /var/www/html

# Install necessary PHP extensions
#RUN docker-php-ext-install pdo pdo_mysql

# Install Composer
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# Install Xdebug
# Update package list and install build dependencies
RUN apt-get update && apt-get install -y \
    autoconf \
    build-essential \
    libssl-dev \
    pkg-config \
    && pecl install xdebug \
    && docker-php-ext-enable xdebug \
    && apt-get remove -y autoconf build-essential libssl-dev pkg-config \
    && apt-get autoremove -y \
    && rm -rf /var/lib/apt/lists/* /tmp/* /var/tmp/*
# Copy the Xdebug configuration
COPY ./xdebug.ini /usr/local/etc/php/conf.d/xdebug.ini

# Copy existing application code
COPY . .

# # Optional: Install Composer dependencies
# RUN composer install