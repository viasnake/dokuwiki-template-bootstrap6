<?php

declare(strict_types=1);

/**
 * Automated test suite for dokuwiki-template-bootstrap6:
 *  1. Configuration, metadata, and EN/JA localization parity
 *  2. Compiled CSS/JS bundle and theme-token contract
 *  3. Template PHP unit tests (navbar dropdowns, breadcrumbs, permalink, search guard)
 *  4. Live DokuWiki HTTP integration tests across layouts, settings, and core actions
 *
 * @license Apache-2.0
 */

$root = dirname(__DIR__);
$passes = 0;
$failures = [];

function check(bool $cond, string $message): void
{
    global $passes, $failures;
    if ($cond) {
        $passes++;
    } else {
        $failures[] = $message;
        fwrite(STDERR, "FAIL: {$message}\n");
    }
}

// ---------------------------------------------------------------------------
// 1. Config / Metadata / i18n Parity
// ---------------------------------------------------------------------------
$conf = [];
require $root . '/conf/default.php';
$defaults = $conf;

$meta = [];
require $root . '/conf/metadata.php';

$lang = [];
require $root . '/lang/en/settings.php';
$langEn = $lang;

$lang = [];
require $root . '/lang/ja/settings.php';
$langJa = $lang;

$lang = [];
require $root . '/lang/en/lang.php';
$uiEn = $lang;

$lang = [];
require $root . '/lang/ja/lang.php';
$uiJa = $lang;

check(array_keys($uiEn) === array_keys($uiJa), 'lang/en/lang.php and lang/ja/lang.php keys match');

check(count($defaults) > 0, 'conf/default.php defines settings');
check(array_keys($defaults) === array_keys($meta), 'conf/default.php and conf/metadata.php keys match in order');

foreach ($meta as $key => $spec) {
    check(array_key_exists($key, $langEn), "EN label exists for '{$key}'");
    check(array_key_exists($key, $langJa), "JA label exists for '{$key}'");
    if (($spec[0] ?? null) === 'multichoice') {
        $choices = $spec['_choices'] ?? [];
        check(in_array($defaults[$key], $choices, true), "default '{$defaults[$key]}' for '{$key}' is in _choices");
        foreach ($choices as $choice) {
            check(array_key_exists("{$key}_o_{$choice}", $langEn), "EN choice label exists for '{$key}_o_{$choice}'");
            check(array_key_exists("{$key}_o_{$choice}", $langJa), "JA choice label exists for '{$key}_o_{$choice}'");
        }
    }
}

// ---------------------------------------------------------------------------
// 2. Compiled Bundle & Theme Token Contract
// ---------------------------------------------------------------------------
$cssPath = $root . '/assets/dist/bootstrap6.css';
$jsPath  = $root . '/assets/dist/bootstrap6.bundle.js';
check(is_file($cssPath), 'assets/dist/bootstrap6.css exists');
check(is_file($jsPath), 'assets/dist/bootstrap6.bundle.js exists');

$css = is_file($cssPath) ? (string) file_get_contents($cssPath) : '';
foreach ([
    '@layer',
    'light-dark(',
    'oklch(',
    '.qq-upload-button',
    'ul.thumbs',
    'ul.rows',
    '#link__wiz_result',
    '#media__popup_content',
    'insitu-footnote',
    'data-dw-toc-hidden',
    'data-dw-sidebar-hidden',
    'data-dw-rightsidebar-hidden',
    'data-bs6-table-width',
    'div.addnewpage',
    '.plugin__captcha_wrapper',
    'h3.changes',
    '.plugin_move_form',
    '#plugin_move__tree',
    '#plugin_move__progress',
    '.plugin_move_dialog',
    '.prosemirror_wrapper',
    '.prosemirror-menubar-fixed',
    '.plugin_prosemirror_linkform',
    'image-properties',
    '#plugin__upgrade_meter',
    '.wrap_info',
    'div.plugin-gallery',
    '.sl-overlay',
    '#edittable__editor',
    '.htContextMenu',
    '.indexmenu_js2',
    '.indexmenu_nojs',
    '#overlay',
] as $feature) {
    check(str_contains($css, $feature), "Compiled CSS contains '{$feature}'");
}
$js = is_file($jsPath) ? (string) file_get_contents($jsPath) : '';
check(str_contains($js, 'dropdown_content'), "Compiled JS contains ProseMirror viewport dropdown clamp");

