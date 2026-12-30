#!/usr/bin/env bash
# Recompila assets/main.css. Solo hace falta si cambias clases en las plantillas.
set -euo pipefail
cd "$(dirname "$0")"
docker run --rm -v "$PWD/theme/forma:/src" -e OUT_UID="$(id -u):$(id -g)" node:20-alpine sh -euc '
  mkdir /b && cd /b
  npm i --silent --no-fund --no-audit tailwindcss@3.4.17 @tailwindcss/forms@0.5.10 @tailwindcss/container-queries@0.1.1
  cp -r /src/. . 
  npx tailwindcss -i input.css -o /src/assets/main.css --minify
  chown "$OUT_UID" /src/assets/main.css'
