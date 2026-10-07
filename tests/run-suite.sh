#!/bin/sh
set -e
cd "$(dirname "$0")/.."
PHP_BIN="${PHP_BIN:-php7.1}"
if ! command -v "$PHP_BIN" >/dev/null 2>&1; then
  PHP_BIN=php
fi

PHPUNIT_PHAR="phpunit-4.8.phar"
PHPUNIT_URL="https://phar.phpunit.de/phpunit-4.8.phar"
PHPUNIT_SHA256="ab8bc3017a64cf75a2112f5e089a1d5b0c4cc2116556d60c1af5e3f584e85c5e"

if [ ! -f "$PHPUNIT_PHAR" ]; then
  tmp_phar=$(mktemp)
  curl -fsSL -o "$tmp_phar" "$PHPUNIT_URL"
  actual_sha256=$(sha256sum "$tmp_phar" | awk '{print $1}')
  if [ "$actual_sha256" != "$PHPUNIT_SHA256" ]; then
    rm -f "$tmp_phar"
    echo "PHPUnit PHAR checksum mismatch: expected ${PHPUNIT_SHA256}, got ${actual_sha256}" >&2
    exit 1
  fi
  mv "$tmp_phar" "$PHPUNIT_PHAR"
fi

actual_sha256=$(sha256sum "$PHPUNIT_PHAR" | awk '{print $1}')
if [ "$actual_sha256" != "$PHPUNIT_SHA256" ]; then
  echo "PHPUnit PHAR checksum mismatch: expected ${PHPUNIT_SHA256}, got ${actual_sha256}" >&2
  exit 1
fi

exec "$PHP_BIN" "$PHPUNIT_PHAR" -c phpunit.xml.dist "$@"
