#!/bin/bash

# Start the Laravel queue worker
php artisan queue:work redis &

# Call the original Docker entrypoint script
exec docker-php-entrypoint "$@" 


