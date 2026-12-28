#!/usr/bin/env bash
set -euo pipefail

# ==============================================================================
# Script de optimización post-despliegue en Hostinger — CitaYa (rama prod)
#
# Ubicación prevista: raíz del proyecto en producción
#   /home/u610731444/domains/citaya.miafoma.com/public_html/optimize-prod.sh
#
# Pensado para ejecutarse DESPUÉS del despliegue automático de Git en Hostinger
# (que ya clona la rama `prod`, preserva `.env` y ejecuta `composer install`
# sin `--no-dev`).
#
# Qué hace:
#   1. Verifica `.env`, `artisan`, PHP 8.5 y Composer por ruta absoluta
#      (sin depender de los alias de `~/.bashrc`).
#   2. Limpia cachés compiladas de `bootstrap/cache/*.php` y ejecuta
#      `composer install --no-dev --optimize-autoloader` (elimina paquetes dev).
#   3. Verifica `.htaccess` y `public/build/manifest.json`, y asegura permisos
#      en `storage/` y `bootstrap/cache/`.
#   4. Ejecuta `storage:link` (si procede), `optimize:clear` y `optimize`.
#
# Qué NO hace:
#   - NO borra archivos del proyecto ni modifica `.env`.
#   - NO ejecuta `key:generate` ni migraciones (`migrate`).
# ==============================================================================

PHP_BIN="/opt/alt/php85/usr/bin/php"
COMPOSER_BIN="/usr/local/bin/composer"

main() {
    local app_dir

    app_dir="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
    cd "$app_dir"

    if [[ ! -f "$app_dir/artisan" ]]; then
        echo "ERROR: No se encuentra '$app_dir/artisan'. ¿Está el script en la raíz de Laravel?" >&2
        exit 1
    fi

    if [[ ! -f "$app_dir/.env" ]]; then
        echo "ERROR: No se encuentra '$app_dir/.env'." >&2
        exit 1
    fi

    if [[ ! -x "$PHP_BIN" ]]; then
        echo "ERROR: No se encuentra el binario ejecutable de PHP en '$PHP_BIN'." >&2
        exit 1
    fi

    if [[ ! -f "$COMPOSER_BIN" ]]; then
        COMPOSER_BIN="$(command -v composer || true)"
    fi

    if [[ -z "$COMPOSER_BIN" || ! -f "$COMPOSER_BIN" ]]; then
        echo "ERROR: No se encuentra Composer (probado /usr/local/bin/composer y PATH)." >&2
        exit 1
    fi

    echo "==> Proyecto: $app_dir"
    echo "==> PHP:      $("$PHP_BIN" -r 'echo PHP_VERSION;')"
    echo "==> Composer: $COMPOSER_BIN"
    echo
    echo "Este script ejecutará las optimizaciones de producción en '$app_dir':"
    echo "  - Limpia bootstrap/cache/*.php y asegura permisos en storage/ y bootstrap/cache/"
    echo "  - Ejecuta composer install --no-dev --optimize-autoloader (elimina paquetes dev)"
    echo "  - Ejecuta storage:link, optimize:clear y optimize"
    echo "  - NO borra el proyecto, NO toca .env, NO ejecuta migrate ni key:generate"
    echo
    local confirm
    read -r -p "¿Deseas continuar? Escribe 'yes' para confirmar: " confirm
    if [[ "$confirm" != "yes" ]]; then
        echo "Cancelado por el usuario. No se ha realizado ningún cambio."
        exit 0
    fi

    echo "==> [1/4] Limpiando cachés de bootstrap y asegurando permisos..."
    mkdir -p \
        "$app_dir/storage/app/public" \
        "$app_dir/storage/framework/cache/data" \
        "$app_dir/storage/framework/sessions" \
        "$app_dir/storage/framework/views" \
        "$app_dir/storage/logs" \
        "$app_dir/bootstrap/cache"
    rm -f "$app_dir"/bootstrap/cache/*.php
    chmod -R 775 "$app_dir/storage" "$app_dir/bootstrap/cache"

    echo "==> [2/4] Reinstalando dependencias solo de producción (--no-dev)..."
    "$PHP_BIN" "$COMPOSER_BIN" install --no-dev --optimize-autoloader --no-interaction

    echo "==> [3/4] Comprobando archivos críticos (.htaccess y public/build)..."
    if [[ ! -f "$app_dir/.htaccess" ]]; then
        echo "AVISO: No se encuentra '$app_dir/.htaccess'." >&2
    fi
    if [[ ! -f "$app_dir/public/build/manifest.json" ]]; then
        echo "AVISO: No se encuentra 'public/build/manifest.json'. Revisa que public/build esté en la rama prod." >&2
    fi

    echo "==> [4/4] Ejecutando storage:link, optimize:clear y optimize..."
    "$PHP_BIN" "$app_dir/artisan" storage:link || echo "AVISO: No se pudo crear storage:link (puede que ya exista o symlink() esté deshabilitado)." >&2
    "$PHP_BIN" "$app_dir/artisan" optimize:clear
    "$PHP_BIN" "$app_dir/artisan" optimize

    echo "==> Optimización completada (sin borrar archivos, sin migraciones ni key:generate)."
}

main "$@"
exit $?
