#!/bin/zsh
set -eu
cd "$(dirname "$0")"
export PATH="/opt/homebrew/bin:/usr/local/bin:$PATH"
if [ ! -f vendor/autoload.php ]; then
  composer install --no-interaction
fi
php bin/preparar.php
echo "Visita http://127.0.0.1:8094/ en el navegador. Detén el servidor con Control+C."
php spark serve --host 127.0.0.1 --port 8094