$tokenSelectors = [
    'data-bs6-preset'  => ['minimal', 'editorial', 'flatly', 'classic'],
    'data-bs6-accent'  => ['indigo', 'blue', 'teal', 'emerald', 'violet', 'amber', 'rose', 'slate'],
    'data-bs6-navbar'  => ['surface', 'dark', 'accent', 'transparent'],
    'data-bs6-radius'  => ['sharp', 'rounded', 'pill'],
    'data-bs6-font'    => ['system', 'serif', 'mono'],
    'data-bs6-size'        => ['compact', 'comfortable'],
    'data-bs6-reading'     => ['wide', 'full'],
    'data-bs6-table-width' => ['auto'],
];
foreach ($tokenSelectors as $attr => $values) {
    foreach ($values as $v) {
        check(
            str_contains($css, "[{$attr}={$v}]") || str_contains($css, "[{$attr}=\"{$v}\"]"),
            "Compiled CSS defines [{$attr}={$v}]"
        );
    }
}

// ---------------------------------------------------------------------------
// 3. PHP Unit Tests (Template helpers & partials)
// ---------------------------------------------------------------------------
define('DOKU_INC', $root . '/');
require_once $root . '/src/php/Icons.php';
require_once $root . '/src/php/Template.php';

$GLOBALS['_test_conf'] = ['showBreadcrumbs' => 1, 'showSearchForm' => 'always', 'searchStyle' => 'dialog'];
$GLOBALS['_test_search_ok'] = true;

function hsc($s): string { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); }
function tpl_getConf(string $k) { return $GLOBALS['_test_conf'][$k] ?? ''; }
function actionOK(string $act): bool { return $act !== 'search' || $GLOBALS['_test_search_ok']; }
function bs6_tpl() { return \viasnake\dokuwiki\template\bootstrap6\Template::getInstance(); }
function bs6_icon(string $n, string $c = 'dw-icon'): string { return \viasnake\dokuwiki\template\bootstrap6\Icons::render($n, $c); }
function p_get_first_heading(string $id): string { return ucfirst(str_replace(':', ' ', $id)); }
function breadcrumbs(): array { return ['start' => 'Start', 'guide:typography' => 'Typography']; }
function wl($id = '', $more = '', $abs = false, $sep = '&amp;'): string
{
    $q = 'id=' . urlencode((string) $id);
    if (is_array($more) && !empty($more)) {
        $q .= $sep . http_build_query($more, '', $sep);
    }
    return '/doku.php?' . $q;
}

$tpl = bs6_tpl();

// 3a. Nested navbar lists -> SSR Bootstrap 6 dropdown menus
$GLOBALS['ID'] = 'guide:typography';
$renderedNav = $tpl->renderNavbarLinks(
    '<ul>'
    . '<li class="level1"><div class="li"><a href="/start" data-wiki-id="start">Home</a></div></li>'
    . '<li class="level1 node"><div class="li">Guide</div><ul>'
    . '<li class="level2"><div class="li"><a href="/guide/typography" class="wikilink1" data-wiki-id="guide:typography">Typography</a></div></li>'
    . '<li class="level2 node"><div class="li">Sub</div><ul>'
    . '<li class="level3"><div class="li"><a href="/guide/c" data-wiki-id="guide:c">Components</a></div></li>'
    . '</ul></li></ul></li>'
    . '<li class="level1 node"><div class="li"><a href="/about" data-wiki-id="about">About</a></div><ul>'
    . '<li class="level2"><div class="li"><a href="/team" data-wiki-id="about:team">Team</a></div></li>'
    . '</ul></li></ul>'
);
check(str_contains($renderedNav, 'class="dw-nav-dropdown-toggle active"'), 'Navbar dropdown marks parent active');
check(str_contains($renderedNav, 'data-bs-toggle="menu"') && str_contains($renderedNav, '<div class="menu">'), 'Navbar dropdown emits BS6 menu markup');
check(str_contains($renderedNav, 'class="wikilink1 menu-item active"'), 'Navbar dropdown marks active child menu-item');
check(str_contains($renderedNav, '<div class="menu-header">Sub</div>'), 'Navbar dropdown renders 3rd-level header');
check(str_contains($renderedNav, '<div class="menu-divider"></div>'), 'Navbar dropdown preserves linked parent with divider');
check(!str_contains($renderedNav, '<li class="level2">'), 'Navbar dropdown removes nested <ul> from top bar');

