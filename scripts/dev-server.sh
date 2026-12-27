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
DOKUWIKI_SRC="${DOKUWIKI_SRC:-}"
DEV_DIR="${ROOT_DIR}/.dev-wiki"
PORT="${PORT:-8088}"
PRESET="${BS6_PRESET:-modern}"
ACCENT="${BS6_ACCENT:-indigo}"
SURFACE="${BS6_SURFACE:-clean}"
NAVBAR_STYLE="${BS6_NAVBAR:-surface}"
SEARCH_STYLE="${BS6_SEARCH:-dialog}"

if [[ ! -d "${DOKUWIKI_SRC}/inc" ]]; then
  echo "Error: DokuWiki source directory not found at ${DOKUWIKI_SRC}" >&2
  echo "Set DOKUWIKI_SRC=/path/to/dokuwiki and re-run." >&2
  exit 1
fi

mkdir -p "${DEV_DIR}"/{conf,data/{pages,meta,cache,locks,index,attic,media,media_attic,media_meta,tmp,log},lib/{exe,tpl}}

# Copy top-level and lib/exe entrypoints so PHP's __DIR__ resolves DOKU_INC to .dev-wiki
for item in doku.php feed.php index.php; do
  rm -f "${DEV_DIR}/${item}"
  cp "${DOKUWIKI_SRC}/${item}" "${DEV_DIR}/${item}"
