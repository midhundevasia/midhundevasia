#!/bin/sh
# Runs the whole suite on PHP 8.0 to 8.6 using the official Docker images.
cd "$(dirname "$0")"
for v in ${VERSIONS:-8.0 8.1 8.2 8.3 8.4 8.5 8.6}; do
  docker run --rm -e SAVE="${SAVE:-}" -v "$PWD":/v -w /v php:$v-cli php /v/run.php
done