// 3b. Breadcrumbs (youarehere + trace independence & aria-current accuracy)
$renderCrumbs = static function (int $show, int $yah, int $bc, string $pageId = 'guide:typography') use ($root): string {
    $GLOBALS['_test_conf']['showBreadcrumbs'] = $show;
    $GLOBALS['conf'] = ['youarehere' => $yah, 'breadcrumbs' => $bc, 'start' => 'start'];
    $GLOBALS['lang'] = ['youarehere' => 'You are here:', 'breadcrumb' => 'Trace:'];
    $GLOBALS['ID'] = $pageId;
    ob_start();
    require $root . '/tpl/breadcrumbs.php';
    return (string) ob_get_clean();
};
check(str_contains($b = $renderCrumbs(1, 1, 5), 'dw-breadcrumbs-youarehere') && str_contains($b, 'dw-breadcrumbs-trace'), 'Breadcrumbs renders both youarehere and trace');
check(str_contains($b = $renderCrumbs(1, 1, 0), 'dw-breadcrumbs-youarehere') && !str_contains($b, 'dw-breadcrumbs-trace'), 'Breadcrumbs renders youarehere only');
check(!str_contains($b = $renderCrumbs(1, 0, 5), 'dw-breadcrumbs-youarehere') && str_contains($b, 'dw-breadcrumbs-trace'), 'Breadcrumbs renders trace only');
check(trim($renderCrumbs(1, 0, 0)) === '' && trim($renderCrumbs(0, 1, 5)) === '', 'Breadcrumbs hides when disabled');
check(!str_contains($renderCrumbs(1, 0, 5, 'missing:page'), 'aria-current="page"'), 'Trace omits aria-current when current ID is absent from trace');

// 3c. Permalink revision fallback & disableactions search guard
$GLOBALS['ID'] = 'guide:typography';
$GLOBALS['INFO'] = ['rev' => 0, 'lastmod' => 1700000000];
check(str_contains($tpl->getPermalink(), 'rev=1700000000'), 'getPermalink() falls back to lastmod when rev is 0');
$GLOBALS['INFO'] = ['rev' => 1699999999, 'lastmod' => 1700000000];
check(str_contains($tpl->getPermalink(), 'rev=1699999999'), 'getPermalink() preserves historical rev');

$GLOBALS['_test_search_ok'] = false;
check($tpl->getSearchStyle() === 'none', 'getSearchStyle() returns none when actionOK(search) is false');
$GLOBALS['_test_search_ok'] = true;

// 3d. Add New Page navbar integration guard (Bootstrap 3 migration parity)
$GLOBALS['ACT'] = 'show';
$GLOBALS['_test_conf']['showAddNewPage'] = 'never';
check($tpl->canShowAddNewPage() === false, 'canShowAddNewPage() returns false when disabled');
$GLOBALS['_test_conf']['showAddNewPage'] = 'always';
check($tpl->canShowAddNewPage() === false, 'canShowAddNewPage() safely returns false when plugin_isdisabled is unavailable');

// 3e. Admin TOC link escaping (prevent double-encoding '&amp;' from wl() in plugins like plugin:advanced)
$GLOBALS['ID'] = 'start';
$_GET = ['do' => 'admin', 'page' => 'advanced_config', 'tab' => 'hook'];
$adminTocHtml = $tpl->renderTocList([
    ['link' => '/doku.php?id=start&amp;do=admin&amp;page=advanced_config&amp;tab=config', 'title' => 'Configurations', 'level' => 1],
    ['link' => '/doku.php?id=start&amp;do=admin&amp;page=advanced_config&amp;tab=hook', 'title' => 'Template Hooks', 'level' => 1],
]);
check(!str_contains($adminTocHtml, '&amp;amp;'), 'renderTocList() does not double-encode &amp; in admin plugin links');
check(str_contains($adminTocHtml, 'href="/doku.php?id=start&amp;do=admin&amp;page=advanced_config&amp;tab=config"'), 'renderTocList() preserves valid wl() query separators');
check(str_contains($adminTocHtml, 'class="nav-link active" href="/doku.php?id=start&amp;do=admin&amp;page=advanced_config&amp;tab=hook" aria-current="page"'), 'renderTocList() highlights active admin TOC tab even when id is implicit');
$_GET = [];

// ---------------------------------------------------------------------------
// 4. Live DokuWiki HTTP Integration Tests
// ---------------------------------------------------------------------------
$baseUrl = getenv('BS6_TEST_URL') ?: 'http://127.0.0.1:' . (getenv('PORT') ?: '8088');

function fetchUrl(string $url, array $headers = []): array
{
    $opts = ['method' => 'GET', 'timeout' => 8, 'ignore_errors' => true];
    if (!empty($headers)) {
        $opts['header'] = implode("\r\n", $headers);
    }
    $body = @file_get_contents($url, false, stream_context_create(['http' => $opts]));
    $status = (isset($http_response_header[0]) && preg_match('/\s(\d{3})\s/', $http_response_header[0], $m)) ? (int) $m[1] : 0;
    return [$status, is_string($body) ? $body : ''];
}

