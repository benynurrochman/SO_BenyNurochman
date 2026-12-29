#!/bin/bash
set -euo pipefail
umask 077
DIR=/var/backups/db
mkdir -p "$DIR"
mariadb-dump --single-transaction db_projek_uts | gzip > "$DIR/db_$(date +%F_%H%M).sql.gz"
find "$DIR" -name '*.sql.gz' -mtime +7 -delete
