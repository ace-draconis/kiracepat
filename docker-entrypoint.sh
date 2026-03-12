#!/bin/bash
set -e

# Fix permissions for mounted volume
chown -R www-data:www-data /var/www/html/tmp /var/www/html/logs 2>/dev/null || true
chmod -R 777 /var/www/html/tmp /var/www/html/logs 2>/dev/null || true

# Make sure config directory is writable for migrations
chmod -R 775 /var/www/html/config 2>/dev/null || true

# Execute the main command
exec "$@"