[$pingStatus] = fetchUrl($baseUrl . '/doku.php');
if ($pingStatus !== 200) {
    fwrite(STDERR, "ERROR: Dev server not reachable at {$baseUrl} (HTTP {$pingStatus}).\n");
    exit(1);
}

$httpCases = [
    ['default modern + left rail + aside TOC', 'id=start', ['data-bs6-preset="modern"', 'data-bs6-table-width="full"', 'id="dokuwiki__aside"', 'id="dw__toc"', 'data-dw-copy-url="' . $baseUrl . '/feed.php"'], ['id="dokuwiki__rightaside"', 'data-dw-toc-toggle', 'dw-edge-restore-toc', 'data-dw-sidebar-toggle', 'dw-edge-restore-sidebar', 'dw-nav-page-action', 'href="' . $baseUrl . '/feed.php" class="menu-item']],
    ['tocCollapsible=1 and showNavbarEditAction=1 enable controls', 'id=start&_bs6_toccol=1&_bs6_navedit=1', ['id="dw__toc"', 'data-dw-toc-toggle', 'dw-edge-restore-toc', 'dw-nav-page-action'], []],
    ['showNavbarEditAction=1 stays visible when pageToolsStyle=none', 'id=start&_bs6_tools=none&_bs6_navedit=1', ['dw-nav-page-action'], ['id="dw__pagetools"']],
    ['showNavbarEditAction=1 respects showPageTools=never', 'id=start&_bs6_tools=none&_bs6_showtools=never&_bs6_navedit=1', [], ['dw-nav-page-action', 'id="dw__pagetools"']],
    ['showNavbarEditAction=1 respects showPageTools=logged when logged out', 'id=start&_bs6_tools=none&_bs6_showtools=logged&_bs6_navedit=1', [], ['dw-nav-page-action', 'id="dw__pagetools"']],
    ['sidebarCollapsible=1 enables desktop sidebar toggle & restore controls', 'id=start&_bs6_sbcol=1', ['data-dw-sidebar-toggle="left"', 'dw-edge-restore-sidebar'], ['dw-edge-restore-rightsidebar']],
    ['sidebarCollapsible=1 with both sidebars emits both edge restore tabs', 'id=start&_bs6_sbpos=both&_bs6_sbcol=1', ['data-dw-sidebar-toggle="left"', 'data-dw-sidebar-toggle="right"', 'dw-edge-restore-sidebar', 'dw-edge-restore-rightsidebar'], []],
    ['tableWidth=auto sets independent data-bs6-table-width attribute', 'id=start&_bs6_width=fluid&_bs6_reading=full&_bs6_tblwidth=auto', ['dw-container-fluid', 'data-bs6-reading="full"', 'data-bs6-table-width="auto"'], []],
    ['classic + clean orthogonality', 'id=start&_bs6_preset=classic&_bs6_surface=clean', ['data-bs6-preset="classic"', 'dw-surface-clean'], ['data-bs6-surface="card"']],
    ['flatly + surface dark navbar', 'id=start&_bs6_preset=flatly&_bs6_navbar=surface', ['data-dw-navbar-style="surface" data-bs-theme="dark"'], []],
    ['flatly + transparent navbar stays light', 'id=start&_bs6_preset=flatly&_bs6_navbar=transparent', ['data-dw-navbar-style="transparent"'], ['data-dw-navbar-style="transparent" data-bs-theme="dark"']],
    ['right sidebar + drawer-end + inline TOC', 'id=start&_bs6_sbpos=right&_bs6_toc=aside', ['id="dokuwiki__rightaside"', 'id="dw__sidebar_drawer"', 'drawer-end', 'id="dw__toc_inline"'], ['id="dokuwiki__aside"', 'id="dw__toc"']],
    ['both sidebars + fluid + inline search', 'id=start&_bs6_sbpos=both&_bs6_width=fluid&_bs6_search=inline', ['id="dokuwiki__aside"', 'id="dokuwiki__rightaside"', 'dw-container-fluid', 'id="dw__search"'], ['id="dw__search_dialog"']],
    ['minimal shell (no sidebars/TOC/search/footer)', 'id=start&_bs6_sbpos=none&_bs6_toc=none&_bs6_search=none&_bs6_footer=none', ['id="dw__main"'], ['id="dokuwiki__aside"', 'id="dw__sidebar_drawer"', 'id="dw__toc"', 'id="dw__search_dialog"', 'id="dokuwiki__footer"']],
    ['customAccentColor valid hex', 'id=start&_bs6_custom_accent=%2316a34a', ['--dw-accent:#16a34a;'], []],
    ['customAccentColor rejects CSS injection', 'id=start&_bs6_custom_accent=' . rawurlencode('red;background:url(javascript:alert(1))'), ['data-bs6-accent='], ['javascript:alert', '--dw-accent:red']],
    ['brandLogoMode=wiki default logo', 'id=start&_bs6_logomode=wiki', ['id="dw__logo"', 'lib/tpl/dokuwiki/images/logo.'], ['class="dw-brand-mark"']],
    ['brandLogoMode=icon explicit SVG', 'id=start&_bs6_logomode=icon&_bs6_logoicon=terminal', ['class="dw-brand-mark"', 'data-dw-icon="terminal"'], ['id="dw__logo"']],
    ['brandLogoMode=image media & missing guard', 'id=start&_bs6_logomode=image&_bs6_logoimg=' . rawurlencode(':wiki:missing.webp'), ['id="dw__title"'], ['class="dw-brand-mark"', 'id="dw__logo"']],
    ['brandLogoMode=image rejects javascript URL', 'id=start&_bs6_logomode=image&_bs6_logoimg=' . rawurlencode('javascript:alert(1)'), ['id="dw__title"'], ['id="dw__logo"', 'javascript:alert']],
    ['core action: login', 'id=start&do=login', ['id="dw__login"'], []],
    ['core action: admin (logged out, no session crash)', 'id=start&do=admin', ['id="dw__main"'], ['RuntimeException', 'The session cannot start']],
    ['core action: edit', 'id=guide:components&do=edit', ['id="dw__editform"'], []],
    ['core action: index', 'id=start&do=index', ['id="index__tree"'], []],
    ['core action: recent', 'id=start&do=recent', ['dw-workspace-wide'], []],
    ['core action: media', 'id=start&do=media', ['id="mediamanager__page"'], []],
];

