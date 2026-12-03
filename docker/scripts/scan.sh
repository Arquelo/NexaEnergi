#!/usr/bin/env bash
# Vulnerability scanning de imágenes propias (Trivy)
set -euo pipefail

FAIL_ON="${1:-CRITICAL}"
SEVERITY="${2:-CRITICAL,HIGH,MEDIUM}"

IMAGES=(
  "nexaenergi-orchestrator:local"
  "nexaenergi-web:local"
  "nexaenergi-tools:local"
  "nexaenergi-api-mocks:local"
  "nexaenergi-logging:local"
)

if ! command -v trivy >/dev/null 2>&1; then
  echo "Trivy no está instalado. Ver: https://aquasecurity.github.io/trivy/"
  exit 1
fi

SCRIPT_DIR="$(cd "$(dirname "$0")" && pwd)"
REPORT_DIR="${SCRIPT_DIR}/../../storage/docker-scan"
mkdir -p "$REPORT_DIR"
FAILED=0

for img in "${IMAGES[@]}"; do
  echo ""
  echo "=== Scanning ${img} ==="
  if ! docker image inspect "$img" >/dev/null 2>&1; then
    echo "Imagen no encontrada: ${img} (docker compose build primero)"
    continue
  fi
  safe="$(echo "$img" | tr '/:' '__')"
  trivy image --severity "$SEVERITY" --format table --output "${REPORT_DIR}/${safe}.txt" "$img"
  trivy image --severity "$SEVERITY" --format json --output "${REPORT_DIR}/${safe}.json" "$img"
  if ! trivy image --severity "$FAIL_ON" --exit-code 1 --quiet "$img"; then
    echo "FAIL: ${img} tiene vulnerabilidades >= ${FAIL_ON}"
    FAILED=1
  else
    echo "OK: ${img}"
  fi
done

echo "Reportes en: ${REPORT_DIR}"
exit "$FAILED"
