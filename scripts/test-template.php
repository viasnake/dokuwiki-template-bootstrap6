<?php

declare(strict_types=1);

/**
 * Automated contract & design-pattern matrix test suite for dokuwiki-template-bootstrap6.
 *
 * Verifies:
 *  1. Config / metadata / i18n parity (EN + JA) and choice validity
 *  2. Compiled CSS cascade & design-token invariants
 *  3. Live HTTP HTML rendering across every setting axis, edge-case cross-combinations,
 *     and core DokuWiki actions (0 PHP errors, strict setting orthogonality, security checks)
 *
 * @license Apache-2.0
 */

$root = dirname(__DIR__);
$failures = [];
$passes = 0;

function check(bool $cond, string $message): void
{
    global $failures, $passes;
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

$langEn = [];
$lang = [];
require $root . '/lang/en/settings.php';
$langEn = $lang;

$lang = [];
require $root . '/lang/ja/settings.php';
$langJa = $lang;

check(count($defaults) > 0, 'conf/default.php defines settings');
check(array_keys($defaults) === array_keys($meta), 'conf/default.php and conf/metadata.php keys match exactly in order');

foreach ($meta as $key => $spec) {
    check(array_key_exists($key, $langEn), "lang/en/settings.php defines label for '{$key}'");
    check(array_key_exists($key, $langJa), "lang/ja/settings.php defines label for '{$key}'");
    if (($spec[0] ?? null) === 'multichoice') {
        $choices = $spec['_choices'] ?? [];
        check(
            in_array($defaults[$key], $choices, true),
            "default for '{$key}' ('{$defaults[$key]}') is in _choices"
        );
        foreach ($choices as $choice) {
            $choiceKey = $key . '_o_' . $choice;
            check(array_key_exists($choiceKey, $langEn), "lang/en/settings.php defines choice '{$choiceKey}'");
            check(array_key_exists($choiceKey, $langJa), "lang/ja/settings.php defines choice '{$choiceKey}'");
        }
    }
}

// ---------------------------------------------------------------------------
// 2. Compiled CSS Cascade & Token Contract Checks
// ---------------------------------------------------------------------------
$cssPath = $root . '/assets/dist/bootstrap6.css';
$jsPath  = $root . '/assets/dist/bootstrap6.bundle.js';
check(is_file($cssPath), 'assets/dist/bootstrap6.css exists');
check(is_file($jsPath), 'assets/dist/bootstrap6.bundle.js exists');

$css = is_file($cssPath) ? (string) file_get_contents($cssPath) : '';
check(str_contains($css, '@layer'), 'Compiled CSS preserves Bootstrap 6 @layer rules');
check(str_contains($css, 'light-dark('), 'Compiled CSS preserves native light-dark()');
check(str_contains($css, 'oklch('), 'Compiled CSS preserves OKLCH tokens');
check(str_contains($css, '.dw-toc-inline'), 'Compiled CSS includes inline TOC styling');
check(str_contains($css, 'flex-direction:row-reverse') || str_contains($css, 'flex-direction: row-reverse'), 'Compiled CSS reverses Config Manager multicheckbox DOM order');

// Verify transparent navbar explicitly resets --dw-navbar-fg so flatly+transparent never leaks white text
check(
    (bool) preg_match('/\[data-bs6-navbar=transparent\][^{]*\{[^}]*--dw-navbar-fg:\s*var\(--bs-fg-body\)/', $css),
    'navbarStyle=transparent explicitly resets --dw-navbar-fg to var(--bs-fg-body)'
);

// Verify every multichoice visual token selector exists in compiled CSS
$tokenAttrMap = [
    'stylePreset'  => ['data-bs6-preset', ['minimal', 'editorial', 'flatly', 'classic']],
    'accentColor'  => ['data-bs6-accent', ['indigo', 'blue', 'teal', 'emerald', 'violet', 'amber', 'rose', 'slate']],
    'navbarStyle'  => ['data-bs6-navbar', ['surface', 'dark', 'accent', 'transparent']],
    'borderRadius' => ['data-bs6-radius', ['sharp', 'rounded', 'pill']],
    'fontFamily'   => ['data-bs6-font', ['system', 'serif', 'mono']],
    'fontSize'     => ['data-bs6-size', ['compact', 'comfortable']],
    'readingWidth' => ['data-bs6-reading', ['wide', 'full']],
];
foreach ($tokenAttrMap as $setting => [$attr, $values]) {
    foreach ($values as $v) {
        check(
            str_contains($css, "[{$attr}={$v}]") || str_contains($css, "[{$attr}=\"{$v}\"]"),
            "Compiled CSS defines token rules for {$setting}={$v} ([{$attr}={$v}])"
        );
    }
}

// ---------------------------------------------------------------------------
// 3. Live HTTP Design-Pattern Matrix Verification against .dev-wiki
// ---------------------------------------------------------------------------
$baseUrl = getenv('BS6_TEST_URL') ?: 'http://127.0.0.1:8088';

function fetchUrl(string $url, array $headers = []): array
{
    $opts = [
        'method'        => 'GET',
        'timeout'       => 8,
        'ignore_errors' => true,
    ];
    if (!empty($headers)) {
        $opts['header'] = implode("\r\n", $headers);
    }
    $ctx = stream_context_create(['http' => $opts]);
    $body = @file_get_contents($url, false, $ctx);
    $status = 0;
    if (isset($http_response_header[0]) && preg_match('/\s(\d{3})\s/', $http_response_header[0], $m)) {
        $status = (int) $m[1];
    }
    return [$status, is_string($body) ? $body : ''];
}

[$pingStatus, ] = fetchUrl($baseUrl . '/doku.php');
if ($pingStatus !== 200) {
    fwrite(STDERR, "ERROR: Dev server not reachable at {$baseUrl} (HTTP {$pingStatus}). Start `mise run dev-server` first.\n");
    exit(1);
}

$matrixCases = [
    [
        'name'   => 'modern + clean + left rail + aside TOC + compact tools',
        'query'  => 'id=start&_bs6_preset=modern&_bs6_surface=clean&_bs6_sbpos=left&_bs6_sbstyle=rail&_bs6_toc=aside&_bs6_tools=compact',
        'expect' => ['data-bs6-preset="modern"', 'data-bs6-surface="clean"', 'id="dokuwiki__aside"', 'id="dw__toc"', 'dw-sidebar-rail'],
        'forbid' => ['id="dokuwiki__rightaside"', 'id="dw__toc_inline"'],
    ],
    [
        'name'   => 'classic + clean stays strictly clean (no silent PHP mutation to card)',
        'query'  => 'id=start&_bs6_preset=classic&_bs6_surface=clean',
        'expect' => ['data-bs6-preset="classic"', 'data-bs6-surface="clean"', 'dw-surface-clean'],
        'forbid' => ['data-bs6-surface="card"'],
    ],
    [
        'name'   => 'flatly + surface navbar gets dark navbar theme',
        'query'  => 'id=start&_bs6_preset=flatly&_bs6_navbar=surface',
        'expect' => ['data-bs6-preset="flatly"', 'data-bs6-navbar="surface"', 'data-dw-navbar-style="surface" data-bs-theme="dark"'],
        'forbid' => [],
    ],
    [
        'name'   => 'flatly + transparent navbar does NOT force dark navbar theme',
        'query'  => 'id=start&_bs6_preset=flatly&_bs6_navbar=transparent',
        'expect' => ['data-bs6-preset="flatly"', 'data-bs6-navbar="transparent"', 'data-dw-navbar-style="transparent"'],
        'forbid' => ['data-dw-navbar-style="transparent" data-bs-theme="dark"', 'navbar-translucent'],
    ],
    [
        'name'   => 'minimal + emerald + card surface + card sidebar + rounded',
        'query'  => 'id=start&_bs6_preset=minimal&_bs6_accent=emerald&_bs6_surface=card&_bs6_sbstyle=card&_bs6_radius=rounded',
        'expect' => ['data-bs6-preset="minimal"', 'data-bs6-accent="emerald"', 'data-bs6-surface="card"', 'dw-sidebar-card', 'data-bs6-radius="rounded"'],
        'forbid' => [],
    ],
    [
        'name'   => 'editorial + amber + bordered + fixed accent navbar + inline search',
        'query'  => 'id=start&_bs6_preset=editorial&_bs6_accent=amber&_bs6_surface=bordered&_bs6_navpos=fixed&_bs6_navbar=accent&_bs6_search=inline',
        'expect' => ['data-bs6-preset="editorial"', 'data-bs6-surface="bordered"', 'dw-navbar-fixed', 'fixed-top', 'data-dw-navbar-style="accent" data-bs-theme="dark"', 'id="dw__search"'],
        'forbid' => ['id="dw__search_dialog"'],
    ],
    [
        'name'   => 'right sidebar only renders right aside + mobile sidebar drawer + inline TOC fallback',
        'query'  => 'id=start&_bs6_sbpos=right&_bs6_toc=aside&_bs6_sbstyle=minimal',
        'expect' => ['id="dokuwiki__rightaside"', 'id="dw__sidebar_drawer"', 'drawer-end', 'id="dw__toc_inline"', 'dw-sidebar-minimal'],
        'forbid' => ['id="dokuwiki__aside"', 'id="dw__toc"'],
    ],
    [
        'name'   => 'both sidebars + fluid width + pill radius + mono font + toolbar page tools',
        'query'  => 'id=start&_bs6_sbpos=both&_bs6_width=fluid&_bs6_radius=pill&_bs6_font=mono&_bs6_tools=toolbar&_bs6_toc=inline',
        'expect' => ['id="dokuwiki__aside"', 'id="dokuwiki__rightaside"', 'dw-container-fluid', 'data-bs6-radius="pill"', 'data-bs6-font="mono"', 'dw-pagetools-list', 'dw-toc-inline'],
        'forbid' => ['id="dw__toc"'],
    ],
    [
        'name'   => 'no sidebars + no TOC + no search + no footer + static dark navbar',
        'query'  => 'id=start&_bs6_sbpos=none&_bs6_toc=none&_bs6_search=none&_bs6_footer=none&_bs6_navpos=static&_bs6_navbar=dark&_bs6_tools=none',
        'expect' => ['data-dw-navbar-style="dark" data-bs-theme="dark"'],
        'forbid' => ['id="dokuwiki__aside"', 'id="dokuwiki__rightaside"', 'id="dw__toc"', 'id="dw__toc_inline"', 'id="dw__search"', 'id="dw__search_dialog"', 'id="dokuwiki__footer"', 'sticky-top', 'fixed-top'],
    ],
    [
        'name'   => 'customAccentColor valid hex is applied; XSS payload is rejected',
        'query'  => 'id=start&_bs6_custom_accent=%2316a34a',
        'expect' => ['--dw-accent:#16a34a;'],
        'forbid' => [],
    ],
    [
        'name'   => 'customAccentColor rejects invalid CSS injection safely',
        'query'  => 'id=start&_bs6_custom_accent=' . rawurlencode('red;background:url(javascript:alert(1))'),
        'expect' => ['data-bs6-accent='],
        'forbid' => ['javascript:alert', '--dw-accent:red'],
    ],
    [
        'name'   => 'brandLogoMode=wiki (default) renders DokuWiki default logo',
        'query'  => 'id=start&_bs6_logomode=wiki',
        'expect' => ['id="dw__logo"', 'lib/tpl/dokuwiki/images/logo.svg'],
        'forbid' => ['class="dw-brand-mark"'],
    ],
    [
        'name'   => 'brandLogoMode=icon renders chosen brandLogoIcon explicitly',
        'query'  => 'id=start&_bs6_logomode=icon&_bs6_logoicon=terminal',
        'expect' => ['class="dw-brand-mark"', 'data-dw-icon="terminal"'],
        'forbid' => ['id="dw__logo"'],
    ],
    [
        'name'   => 'brandLogoMode=none renders title text only (no icon or image)',
        'query'  => 'id=start&_bs6_logomode=none',
        'expect' => ['id="dw__title"'],
        'forbid' => ['class="dw-brand-mark"', 'id="dw__logo"'],
    ],
    [
        'name'   => 'brandLogoMode=image resolves explicit DokuWiki media ID without implicit icon',
        'query'  => 'id=start&_bs6_logomode=image&_bs6_logoimg=' . rawurlencode(':wiki:test-logo.svg'),
        'expect' => ['id="dw__logo"', 'test-logo.svg'],
        'forbid' => ['class="dw-brand-mark"'],
    ],
    [
        'name'   => 'brandLogoMode=image with missing file does NOT silently fall back to book icon',
        'query'  => 'id=start&_bs6_logomode=image&_bs6_logoimg=' . rawurlencode(':wiki:missing-logo.webp'),
        'expect' => ['id="dw__title"'],
        'forbid' => ['class="dw-brand-mark"', 'id="dw__logo"'],
    ],
    [
        'name'   => 'brandLogoMode=image supports explicit https URL (.webp)',
        'query'  => 'id=start&_bs6_logomode=image&_bs6_logoimg=' . rawurlencode('https://example.com/brand.webp'),
        'expect' => ['id="dw__logo"', 'https://example.com/brand.webp'],
        'forbid' => ['class="dw-brand-mark"'],
    ],
    [
        'name'   => 'brandLogoMode=image rejects unsafe javascript URL',
        'query'  => 'id=start&_bs6_logomode=image&_bs6_logoimg=' . rawurlencode('javascript:alert(1)'),
        'expect' => ['id="dw__title"'],
        'forbid' => ['id="dw__logo"', 'javascript:alert'],
    ],
    [
        'name'   => 'login page renders cleanly',
        'query'  => 'id=start&do=login',
        'expect' => ['id="dw__login"', 'btn-solid theme-primary'],
        'forbid' => [],
    ],
    [
        'name'   => 'edit page renders cleanly',
        'query'  => 'id=guide:components&do=edit',
        'expect' => ['id="dw__editform"', 'dw-workspace-wide'],
        'forbid' => [],
    ],
    [
        'name'   => 'sitemap index renders cleanly',
        'query'  => 'id=start&do=index',
        'expect' => ['id="index__tree"'],
        'forbid' => [],
    ],
    [
        'name'   => 'recent changes renders cleanly',
        'query'  => 'id=start&do=recent',
        'expect' => ['dw-workspace-wide'],
        'forbid' => [],
    ],
    [
        'name'   => 'search results renders cleanly',
        'query'  => 'id=start&do=search&q=Bootstrap',
        'expect' => ['dw-workspace-wide'],
        'forbid' => [],
    ],
    [
        'name'   => 'full-page media manager renders cleanly',
        'query'  => 'id=start&do=media',
        'expect' => ['id="mediamanager__page"', 'dw-workspace-wide'],
        'forbid' => [],
    ],
];

foreach ($matrixCases as $case) {
    [$status, $html] = fetchUrl($baseUrl . '/doku.php?' . $case['query']);
    check($status === 200, "[{$case['name']}] HTTP 200 (got {$status})");
    check(
        !preg_match('/(Fatal error|Parse error|Warning:|Notice:|Deprecated:)\s+.*in\s+\//i', $html),
        "[{$case['name']}] zero PHP runtime errors/warnings"
    );
    check(!str_contains($html, 'dw-btt-ring'), "[{$case['name']}] back-to-top uses clean minimal button (no SVG ring)");
    check(str_contains($html, 'root.style.colorScheme = resolved;'), "[{$case['name']}] head theme init sets inline colorScheme before paint");
    foreach ($case['expect'] as $needle) {
        check(str_contains($html, $needle), "[{$case['name']}] contains '{$needle}'");
    }
    foreach ($case['forbid'] as $needle) {
        check(!str_contains($html, $needle), "[{$case['name']}] does NOT contain '{$needle}'");
    }
}

// Verify SSR theme cookie renders exact color-scheme from byte zero (zero dark-OS light-mode flash)
[$cookieStatus, $cookieHtml] = fetchUrl($baseUrl . '/doku.php?id=start&_bs6_mode=auto', ['Cookie: dw_bs6_theme=light']);
check($cookieStatus === 200, '[SSR cookie dw_bs6_theme=light] HTTP 200');
check(str_contains($cookieHtml, 'data-bs-theme="light"'), '[SSR cookie dw_bs6_theme=light] sets data-bs-theme="light" server-side');
check(str_contains($cookieHtml, 'color-scheme:light;'), '[SSR cookie dw_bs6_theme=light] sets inline style color-scheme:light server-side');
check(str_contains($cookieHtml, '<meta name="color-scheme" content="light" />'), '[SSR cookie dw_bs6_theme=light] sets meta color-scheme="light" (never light dark)');
check(str_contains($cookieHtml, 'data-bs-theme-value="light" aria-pressed="true"'), '[SSR cookie dw_bs6_theme=light] marks light switcher active server-side');

// Verify .dev-wiki/conf/local.protected.php does not leak literal $conf[...] assignments to ConfigParser
$devProtected = $root . '/.dev-wiki/conf/local.protected.php';
if (is_file($devProtected)) {
    $protSrc = (string) file_get_contents($devProtected);
    check(
        !preg_match('/^\s*\$conf\[/m', $protSrc),
        'dev local.protected.php contains zero literal $conf[...] assignments that would trigger protected fields in Config Manager'
    );
}

// Verify SSR nested navbar dropdown transformation (Template::renderNavbarLinks)
require_once $root . '/src/php/Icons.php';
require_once $root . '/src/php/Template.php';
if (!function_exists('hsc')) {
    function hsc($s) { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); }
}
$navTpl = \viasnake\dokuwiki\template\bootstrap6\Template::getInstance();
$GLOBALS['ID'] = 'guide:typography';
$sampleNav = '<ul>'
    . '<li class="level1"><div class="li"><a href="/start" class="wikilink1" data-wiki-id="start">Home</a></div></li>'
    . '<li class="level1 node"><div class="li">Guide</div><ul>'
    . '<li class="level2"><div class="li"><a href="/guide/start" class="wikilink1" data-wiki-id="guide:start">Getting Started</a></div></li>'
    . '<li class="level2"><div class="li"><a href="/guide/typography" class="wikilink1" data-wiki-id="guide:typography">Typography</a></div></li>'
    . '<li class="level2 node"><div class="li">More</div><ul>'
    . '<li class="level3"><div class="li"><a href="/guide/components" class="wikilink1" data-wiki-id="guide:components">Components</a></div></li>'
    . '</ul></li>'
    . '</ul></li>'
    . '<li class="level1 node"><div class="li"><a href="/about" class="wikilink1" data-wiki-id="about">About</a></div><ul>'
    . '<li class="level2"><div class="li"><a href="/about/team" class="wikilink1" data-wiki-id="about:team">Team</a></div></li>'
    . '</ul></li>'
    . '</ul>';
