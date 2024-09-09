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

# Copy the entrypoint script
COPY ./entrypoint.sh /usr/local/bin/entrypoint.sh

# Make the entrypoint script executable
RUN chmod +x /usr/local/bin/entrypoint.sh

# Set the entrypoint to the custom script
ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]