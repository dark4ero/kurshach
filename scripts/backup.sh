#!/usr/bin/env bash
set -euo pipefail
COMPOSE="${COMPOSE:-podman compose}"
STAMP=$(date +%Y%m%d_%H%M%S)
OUT_DIR="${1:-./backups}/backup_$STAMP"
mkdir -p "$OUT_DIR"
source .env 2>/dev/null || true
$COMPOSE exec -T db mysqldump -u"${DB_USER:-photo_user}" -p"${DB_PASS:-demo_pass_2026}" "${DB_NAME:-photo_portfolio}" > "$OUT_DIR/db.sql"
$COMPOSE exec -T web tar -czf - -C /var/www/html uploads > "$OUT_DIR/uploads.tar.gz"
echo "Backup created: $OUT_DIR"
