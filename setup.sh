#!/usr/bin/env bash
# Arranca WordPress y, la primera vez, lo instala con el contenido de ejemplo.
set -euo pipefail
cd "$(dirname "$0")"

if [ ! -f .env ]; then
  (umask 077; printf 'DB_PASSWORD=%s\nADMIN_USER=admin\nADMIN_PASSWORD=%s\n' "$(openssl rand -hex 16)" "$(openssl rand -hex 10)" > .env)
fi

docker compose up -d --wait

docker compose run --rm -T cli sh -eu -c '
  i=0
  until [ -f wp-config.php ]; do i=$((i+1)); [ $i -lt 60 ] || { echo "WordPress no arrancó" >&2; exit 1; }; sleep 1; done
  if ! wp core is-installed; then
    wp core install --url=http://localhost:8080 --title=FORMA --admin_user="$ADMIN_USER" \
      --admin_password="$ADMIN_PASSWORD" --admin_email=admin@example.com --skip-email
    wp option update blogdescription "Estudio Creativo"
    wp language core install es_ES --activate
    wp theme activate forma
    wp rewrite structure "/%postname%/"
  fi
  wp eval-file -
  wp rewrite flush
' < seed.php

echo
echo "Web:   http://localhost:8080"
echo "Panel: http://localhost:8080/wp-admin (usuario y contraseña en .env)"
