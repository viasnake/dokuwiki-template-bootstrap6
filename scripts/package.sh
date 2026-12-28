#!/usr/bin/env bash
set -euo pipefail

ROOT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
OUT_ZIP="${1:-${ROOT_DIR}/dokuwiki-template-bootstrap6.zip}"

if [[ ! -f "${ROOT_DIR}/assets/dist/bootstrap6.css" || ! -f "${ROOT_DIR}/assets/dist/bootstrap6.bundle.js" ]]; then
  echo "Error: Built assets missing in assets/dist/. Run 'npm run build' first." >&2
  exit 1
fi

STAGE_DIR="$(mktemp -d)"
trap 'rm -rf "${STAGE_DIR}"' EXIT

DEST="${STAGE_DIR}/bootstrap6"
mkdir -p "${DEST}/assets" "${DEST}/src"

for item in LICENSE README.md template.info.txt style.ini main.php mediamanager.php detail.php tpl_functions.php conf css lang tpl; do
  cp -R "${ROOT_DIR}/${item}" "${DEST}/${item}"
done
cp -R "${ROOT_DIR}/assets/dist" "${DEST}/assets/dist"
cp -R "${ROOT_DIR}/assets/icons" "${DEST}/assets/icons"
cp -R "${ROOT_DIR}/src/php" "${DEST}/src/php"

rm -f "${OUT_ZIP}"
(
  cd "${STAGE_DIR}"
  if command -v zip >/dev/null 2>&1; then
    zip -qr "${OUT_ZIP}" bootstrap6
  else
    python3 -m zipfile -c "${OUT_ZIP}" bootstrap6
  fi
)
echo "Packaged ${OUT_ZIP}"
