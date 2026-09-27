#!/usr/bin/env bash
#
# clonar_sitio.sh — Duplica el proyecto base urban-drive-garage-sl a una nueva
# carpeta hermana REUTILIZANDO el backend (controladores, modelos, migraciones,
# auth, admin) y SIN reconstruir vendor ni node_modules (hardlinks locales).
#
# Producción NO depende de hardlinks: el Dockerfile de cada sitio hace
# `composer install` + `npm run build` por su cuenta (independiente de esto).
#
# Uso:
#   ./clonar_sitio.sh <nombre-destino> [--migrate]
#
# Ejemplos:
#   ./clonar_sitio.sh common-space-fitters
#   ./clonar_sitio.sh wowee --migrate
#
set -euo pipefail

BASE="/home/sneiker1/urban-drive-garage-sl"
PARENT="/home/sneiker1"

if [[ $# -lt 1 ]]; then
    echo "ERROR: faltan argumentos. Uso: $0 <nombre-destino> [--migrate]" >&2
    exit 1
fi

SITE="$1"
ENABLE_MIGRATE=0
if [[ "${2:-}" == "--migrate" ]]; then
    ENABLE_MIGRATE=1
fi

DEST="${PARENT}/${SITE}"

if [[ ! -d "$BASE" ]]; then
    echo "ERROR: no existe el proyecto base en $BASE" >&2
    exit 1
fi

if [[ -e "$DEST" ]]; then
    echo "ERROR: el destino ya existe: $DEST" >&2
    exit 1
fi

echo "==> Creando $DEST"
mkdir -p "$DEST"

echo "==> Copiando código (sin .git, vendor, node_modules, storage en runtime, build)..."
# rsync debe existir en WSL2/macOS/Linux. Copia árbol completo salvo lo excluido.
rsync -a \
    --exclude='.git' \
    --exclude='vendor' \
    --exclude='node_modules' \
    --exclude='.env' \
    --exclude='public/build' \
    --exclude='public/hot' \
    --exclude='public/storage' \
    --exclude='storage/framework/cache/*' \
    --exclude='storage/framework/sessions/*' \
    --exclude='storage/framework/testing/*' \
    --exclude='storage/framework/views/*' \
    --exclude='storage/logs/*' \
    --exclude='storage/app/public/*' \
    --exclude='PAGINAS_ADICIONALES.md' \
    "$BASE"/ "$DEST"/

echo "==> Hardlinks de dependencias (local, instantáneo, sin duplicar disco):"
echo "    - vendor/ ($(du -sh "$BASE/vendor" 2>/dev/null | cut -f1))"
ln "$BASE"/vendor/. "$DEST/vendor" 2>/dev/null || cp -al "$BASE/vendor" "$DEST/vendor"
echo "    - node_modules/ ($(du -sh "$BASE/node_modules" 2>/dev/null | cut -f1))"
ln "$BASE"/node_modules/. "$DEST/node_modules" 2>/dev/null || cp -al "$BASE/node_modules" "$DEST/node_modules"

echo "==> Generando .env"
cp "$DEST/.env.example" "$DEST/.env"

# DB_DATABASE único por sitio para no pisar BD locales de Sail al migrar juntos.
RAND_SUFFIX=$(( ${RANDOM} % 9000 + 1000 ))
sed -i -E "s|^DB_DATABASE=.*|DB_DATABASE=${SITE//-/_}_${RAND_SUFFIX}|" "$DEST/.env"

echo "==> APP_KEY"
if command -v php >/dev/null 2>&1; then
    (cd "$DEST" && php artisan key:generate --force) 2>/dev/null \
        || echo "    (aviso: php no está en host; key:generate se hará al primer arranque con Sail)"
else
    echo "    (php no está en el host; la key se generará con: ./vendor/bin/sail artisan key:generate)"
fi

echo "==> storage:link"
(cd "$DEST" && rm -f public/storage && ln -s ../storage/app/public public/storage)

if [[ "$ENABLE_MIGRATE" == "1" ]]; then
    echo "==> Levantando Sail (primer arranque) + migraciones + seed..."
    (cd "$DEST" && ./vendor/bin/sail up -d)
    (cd "$DEST" && ./vendor/bin/sail artisan key:generate --force)
    (cd "$DEST" && ./vendor/bin/sail artisan storage:link)
    (cd "$DEST" && ./vendor/bin/sail artisan migrate --seed --force)
    echo "==> SITIO LISTO: $DEST"
    echo "    Acceso local:   http://localhost"
    echo "    Admin seed:     admin@constructora.com / password"
else
    echo "==> SITIO CREADO (sin migrar). Para terminar la instalación:"
    echo "    cd $DEST"
    echo "    ./vendor/bin/sail up -d"
    echo "    ./vendor/bin/sail artisan migrate --seed"
    echo "    ./vendor/bin/sail npm run dev   # (o npm run build + cachés para producción)"
fi

echo "==> Done."