$renderedNav = $navTpl->renderNavbarLinks($sampleNav);
check(str_contains($renderedNav, 'class="dw-nav-dropdown-toggle active"'), 'renderNavbarLinks marks dropdown toggle active when child link is current');
check(str_contains($renderedNav, 'data-bs-toggle="menu"'), 'renderNavbarLinks emits Bootstrap 6 data-bs-toggle="menu" trigger');
check(str_contains($renderedNav, '<div class="menu">'), 'renderNavbarLinks emits Bootstrap 6 .menu container');
check(str_contains($renderedNav, 'class="wikilink1 menu-item active"'), 'renderNavbarLinks marks active child .menu-item');
check(str_contains($renderedNav, '<div class="menu-header">More</div>'), 'renderNavbarLinks renders nested sub-label as .menu-header');
check(str_contains($renderedNav, '<div class="menu-divider"></div>'), 'renderNavbarLinks preserves linked parent item + .menu-divider');
check(!str_contains($renderedNav, '<li class="level2">'), 'renderNavbarLinks converts nested <ul> lists completely so navbar height never expands');

// Verify Issue #1: youarehere + breadcrumbs (trace) HTML output across all 5 config combinations + aria-current accuracy
if (!defined('DOKU_INC')) {
    define('DOKU_INC', $root . '/');
}
$GLOBALS['_test_show_breadcrumbs'] = 1;
if (!function_exists('tpl_getConf')) {
    function tpl_getConf($k) { return $k === 'showBreadcrumbs' ? $GLOBALS['_test_show_breadcrumbs'] : ''; }
}
if (!function_exists('bs6_tpl')) {
    function bs6_tpl() { return \viasnake\dokuwiki\template\bootstrap6\Template::getInstance(); }
}
if (!function_exists('bs6_icon')) {
    function bs6_icon(string $name, string $class = 'dw-icon') { return \viasnake\dokuwiki\template\bootstrap6\Icons::render($name, $class); }
}
if (!function_exists('wl')) {
    function wl($id = '') { return '/doku.php?id=' . urlencode((string) $id); }
}
if (!function_exists('p_get_first_heading')) {
    function p_get_first_heading($id) { return ucfirst(str_replace(':', ' ', (string) $id)); }
}
if (!function_exists('breadcrumbs')) {
    function breadcrumbs() { return ['start' => 'Start', 'guide:typography' => 'Typography']; }
}

