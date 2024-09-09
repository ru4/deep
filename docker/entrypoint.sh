#!/bin/bash

# Run composer install
composer install
# Run any additional setup or commands

# Call the original Docker entrypoint script
exec docker-php-entrypoint "$@"