#!/bin/bash

# Quick start script - runs Laravel with PHP built-in server
# This is useful for testing while Herd is being configured

PORT=${PORT:-8000}

# Find a free port starting at 8000
while lsof -iTCP:$PORT -sTCP:LISTEN >/dev/null 2>&1; do
  echo "⚠️  Port $PORT is busy, trying next..."
  PORT=$((PORT + 1))
done

echo "🚀 Starting Laravel development server..."
echo ""
echo "📍 Your site will be available at:"
echo "   http://127.0.0.1:${PORT}"
echo ""
echo "Press Ctrl+C to stop the server"
echo ""

cd "$(dirname "$0")"
# Silence PHP 8.4 deprecation spam in the built-in server output
PHP_OPTS="-d error_reporting=E_ALL\\&~E_DEPRECATED\\&~E_USER_DEPRECATED -d display_errors=0"

php $PHP_OPTS -S 127.0.0.1:"$PORT" -t public
