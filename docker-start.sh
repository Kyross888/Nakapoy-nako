#!/bin/bash
set -e

PORT="${PORT:-8080}"

# Configure Apache to listen on the Railway-provided port
echo "Listen ${PORT}" > /etc/apache2/ports.conf

# Disable conflicting MPM modules (to avoid warnings)
a2dismod mpm_event mpm_worker 2>/dev/null || true

# Run database initialisation (only creates tables if they don't exist)
echo "Running database setup..."
php /var/www/html/init_db.php

echo "Starting Apache on port ${PORT}..."
exec apache2-foreground