$renderBreadcrumbsHtml = static function (int $show, int $yah, int $bc, string $pageId = 'guide:typography') use ($root): string {
    $GLOBALS['_test_show_breadcrumbs'] = $show;
    $GLOBALS['conf']['youarehere'] = $yah;
    $GLOBALS['conf']['breadcrumbs'] = $bc;
    $GLOBALS['conf']['start'] = 'start';
    $GLOBALS['lang']['youarehere'] = 'You are here: ';
    $GLOBALS['lang']['breadcrumb'] = 'Trace:';
    $GLOBALS['ID'] = $pageId;
    ob_start();
    require $root . '/tpl/breadcrumbs.php';
    return (string) ob_get_clean();
};

$bcBoth = $renderBreadcrumbsHtml(1, 1, 5);
check(
    str_contains($bcBoth, 'dw-breadcrumbs-youarehere') && str_contains($bcBoth, 'dw-breadcrumbs-trace'),
    'breadcrumbs.php renders BOTH youarehere and trace HTML when both are enabled'
);
check(
    str_contains($bcBoth, 'aria-current="page"') && str_contains($bcBoth, 'Typography'),
    'breadcrumbs.php marks current page with aria-current="page" when ID matches trace item'
);

$bcYahOnly = $renderBreadcrumbsHtml(1, 1, 0);
check(
    str_contains($bcYahOnly, 'dw-breadcrumbs-youarehere') && !str_contains($bcYahOnly, 'dw-breadcrumbs-trace'),
    'breadcrumbs.php renders ONLY youarehere HTML when breadcrumbs=0'
);

$bcTraceOnly = $renderBreadcrumbsHtml(1, 0, 5);
check(
    !str_contains($bcTraceOnly, 'dw-breadcrumbs-youarehere') && str_contains($bcTraceOnly, 'dw-breadcrumbs-trace'),
    'breadcrumbs.php renders ONLY trace HTML when youarehere=0'
);

check(trim($renderBreadcrumbsHtml(1, 0, 0)) === '', 'breadcrumbs.php renders empty HTML when both youarehere=0 and breadcrumbs=0');
check(trim($renderBreadcrumbsHtml(0, 1, 5)) === '', 'breadcrumbs.php renders empty HTML when showBreadcrumbs=0');

// Non-existent/unrecorded page must NOT falsely mark the last trace item as aria-current="page"
$bcNonExistent = $renderBreadcrumbsHtml(1, 0, 5, 'nonexistent:page');
check(
    str_contains($bcNonExistent, 'dw-breadcrumbs-trace') && !str_contains($bcNonExistent, 'aria-current="page"'),
    'breadcrumbs.php does not set aria-current="page" on last trace item when current $ID is not in trace'
);

echo "Passed: {$passes}, Failed: " . count($failures) . "\n";
exit(count($failures) === 0 ? 0 : 1);
