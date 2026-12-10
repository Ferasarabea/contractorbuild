#!/usr/bin/env bash
set -euo pipefail

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
PORT="${CB_EXPORT_SITE_PORT:-8098}"
LOG="$(mktemp)"
URLS="$(mktemp)"

cleanup() {
	if [[ -n "${SERVER_PID:-}" ]]; then kill "${SERVER_PID}" 2>/dev/null || true; fi
	rm -f "${LOG}" "${URLS}"
}
trap cleanup EXIT

php -r '
define("ABSPATH", getcwd() . "/");
function add_action() {}
function esc_html($v){return htmlspecialchars($v, ENT_QUOTES, "UTF-8");}
function esc_url($v){return $v;}
function home_url($v="/"){return $v;}
require "wp-content/plugins/contractor-build-growth/includes/content-library.php";
require "wp-content/plugins/contractor-build-growth/includes/setup.php";
echo "/\n/services/\n/industries/\n";
foreach (array_keys(cbg_service_library()) as $slug) echo "/services/$slug/\n";
foreach (array_keys(cbg_industry_library()) as $slug) echo "/industries/$slug/\n";
foreach (array_keys(cbg_core_page_library()) as $slug) if ($slug !== "home") echo "/$slug/\n";
' > "${URLS}"

CB_PREVIEW_HOST=127.0.0.1 CB_PREVIEW_PORT="${PORT}" "${ROOT}/scripts/start-preview.sh" >"${LOG}" 2>&1 &
SERVER_PID=$!
for _ in {1..40}; do curl -fsS "http://127.0.0.1:${PORT}/" >/dev/null 2>&1 && break; sleep 0.1; done

while IFS= read -r url; do
	[[ -n "${url}" ]] || continue
	if [[ "${url}" == "/" ]]; then destination="${ROOT}/index.html"; else destination="${ROOT}${url}index.html"; fi
	mkdir -p "$(dirname "${destination}")"
	curl -fsS "http://127.0.0.1:${PORT}${url}" -o "${destination}"
	python3 "${ROOT}/scripts/rewrite-static-links.py" "${destination}" "${url}"
	python3 "${ROOT}/scripts/seo-postprocess.py" "${destination}" "${url}"
	python3 "${ROOT}/scripts/google-search-favicon.py" "${destination}" "${url}"
	python3 "${ROOT}/scripts/analytics-postprocess.py" "${destination}"
done < "${URLS}"

python3 - "${ROOT}" "${URLS}" <<'PY'
from pathlib import Path
import sys
root, source = Path(sys.argv[1]), Path(sys.argv[2])
urls = [line.strip() for line in source.read_text().splitlines() if line.strip()]
base = 'https://contractor-build.com'
body = '\n'.join(f'  <url><loc>{base}{url}</loc></url>' for url in urls)
(root / 'wp-sitemap.xml').write_text('<?xml version="1.0" encoding="UTF-8"?>\n<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">\n' + body + '\n</urlset>\n')
PY

python3 "${ROOT}/scripts/audit-site.py" "${ROOT}" "${URLS}" "${ROOT}/docs/URL-INVENTORY.csv"
python3 "${ROOT}/scripts/verify-seo.py" "${ROOT}" "${URLS}"
python3 "${ROOT}/scripts/verify-industry-services.py"
echo "Exported $(wc -l < "${URLS}" | tr -d ' ') public pages and docs/URL-INVENTORY.csv"
