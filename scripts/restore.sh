#!/usr/bin/env bash
set -euo pipefail
COMPOSE="${COMPOSE:-podman compose}"
SRC_DIR="${1:?Usage: ./scripts/restore.sh <backup_dir>}"
source .env 2>/dev/null || true
$COMPOSE exec -T db mysql -u"${DB_USER:-photo_user}" -p"${DB_PASS:-demo_pass_2026}" "${DB_NAME:-photo_portfolio}" < "$SRC_DIR/db.sql"
$COMPOSE exec -T web tar -xzf - -C /var/www/html < "$SRC_DIR/uploads.tar.gz"
echo "Restore completed from: $SRC_DIR"