done
rm -rf "${DEV_DIR}/lib/exe"
mkdir -p "${DEV_DIR}/lib/exe"
cp "${DOKUWIKI_SRC}"/lib/exe/*.php "${DEV_DIR}/lib/exe/"

# Symlink read-only DokuWiki core directories
for item in inc vendor; do
  ln -sfn "${DOKUWIKI_SRC}/${item}" "${DEV_DIR}/${item}"
done

for item in images scripts styles plugins; do
  ln -sfn "${DOKUWIKI_SRC}/lib/${item}" "${DEV_DIR}/lib/${item}"
done

ln -sfn "${DOKUWIKI_SRC}/lib/tpl/dokuwiki" "${DEV_DIR}/lib/tpl/dokuwiki"
ln -sfn "${ROOT_DIR}" "${DEV_DIR}/lib/tpl/bootstrap6"

# Copy baseline conf files (never overwriting local.php if customized, unless regenerated)
for f in "${DOKUWIKI_SRC}"/conf/*.php "${DOKUWIKI_SRC}"/conf/*.conf; do
  base="$(basename "$f")"
  if [[ "$base" != "local.php" && ! -e "${DEV_DIR}/conf/${base}" ]]; then
    ln -sfn "$f" "${DEV_DIR}/conf/${base}"
  fi
done

cat > "${DEV_DIR}/conf/local.php" <<PHP
<?php
\$conf['title'] = 'Bootstrap 6 Demo Wiki';
\$conf['tagline'] = 'Modern DokuWiki Template powered by Bootstrap 6';
\$conf['lang'] = 'ja';
\$conf['template'] = 'bootstrap6';
\$conf['license'] = 'cc-by-nc-sa';
\$conf['youarehere'] = 1;
\$conf['breadcrumbs'] = 0;
\$conf['useheading'] = '1';
\$conf['tocminheads'] = 2;
\$conf['useacl'] = 1;
\$conf['superuser'] = '@admin';
\$conf['tpl']['bootstrap6']['stylePreset'] = '${PRESET}';
\$conf['tpl']['bootstrap6']['accentColor'] = '${ACCENT}';
\$conf['tpl']['bootstrap6']['contentSurface'] = '${SURFACE}';
\$conf['tpl']['bootstrap6']['navbarStyle'] = '${NAVBAR_STYLE}';
\$conf['tpl']['bootstrap6']['searchStyle'] = '${SEARCH_STYLE}';
PHP

cat > "${DEV_DIR}/conf/local.protected.php" <<'PHP'
<?php
// Dev-only allowlisted preview query overrides for design-pattern matrix QA.
// Uses a local reference inside an IIFE so DokuWiki's ConfigParser never treats any setting as protected.
// Never shipped as part of the production template!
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
            '_bs6_sbpos'    => ['sidebarPosition', ['left', 'right', 'both', 'none']],
            '_bs6_sbstyle'  => ['sidebarStyle', ['rail', 'minimal', 'card']],
            '_bs6_toc'      => ['tocLayout', ['aside', 'inline', 'none']],
            '_bs6_tools'    => ['pageToolsStyle', ['compact', 'toolbar', 'none']],
            '_bs6_footer'   => ['footerLayout', ['detailed', 'minimal', 'none']],
        ];
        foreach ($map as $param => [$key, $allowed]) {
            if (isset($_GET[$param]) && in_array((string) $_GET[$param], $allowed, true)) {
                $target['tpl']['bootstrap6'][$key] = in_array($key, ['navbarTranslucent'], true)
                    ? (int) $_GET[$param]
                    : (string) $_GET[$param];
            }
        }
        $customKey = 'customAccentColor';
        if (isset($_GET['_bs6_custom_accent']) && is_string($_GET['_bs6_custom_accent'])) {
            $target['tpl']['bootstrap6'][$customKey] = $_GET['_bs6_custom_accent'];
        }
        $logoKey = 'brandLogoImage';
        if (isset($_GET['_bs6_logoimg']) && is_string($_GET['_bs6_logoimg'])) {
            $target['tpl']['bootstrap6'][$logoKey] = $_GET['_bs6_logoimg'];
        }
    })($conf);
}
PHP

cat > "${DEV_DIR}/data/pages/navbar.txt" <<'WIKI'
  * [[guide:getting-started|ガイド]]
  * [[guide:components|コンポーネント]]
  * [[guide:typography|タイポグラフィ]]
WIKI

cat > "${DEV_DIR}/conf/acl.auth.php" <<'ACL'
# acl.auth.php
*               @ALL          8
ACL

cat > "${DEV_DIR}/conf/users.auth.php" <<'USERS'
# users.auth.php
# Local dev admin account (user: admin / pass: admin)
admin:$2y$12$2ARAgYq2jkeycyvDE8ZbZOEOhmTIhRCNbGE7JnQmuZzq9SbUlG1bC:Administrator:admin@example.local:admin,user
USERS

# Create rich sample wiki pages if not present
cat > "${DEV_DIR}/data/pages/sidebar.txt" <<'WIKI'
  * [[start|ホーム]]

----

便利情報

  * [[guide:getting-started|はじめに]]
  * [[guide:components|コンポーネント確認]]
  * [[guide:typography|タイポグラフィ＆表]]

----

リファレンス

  * [[https://getbootstrap.com/docs/6.0/|Bootstrap 6 Docs]]
  * [[https://www.dokuwiki.org/|DokuWiki]]
WIKI

cat > "${DEV_DIR}/data/pages/rightsidebar.txt" <<'WIKI'
クイックリンク

  * [[start|ホーム]]
  * [[guide:getting-started|はじめに]]
  * [[guide:components|コンポーネント]]

----

ステータス

  * Bootstrap 6.0 Alpha 2
  * Apache License 2.0
WIKI

mkdir -p "${DEV_DIR}/data/pages/guide" "${DEV_DIR}/data/media/wiki"

cat > "${DEV_DIR}/data/media/wiki/test-logo.svg" <<'SVG'
<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32"><rect width="32" height="32" rx="8" fill="#4f46e5"/><path d="M10 10h12v12H10z" fill="#fff"/></svg>
SVG

cat > "${DEV_DIR}/data/pages/start.txt" <<'WIKI'
====== ホーム ======

**Bootstrap 6 Template for DokuWiki** のローカル動作確認用 Wiki です。

  * [[https://getbootstrap.com/docs/6.0/|Bootstrap 6.0]] ネイティブ採用（OKLCH・''light-dark()''・Cascade Layers・Drawer・Menu・prefix レスポンシブ記法）
  * ライト／ダーク／自動カラーモード切替対応
  * プリセットテーマ（Modern / Minimal / Editorial / Flatly / Classic）と 8 色の OKLCH アクセントカラー

===== クイック概要 =====

このテンプレートはプラグインへのハード依存を持たず、DokuWiki 単体で美しく動作します。

==== 表のサンプル ====

^ 項目 ^ Bootstrap 3 テンプレート ^ Bootstrap 6 テンプレート ^
| CSS アーキテクチャ | LESS + BS3 (2013) | Sass ''@use'' + CSS ''@layer'' + OKLCH |
| ダークモード | 非対応（Bootswatch 切替のみ） | ネイティブ ''light-dark()'' + ''data-bs-theme'' |
| モバイルナビ | Collapse | ネイティブ ''<dialog>'' ベース **Drawer** |
| ドロップダウン | jQuery Dropdown | Floating UI ベース **Menu** |
| アイコン | Iconify / Font Awesome | 内蔵インライン SVG（MIT Bootstrap Icons） |

==== コードブロックのサンプル ====

<code php>
<?php
declare(strict_types=1);

echo "Hello, DokuWiki + Bootstrap 6!\n";
</code>

===== セクション見出しと目次 =====

右側の Sticky TOC は Bootstrap 6 の ''IntersectionObserver'' ベース ScrollSpy と連携し、スクロール位置に応じて現在の見出しをハイライトします。

==== サブセクション 1 ====

Bootstrap 6 のプレフィックス記法（''lg:col-3'', ''md:d-none'' 等）と CSS 変数トークンにより、レスポンシブかつメンテナンスしやすいテンプレート構造になっています。

> 引用ブロック（blockquote）もテーマトークンに連動してライト・ダーク両モードで見やすく表示されます。

==== サブセクション 2 ====

脚注テスト((Bootstrap 6 テンプレートでは脚注エリアも境界線と適切な文字色で整形されます。))やリンク [[guide:getting-started|はじめに]]、未作成ページ [[guide:missing-page|存在しないページ]] の見た目も確認できます。
WIKI

cat > "${DEV_DIR}/data/pages/guide/getting-started.txt" <<'WIKI'
====== はじめに ======

このページは階層パンくずリスト（`guide:getting-started`）とサイドバーのアクティブ表示を確認するためのページです。

===== インストール =====

DokuWiki の `lib/tpl/bootstrap6` に配置し、管理画面の設定マネージャからテンプレートを `bootstrap6` に切り替えるだけで利用できます。

===== 設定例 =====

  * **stylePreset**: `modern` / `minimal` / `editorial` / `flatly` / `classic`
  * **accentColor**: `indigo` / `blue` / `teal` / `emerald` / `violet` / `amber` / `rose` / `slate`（任意の `customAccentColor` も可）
  * **contentSurface**: `clean` / `card` / `bordered`
  * **navbarStyle**: `surface` / `dark` / `accent` / `transparent`
  * **sidebarPosition / sidebarStyle**: `left` / `right` / `both` / `none` × `rail` / `minimal` / `card`
  * **tocLayout**: `aside` / `inline` / `none`
WIKI

cat > "${DEV_DIR}/data/pages/guide/components.txt" <<'WIKI'
====== コンポーネント確認 ======

各種 DokuWiki 機能・フォーム・リスト・コードブロックの表示確認用ページです。

===== リスト =====

  * 箇条書き 1
    * ネスト項目 A
    * ネスト項目 B
  * 箇条書き 2

  - 番号付きリスト 1
  - 番号付きリスト 2

===== コードとファイル =====

<file yaml docker-compose.yml>
services:
  dokuwiki:
    image: linuxserver/dokuwiki:latest
    ports:
      - "8080:80"
</file>
WIKI

cat > "${DEV_DIR}/data/pages/guide/typography.txt" <<'WIKI'
====== タイポグラフィ＆表 ======

===== 見出しレベル 2 =====

==== 見出しレベル 3 ====

=== 見出しレベル 4 ===

通常テキスト、**太字**、//斜体//、__下線__、''等幅コード''、<del>取り消し線</del>。
WIKI

echo "Starting DokuWiki dev server at http://127.0.0.1:${PORT}/ (preset=${PRESET}, accent=${ACCENT}, surface=${SURFACE})"
exec php -S "127.0.0.1:${PORT}" -t "${DEV_DIR}"