foreach ($httpCases as [$name, $query, $expect, $forbid]) {
    [$status, $html] = fetchUrl($baseUrl . '/doku.php?' . $query);
    check($status === 200, "[{$name}] HTTP 200");
    check(!preg_match('/(Fatal error|Parse error|Warning:|Notice:|Deprecated:)\s+.*in\s+\//i', $html), "[{$name}] no PHP errors");
    foreach ($expect as $needle) {
        check(str_contains($html, $needle), "[{$name}] contains '{$needle}'");
    }
    foreach ($forbid as $needle) {
        check(!str_contains($html, $needle), "[{$name}] omits '{$needle}'");
    }
}

// Single-DOM sidebar invariant & SSR theme cookie check
[, $bothHtml] = fetchUrl($baseUrl . '/doku.php?id=start&_bs6_sbpos=both');
check(substr_count($bothHtml, 'class="dw-sidebar-body"') === 2 && str_contains($bothHtml, 'id="dw__sidebar_drawer_body"></div>'), 'Dual sidebars render once each with empty drawer shell');

[, $cookieHtml] = fetchUrl($baseUrl . '/doku.php?id=start&_bs6_mode=auto', ['Cookie: dw_bs6_theme=light']);
check(str_contains($cookieHtml, 'data-bs-theme="light"') && str_contains($cookieHtml, 'color-scheme:light;'), 'SSR theme cookie applies light color-scheme from byte zero');

// Secondary entrypoints: detail.php and mediamanager.php
[$detailStatus, $detailHtml] = fetchUrl($baseUrl . '/lib/exe/detail.php?id=start&media=wiki:test-logo.svg');
check($detailStatus === 200 && !preg_match('/(Fatal error|Parse error|Warning:|Notice:|Deprecated:)\s+.*in\s+\//i', $detailHtml), '[detail.php] HTTP 200 with no PHP errors');
check(str_contains($detailHtml, 'dw-detail-preview') && str_contains($detailHtml, 'dw-detail-meta') && str_contains($detailHtml, 'flex-row'), '[detail.php] renders responsive preview, meta, and horizontal card header');

[$mmStatus, $mmHtml] = fetchUrl($baseUrl . '/lib/exe/mediamanager.php?ns=wiki&edid=wiki__text');
check($mmStatus === 200 && !preg_match('/(Fatal error|Parse error|Warning:|Notice:|Deprecated:)\s+.*in\s+\//i', $mmHtml), '[mediamanager.php] HTTP 200 with no PHP errors');
check(str_contains($mmHtml, 'id="media__manager"') && str_contains($mmHtml, 'id="media__tree"'), '[mediamanager.php] renders popup container and namespace tree');

echo "Passed: {$passes}, Failed: " . count($failures) . "\n";
exit(count($failures) === 0 ? 0 : 1);
