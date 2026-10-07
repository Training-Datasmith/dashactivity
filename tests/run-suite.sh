#!/bin/sh
set -e
cd "$(dirname "$0")/.."
PHP_BIN="${PHP_BIN:-php7.1}"
if ! command -v "$PHP_BIN" >/dev/null 2>&1; then
  PHP_BIN=php
fi
if [ ! -f phpunit-4.8.phar ]; then
  curl -sSL -o phpunit-4.8.phar https://phar.phpunit.de/phpunit-4.8.phar
fi
exec "$PHP_BIN" phpunit-4.8.phar -c phpunit.xml.dist "$@"
