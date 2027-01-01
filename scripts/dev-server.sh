#!/usr/bin/env bash
set -euo pipefail

ROOT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
if [[ -z "${DOKUWIKI_SRC:-}" ]]; then
  for candidate in "${ROOT_DIR}/../dokuwiki" "${ROOT_DIR}/../../dokuwiki/dokuwiki"; do
    if [[ -d "${candidate}/inc" ]]; then
      DOKUWIKI_SRC="$(cd "${candidate}" && pwd)"
      break
    fi
  done
fi

if [[ -z "${DOKUWIKI_SRC:-}" || ! -d "${DOKUWIKI_SRC}/inc" ]]; then
  echo "Error: Set DOKUWIKI_SRC=/path/to/dokuwiki" >&2
  exit 1
fi

DEV_DIR="${ROOT_DIR}/.dev-wiki"
PORT="${PORT:-8088}"

rm -rf "${DEV_DIR}/conf" "${DEV_DIR}/lib/exe"
mkdir -p "${DEV_DIR}"/{conf,data/{pages/guide,meta,cache,locks,index,attic,media/wiki,media_attic,media_meta,tmp,log},lib/{exe,tpl}}

cp "${DOKUWIKI_SRC}"/{doku.php,feed.php,index.php} "${DEV_DIR}/"
cp "${DOKUWIKI_SRC}"/lib/exe/*.php "${DEV_DIR}/lib/exe/"
cp "${DOKUWIKI_SRC}"/conf/*.php "${DOKUWIKI_SRC}"/conf/*.conf "${DEV_DIR}/conf/"

for item in inc vendor; do ln -sfn "${DOKUWIKI_SRC}/${item}" "${DEV_DIR}/${item}"; done
for item in images scripts styles plugins; do ln -sfn "${DOKUWIKI_SRC}/lib/${item}" "${DEV_DIR}/lib/${item}"; done
ln -sfn "${DOKUWIKI_SRC}/lib/tpl/dokuwiki" "${DEV_DIR}/lib/tpl/dokuwiki"
ln -sfn "${ROOT_DIR}" "${DEV_DIR}/lib/tpl/bootstrap6"

cat > "${DEV_DIR}/conf/local.php" <<'PHP'
<?php
$conf['title'] = 'Bootstrap 6 Demo Wiki';
$conf['tagline'] = 'DokuWiki Template powered by Bootstrap 6';
$conf['template'] = 'bootstrap6';
$conf['license'] = 'cc-by-nc-sa';
$conf['youarehere'] = 1;
$conf['useheading'] = '1';
$conf['tocminheads'] = 2;
$conf['useacl'] = 1;
$conf['superuser'] = '@admin';
PHP

cat > "${DEV_DIR}/conf/local.protected.php" <<'PHP'
<?php
// Dev-only query overrides for automated matrix testing (wrapped in IIFE so ConfigParser ignores it).
if (!empty($_GET)) {
    (static function (array &$target): void {
        $map = [
            '_bs6_preset'   => ['stylePreset', ['modern', 'minimal', 'editorial', 'flatly', 'classic']],
            '_bs6_accent'   => ['accentColor', ['indigo', 'blue', 'teal', 'emerald', 'violet', 'amber', 'rose', 'slate']],
            '_bs6_mode'     => ['defaultColorMode', ['auto', 'light', 'dark']],
            '_bs6_radius'   => ['borderRadius', ['sharp', 'default', 'rounded', 'pill']],
            '_bs6_font'     => ['fontFamily', ['sans', 'system', 'serif', 'mono']],
            '_bs6_size'     => ['fontSize', ['compact', 'default', 'comfortable']],
            '_bs6_logomode' => ['brandLogoMode', ['wiki', 'image', 'icon', 'none']],
            '_bs6_logoicon' => ['brandLogoIcon', ['book', 'journal-text', 'house', 'compass', 'globe', 'layers', 'code-slash', 'terminal', 'shield-check', 'bookmark', 'star', 'gear']],
            '_bs6_navpos'   => ['navbarPosition', ['sticky', 'fixed', 'static']],
            '_bs6_navbar'   => ['navbarStyle', ['surface', 'dark', 'accent', 'transparent']],
            '_bs6_navglass' => ['navbarTranslucent', ['0', '1']],
            '_bs6_search'   => ['searchStyle', ['dialog', 'inline', 'none']],
            '_bs6_width'    => ['containerWidth', ['standard', 'wide', 'fluid']],
            '_bs6_surface'  => ['contentSurface', ['clean', 'card', 'bordered']],
            '_bs6_reading'  => ['readingWidth', ['optimal', 'wide', 'full']],
            '_bs6_tblwidth' => ['tableWidth', ['full', 'auto']],
            '_bs6_sbpos'    => ['sidebarPosition', ['left', 'right', 'both', 'none']],
            '_bs6_sbstyle'  => ['sidebarStyle', ['rail', 'minimal', 'card']],
            '_bs6_sbcol'    => ['sidebarCollapsible', ['0', '1']],
            '_bs6_toc'      => ['tocLayout', ['aside', 'inline', 'none']],
            '_bs6_toccol'   => ['tocCollapsible', ['0', '1']],
            '_bs6_navedit'  => ['showNavbarEditAction', ['0', '1']],
            '_bs6_addnp'    => ['showAddNewPage', ['always', 'logged', 'never']],
            '_bs6_tools'     => ['pageToolsStyle', ['compact', 'toolbar', 'none']],
            '_bs6_showtools' => ['showPageTools', ['always', 'logged', 'never']],
            '_bs6_footer'    => ['footerLayout', ['detailed', 'minimal', 'none']],
        ];
        foreach ($map as $p => [$k, $allowed]) {
            if (isset($_GET[$p]) && in_array((string) $_GET[$p], $allowed, true)) {
                $target['tpl']['bootstrap6'][$k] = in_array($k, ['navbarTranslucent', 'sidebarCollapsible', 'tocCollapsible', 'showNavbarEditAction'], true) ? (int) $_GET[$p] : (string) $_GET[$p];
            }
        }
        foreach (['_bs6_custom_accent' => 'customAccentColor', '_bs6_logoimg' => 'brandLogoImage'] as $p => $k) {
            if (isset($_GET[$p]) && is_string($_GET[$p])) $target['tpl']['bootstrap6'][$k] = $_GET[$p];
        }
    })($conf);
}
PHP

printf "* @ALL 8\n" > "${DEV_DIR}/conf/acl.auth.php"
printf 'admin:$2y$12$2ARAgYq2jkeycyvDE8ZbZOEOhmTIhRCNbGE7JnQmuZzq9SbUlG1bC:Admin:admin@example.local:admin,user\n' > "${DEV_DIR}/conf/users.auth.php"
printf '<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32"><rect width="32" height="32" rx="8" fill="#4f46e5"/></svg>\n' > "${DEV_DIR}/data/media/wiki/test-logo.svg"

[[ -f "${DEV_DIR}/data/pages/navbar.txt" ]] || printf "  * [[start|Home]]\n  * Guide\n    * [[guide:components|Components]]\n" > "${DEV_DIR}/data/pages/navbar.txt"
[[ -f "${DEV_DIR}/data/pages/sidebar.txt" ]] || printf "  * [[start|Home]]\n  * [[guide:components|Components]]\n" > "${DEV_DIR}/data/pages/sidebar.txt"
[[ -f "${DEV_DIR}/data/pages/rightsidebar.txt" ]] || printf "  * [[start|Overview]]\n" > "${DEV_DIR}/data/pages/rightsidebar.txt"
[[ -f "${DEV_DIR}/data/pages/start.txt" ]] || printf "====== Welcome ======\nBootstrap 6 Template demo.\n===== Overview =====\nSample section.\n===== Details =====\nAnother section.\n" > "${DEV_DIR}/data/pages/start.txt"
[[ -f "${DEV_DIR}/data/pages/guide/components.txt" ]] || printf "====== Components ======\nSample page.\n" > "${DEV_DIR}/data/pages/guide/components.txt"

echo "Starting DokuWiki dev server at http://127.0.0.1:${PORT}/"
exec php -S "127.0.0.1:${PORT}" -t "${DEV_DIR}"
