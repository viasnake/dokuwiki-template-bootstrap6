<?php

declare(strict_types=1);

namespace viasnake\dokuwiki\template\bootstrap6;

use dokuwiki\Extension\Event;
use dokuwiki\Menu\Item\AbstractItem;
use dokuwiki\Menu\PageMenu;
use dokuwiki\Menu\SiteMenu;
use dokuwiki\Menu\UserMenu;

/**
 * Core template service for the Bootstrap 6 DokuWiki template.
 *
 * @license Apache-2.0
 */
final class Template
{
    private static ?self $instance = null;

    private function __construct()
    {
    }

    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function getConf(string $key, mixed $default = null): mixed
    {
        $val = tpl_getConf($key);
        return $val === false ? $default : $val;
    }

    public function getBool(string $key, bool $default = false): bool
    {
        $val = $this->getConf($key, $default);
        return (bool) $val;
    }

    public function getString(string $key, string $default = ''): string
    {
        $val = $this->getConf($key, $default);
        return is_string($val) ? $val : (string) $default;
    }

    public function getChoice(string $key, array $allowed, string $default): string
    {
        $val = $this->getString($key, $default);
        return in_array($val, $allowed, true) ? $val : $default;
    }

    public function isLoggedIn(): bool
    {
        return !empty($_SERVER['REMOTE_USER']);
    }

    public function shouldShow(string $settingKey): bool
    {
        return match ($this->getString($settingKey, 'always')) {
            'always' => true,
            'logged' => $this->isLoggedIn(),
            default  => false,
        };
    }

    public function getStylePreset(): string
    {
        return $this->getChoice('stylePreset', ['modern', 'minimal', 'editorial', 'flatly', 'classic'], 'modern');
    }

    public function getAccentColor(): string
    {
        return $this->getChoice('accentColor', ['indigo', 'blue', 'teal', 'emerald', 'violet', 'amber', 'rose', 'slate'], 'indigo');
    }

    public function getCustomAccentColor(): string
    {
        $raw = trim($this->getString('customAccentColor'));
        if ($raw === '') {
            return '';
        }
        // Strict allowlist for safe CSS color literals (hex, rgb/hsl/oklch/lab/color-mix, named color)
        if (preg_match('/^(#[0-9a-fA-F]{3,8}|[a-zA-Z]{3,24}|(rgb|rgba|hsl|hsla|oklch|oklab|lch|lab)\([0-9a-zA-Z.%+\-\s\/,]+\))$/', $raw)) {
            return $raw;
        }
        return '';
    }

    public function getDefaultColorMode(): string
    {
        return $this->getChoice('defaultColorMode', ['auto', 'light', 'dark'], 'auto');
    }

    /**
     * Resolve the visitor's color mode server-side from the theme cookie (when switcher is enabled)
     * so <html style="color-scheme:..."> and <meta name="color-scheme"> match from byte zero.
     */
    public function getEffectiveColorMode(): string
    {
        if ($this->getBool('showColorModeSwitcher', true) && isset($_COOKIE['dw_bs6_theme'])) {
            $cookieVal = (string) $_COOKIE['dw_bs6_theme'];
            if (in_array($cookieVal, ['auto', 'light', 'dark'], true)) {
                return $cookieVal;
            }
        }
        return $this->getDefaultColorMode();
    }

    public function getNavbarStyle(): string
    {
        return $this->getChoice('navbarStyle', ['surface', 'dark', 'accent', 'transparent'], 'surface');
    }

    public function getContentSurface(): string
    {
        return $this->getChoice('contentSurface', ['clean', 'card', 'bordered'], 'clean');
    }

    public function getSidebarStyle(): string
    {
        return $this->getChoice('sidebarStyle', ['rail', 'minimal', 'card'], 'rail');
    }

    public function getReadingWidth(): string
    {
        return $this->getChoice('readingWidth', ['optimal', 'wide', 'full'], 'optimal');
    }

    public function getTableWidth(): string
    {
        return $this->getChoice('tableWidth', ['full', 'auto'], 'full');
    }

    public function getSearchStyle(): string
    {
        if (function_exists('actionOK') && !actionOK('search')) {
            return 'none';
        }
        if (!$this->shouldShow('showSearchForm')) {
            return 'none';
        }
        return $this->getChoice('searchStyle', ['dialog', 'inline', 'none'], 'dialog');
    }

    public function getPageToolsStyle(): string
    {
        if (!$this->shouldShow('showPageTools')) {
            return 'none';
        }
        return $this->getChoice('pageToolsStyle', ['compact', 'toolbar', 'none'], 'compact');
    }

    public function getFooterLayout(): string
    {
        return $this->getChoice('footerLayout', ['detailed', 'minimal', 'none'], 'detailed');
    }

    public function getContainerClass(): string
    {
        return match ($this->getChoice('containerWidth', ['standard', 'wide', 'fluid'], 'wide')) {
            'standard' => 'dw-container-standard',
            'fluid'    => 'dw-container-fluid',
            default    => 'dw-container-wide',
        };
    }

    /**
     * Build attributes for the root <html> element driving all CSS design tokens.
     */
    public function getHtmlAttributes(): string
    {
        global $conf, $lang;

        $effectiveColorMode = $this->getEffectiveColorMode();

        $attrs = [
            'lang'                       => (string) ($conf['lang'] ?? 'en'),
            'dir'                        => (string) ($lang['direction'] ?? 'ltr'),
            'data-bs-theme'              => $effectiveColorMode,
            'data-dw-theme-pref'         => $effectiveColorMode,
            'data-dw-default-color-mode' => $this->getDefaultColorMode(),
            'data-dw-color-switcher'     => $this->getBool('showColorModeSwitcher', true) ? '1' : '0',
            'data-bs6-preset'            => $this->getStylePreset(),
            'data-bs6-accent'            => $this->getAccentColor(),
            'data-bs6-navbar'            => $this->getNavbarStyle(),
            'data-bs6-surface'           => $this->getContentSurface(),
            'data-bs6-radius'            => $this->getChoice('borderRadius', ['sharp', 'default', 'rounded', 'pill'], 'default'),
            'data-bs6-font'              => $this->getChoice('fontFamily', ['sans', 'system', 'serif', 'mono'], 'sans'),
            'data-bs6-size'              => $this->getChoice('fontSize', ['compact', 'default', 'comfortable'], 'default'),
            'data-bs6-reading'           => $this->getReadingWidth(),
            'data-bs6-table-width'       => $this->getTableWidth(),
            'class'                      => 'no-js',
        ];

        $styles = [];
        if ($effectiveColorMode !== 'auto') {
            $styles[] = 'color-scheme:' . $effectiveColorMode;
        }
        $customColor = $this->getCustomAccentColor();
        if ($customColor !== '') {
            $styles[] = '--dw-accent:' . $customColor;
        }
        if (!empty($styles)) {
            $attrs['style'] = implode(';', $styles) . ';';
        }

        return buildAttributes($attrs);
    }

    public function getNavbarAttributes(): string
    {
        $classes = ['navbar', 'lg:navbar-expand', 'print:d-none'];

        $position = $this->getChoice('navbarPosition', ['sticky', 'fixed', 'static'], 'sticky');
        if ($position === 'sticky') {
            $classes[] = 'sticky-top';
        } elseif ($position === 'fixed') {
            $classes[] = 'fixed-top';
        }

        $navbarStyle = $this->getNavbarStyle();
        if ($this->getBool('navbarTranslucent', true) && $navbarStyle !== 'transparent') {
            $classes[] = 'navbar-translucent';
        }

        $attrs = [
            'id'                    => 'dw__navbar',
            'class'                 => implode(' ', $classes),
            'data-dw-navbar-style'  => $navbarStyle,
        ];

        if (
            in_array($navbarStyle, ['dark', 'accent'], true)
            || ($navbarStyle === 'surface' && $this->getStylePreset() === 'flatly')
        ) {
            $attrs['data-bs-theme'] = 'dark';
        }

        return buildAttributes($attrs);
    }

    public function getHomeUrl(): string
    {
        $custom = trim($this->getString('homePageURL'));
        return $custom !== '' ? $custom : wl();
    }

    public function getBrandLogoMode(): string
    {
        return $this->getChoice('brandLogoMode', ['wiki', 'image', 'icon', 'none'], 'wiki');
    }

    public function getBrandLogoIcon(): string
    {
        return $this->getChoice(
            'brandLogoIcon',
            ['book', 'journal-text', 'house', 'compass', 'globe', 'layers', 'code-slash', 'terminal', 'shield-check', 'bookmark', 'star', 'gear'],
            'book'
        );
    }

    /**
     * Resolve the logo URL for 'wiki' (standard DokuWiki logo) or 'image' (explicit brandLogoImage).
     */
    public function getBrandLogoUrl(): ?string
    {
        $mode = $this->getBrandLogoMode();

        if ($mode === 'wiki') {
            foreach ([':wiki:logo.svg', ':logo.svg', ':wiki:logo.png', ':logo.png'] as $mediaId) {
                if (is_file(mediaFN($mediaId))) {
                    return ml($mediaId);
                }
            }
            foreach (['lib/tpl/dokuwiki/images/logo.svg', 'lib/tpl/dokuwiki/images/logo.png'] as $coreLogo) {
                if (is_file(DOKU_INC . $coreLogo)) {
                    return DOKU_BASE . $coreLogo;
                }
            }
            return null;
        }

        if ($mode !== 'image') {
            return null;
        }

        $raw = trim($this->getString('brandLogoImage', ':wiki:logo.png'));
        if ($raw === '') {
            return null;
        }

        // Explicit external/root-relative URL (strictly allow http(s):// or single leading /)
        if (preg_match('#^(https?://|/[^/])[^\s<>"\']+$#i', $raw)) {
            return $raw;
        }

        // Explicit DokuWiki media ID (supports svg, png, webp, jpg, jpeg, gif, avif)
        $mediaId = cleanID($raw);
        if ($mediaId === '') {
            return null;
        }

        $ext = strtolower(pathinfo($mediaId, PATHINFO_EXTENSION));
        if (!in_array($ext, ['svg', 'png', 'webp', 'jpg', 'jpeg', 'gif', 'avif'], true)) {
            return null;
        }

        $canonicalId = ':' . ltrim($mediaId, ':');
        if (is_file(mediaFN($canonicalId))) {
            return ml($canonicalId);
        }

        return null;
    }

    public function getNavbarPage(): ?string
    {
        $pageName = trim($this->getString('navbarPage', 'navbar'));
        if ($pageName === '') {
            return null;
        }
        $found = page_findnearest($pageName);
        return $found ?: null;
    }

    public function getSidebarPage(string $side): ?string
    {
        global $conf, $ACT;

        if ($ACT !== 'show') {
            return null;
        }

        $pos = $this->getChoice('sidebarPosition', ['left', 'right', 'both', 'none'], 'left');
        if ($side === 'left' && !in_array($pos, ['left', 'both'], true)) {
            return null;
        }
        if ($side === 'right' && !in_array($pos, ['right', 'both'], true)) {
            return null;
        }

        $pageName = $side === 'left'
            ? (string) ($conf['sidebar'] ?? 'sidebar')
            : $this->getString('rightSidebar', 'rightsidebar');

        if ($pageName === '') {
            return null;
        }

        $found = page_findnearest($pageName);
        return $found ?: null;
    }

    public function hasLeftSidebar(): bool
    {
        return $this->getSidebarPage('left') !== null;
    }

    public function hasRightSidebar(): bool
    {
        return $this->getSidebarPage('right') !== null;
    }

    public function getPrimaryMobileSidebarSide(): ?string
    {
        if ($this->hasLeftSidebar()) {
            return 'left';
        }
        if ($this->hasRightSidebar()) {
            return 'right';
        }
        return null;
    }

    /**
     * Resolve structured TOC items for the current page via DokuWiki metadata / events.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getTocItems(): array
    {
        global $TOC, $ACT, $ID, $REV, $INFO, $conf;

        // Admin plugins (e.g. Configuration Manager, Advanced) use getTOC() as their primary navigation,
        // so keep admin TOCs available even when page TOCs are hidden via tocLayout='none'.
        if ($ACT !== 'admin' && $this->getChoice('tocLayout', ['aside', 'inline', 'none'], 'aside') === 'none') {
            return [];
        }

        $toc = [];
        if (is_array($TOC)) {
            $toc = $TOC;
        } elseif (($ACT === 'show' || str_starts_with((string) $ACT, 'export')) && !$REV && !empty($INFO['exists'])) {
            $meta = p_get_metadata($ID, '', METADATA_RENDER_USING_CACHE);
            $tocok = $meta['internal']['toc'] ?? true;
            $raw = $meta['description']['tableofcontents'] ?? null;
            if ($tocok && is_array($raw) && !empty($conf['tocminheads']) && count($raw) >= (int) $conf['tocminheads']) {
                $toc = $raw;
            }
        } elseif ($ACT === 'admin') {
            $plugin = plugin_getRequestAdminPlugin();
            if ($plugin) {
                $toc = $plugin->getTOC();
                $TOC = $toc;
            }
        }

        Event::createAndTrigger('TPL_TOC_RENDER', $toc, null, false);
        return is_array($toc) ? $toc : [];
    }

    /**
     * Render nested <ul> TOC markup suitable for Bootstrap 6 ScrollSpy.
     *
     * @param array<int, array<string, mixed>> $items
     */
    public function renderTocList(array $items): string
    {
        if (empty($items)) {
            return '';
        }

        $html = '<ul class="toc nav flex-column">';
        $minLevel = min(array_map(static fn($i) => (int) ($i['level'] ?? 1), $items));
        $hasHashLinks = false;
        foreach ($items as $item) {
            if (empty($item['link']) || str_starts_with((string) $item['link'], '#')) {
                $hasHashLinks = true;
                break;
            }
        }

        foreach (array_values($items) as $idx => $item) {
            $level = max(0, (int) ($item['level'] ?? $minLevel) - $minLevel);
            $hasExplicitLink = !empty($item['link']);
            $rawHref = $hasExplicitLink
                ? (string) $item['link']
                : '#' . ltrim((string) ($item['hid'] ?? ''), '#');
            // DokuWiki's wl() returns HTML-encoded '&amp;' by default; disable double-encoding
            // so admin plugin TOC links (e.g. plugin:advanced) are not broken into '&amp;amp;'.
            $safeHref = htmlspecialchars($rawHref, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8', false);
            $title = hsc((string) ($item['title'] ?? ''));
            $indent = $level > 0 ? ' style="padding-inline-start:' . ($level * 0.85) . 'rem"' : '';

            $isActive = false;
            $isCurrentPage = false;
            if ($hasHashLinks && (!$hasExplicitLink || str_starts_with($rawHref, '#'))) {
                $isActive = ($idx === 0);
            } elseif ($hasExplicitLink && !str_starts_with($rawHref, '#')) {
                $isCurrentPage = $this->isCurrentTocLink($rawHref);
                $isActive = $isCurrentPage;
            }

            $linkClass = $isActive ? 'nav-link active' : 'nav-link';
            $ariaCurrent = $isCurrentPage ? ' aria-current="page"' : '';

            $html .= '<li class="nav-item"' . $indent . '>';
            $html .= '<a class="' . $linkClass . '" href="' . $safeHref . '"' . $ariaCurrent . '>' . $title . '</a>';
            $html .= '</li>';
        }

        $html .= '</ul>';
        return $html;
    }

    /**
     * Check whether an external/admin TOC link matches the active request query parameters.
     */
    private function isCurrentTocLink(string $rawHref): bool
    {
        global $ID;

        $decoded = html_entity_decode($rawHref, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $query = (string) parse_url($decoded, PHP_URL_QUERY);
        if ($query === '' || empty($_GET)) {
            return false;
        }

        parse_str($query, $linkParams);
        if (empty($linkParams)) {
            return false;
        }

        foreach ($linkParams as $key => $val) {
            if ($key === 'sectok') {
                continue;
            }
            if (is_array($val)) {
                return false;
            }
            if ($key === 'id') {
                $actual = $_GET['id'] ?? ($ID ?? null);
            } else {
                $actual = $_GET[$key] ?? null;
            }
            if ($actual === null || is_array($actual) || (string) $actual !== (string) $val) {
                return false;
            }
        }

        return true;
    }

    /**
     * Mark wiki links matching the current page ID with aria-current="page" server-side
     * so active sidebar/navbar styling renders immediately without waiting for DokuWiki JS.
     */
    public function markCurrentLinks(string $html): string
    {
        global $ID;
        $currentId = (string) ($ID ?? '');
        if ($currentId === '' || $html === '') {
            return $html;
        }

        $escaped = preg_quote(hsc($currentId), '/');
        return preg_replace(
            '/<a\b(?![^>]*\baria-current=)([^>]*\bdata-wiki-id="' . $escaped . '"[^>]*)>/i',
            '<a$1 aria-current="page">',
            $html
        ) ?? $html;
    }

    /**
     * Render wiki-driven navbar HTML with SSR Bootstrap 6 dropdown menus for nested lists.
     * Any top-level `<li>` containing a nested `<ul>` is converted to a native Bootstrap 6
     * `[data-bs-toggle="menu"]` trigger + `.menu` container (zero JS flash, zero layout shift).
     */
    public function renderNavbarLinks(string $html): string
    {
        $html = $this->markCurrentLinks($html);
        if ($html === '' || stripos($html, '<ul') === false || !class_exists(\DOMDocument::class)) {
            return $html;
        }

        $prevErrors = libxml_use_internal_errors(true);
        $dom = new \DOMDocument('1.0', 'UTF-8');
        $loaded = $dom->loadHTML(
            '<?xml encoding="UTF-8"><div id="dw-bs6-nav-root">' . $html . '</div>',
            LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
        );
        libxml_clear_errors();
        libxml_use_internal_errors($prevErrors);

        if (!$loaded) {
            return $html;
        }

        $root = $dom->getElementById('dw-bs6-nav-root');
        if (!$root instanceof \DOMElement) {
            return $html;
        }

        $chevronSvg = Icons::render('chevron-down', 'dw-icon dw-nav-caret');

        foreach (iterator_to_array($root->childNodes) as $child) {
            if (!$child instanceof \DOMElement || strtolower($child->tagName) !== 'ul') {
                continue;
            }
            $this->transformNavbarList($dom, $child, $chevronSvg);
        }

        $out = '';
        foreach ($root->childNodes as $node) {
            $out .= $dom->saveHTML($node);
        }
        return $out;
    }

    private function transformNavbarList(\DOMDocument $dom, \DOMElement $ul, string $chevronSvg): void
    {
        foreach (iterator_to_array($ul->childNodes) as $li) {
            if (!$li instanceof \DOMElement || strtolower($li->tagName) !== 'li') {
                continue;
            }

            $nestedUl = null;
            $labelContainer = null;
            foreach ($li->childNodes as $child) {
                if (!$child instanceof \DOMElement) {
                    continue;
                }
                $tag = strtolower($child->tagName);
                if ($tag === 'ul' && $nestedUl === null) {
                    $nestedUl = $child;
                } elseif ($tag === 'div' && $labelContainer === null) {
                    $labelContainer = $child;
                }
            }

            if ($nestedUl === null) {
                continue;
            }

            $labelText = trim($labelContainer !== null ? $labelContainer->textContent : '');
            $parentLink = null;
            if ($labelContainer !== null) {
                $links = $labelContainer->getElementsByTagName('a');
                if ($links->length > 0 && $links->item(0) instanceof \DOMElement) {
                    $parentLink = $links->item(0);
                    if ($labelText === '') {
                        $labelText = trim($parentLink->textContent);
                    }
                }
            }
            if ($labelText === '') {
                $labelText = $this->lang('menu');
            }

            $hasActiveChild = false;
            foreach ($nestedUl->getElementsByTagName('a') as $nestedA) {
                if ($nestedA instanceof \DOMElement && $nestedA->getAttribute('aria-current') === 'page') {
                    $hasActiveChild = true;
                    break;
                }
            }
            if ($parentLink !== null && $parentLink->getAttribute('aria-current') === 'page') {
                $hasActiveChild = true;
            }

            // Build native Bootstrap 6 menu trigger button
            $btn = $dom->createElement('button');
            $btn->setAttribute('type', 'button');
            $btn->setAttribute('class', 'dw-nav-dropdown-toggle' . ($hasActiveChild ? ' active' : ''));
            $btn->setAttribute('data-bs-toggle', 'menu');
            $btn->setAttribute('data-bs-placement', 'bottom-start');
            $btn->setAttribute('aria-expanded', 'false');

            $labelSpan = $dom->createElement('span');
            $labelSpan->appendChild($dom->createTextNode($labelText));
            $btn->appendChild($labelSpan);

            $caretFrag = $dom->createDocumentFragment();
            if (@$caretFrag->appendXML($chevronSvg)) {
                $btn->appendChild($caretFrag);
            }

            // Build native Bootstrap 6 .menu container
            $menu = $dom->createElement('div');
            $menu->setAttribute('class', 'menu');

            if ($parentLink !== null) {
                $clonedParent = $parentLink->cloneNode(true);
                if ($clonedParent instanceof \DOMElement) {
                    $this->decorateMenuLink($clonedParent);
                    $menu->appendChild($clonedParent);
                    $divider = $dom->createElement('div');
                    $divider->setAttribute('class', 'menu-divider');
                    $menu->appendChild($divider);
                }
            }

            $this->populateMenuFromList($dom, $menu, $nestedUl);

            while ($li->firstChild !== null) {
                $li->removeChild($li->firstChild);
            }
            $existingClass = trim($li->getAttribute('class'));
            $li->setAttribute('class', trim($existingClass . ' dw-nav-dropdown'));
            $li->appendChild($btn);
            $li->appendChild($menu);
        }
    }

    private function populateMenuFromList(\DOMDocument $dom, \DOMElement $menu, \DOMElement $ul): void
    {
        foreach ($ul->childNodes as $li) {
            if (!$li instanceof \DOMElement || strtolower($li->tagName) !== 'li') {
                continue;
            }

            $subUl = null;
            $labelDiv = null;
            foreach ($li->childNodes as $child) {
                if (!$child instanceof \DOMElement) {
                    continue;
                }
                $tag = strtolower($child->tagName);
                if ($tag === 'ul' && $subUl === null) {
                    $subUl = $child;
                } elseif ($tag === 'div' && $labelDiv === null) {
                    $labelDiv = $child;
                }
            }

            $sourceEl = $labelDiv ?? $li;
            $anchor = null;
            foreach ($sourceEl->getElementsByTagName('a') as $a) {
                if ($a instanceof \DOMElement) {
                    $anchor = $a;
                    break;
                }
            }

            if ($anchor !== null) {
                $cloned = $anchor->cloneNode(true);
                if ($cloned instanceof \DOMElement) {
                    $this->decorateMenuLink($cloned);
                    $menu->appendChild($cloned);
                }
            } else {
                $text = trim($sourceEl->textContent);
                if ($text !== '') {
                    $header = $dom->createElement('div');
                    $header->setAttribute('class', 'menu-header');
                    $header->appendChild($dom->createTextNode($text));
                    $menu->appendChild($header);
                }
            }

            if ($subUl !== null) {
                $this->populateMenuFromList($dom, $menu, $subUl);
            }
        }
    }

    private function decorateMenuLink(\DOMElement $a): void
    {
        $cls = trim($a->getAttribute('class'));
        $parts = $cls !== '' ? preg_split('/\s+/', $cls) ?: [] : [];
        if (!in_array('menu-item', $parts, true)) {
            $parts[] = 'menu-item';
        }
        if ($a->getAttribute('aria-current') === 'page' && !in_array('active', $parts, true)) {
            $parts[] = 'active';
        }
        $a->setAttribute('class', implode(' ', $parts));
    }

    /**
     * @return AbstractItem[]
     */
    public function getSiteMenuItems(): array
    {
        return (new SiteMenu())->getItems();
    }

    /**
     * @return AbstractItem[]
     */
    public function getPageMenuItems(): array
    {
        return (new PageMenu())->getItems();
    }

    /**
     * Split page menu items into the primary action (edit/create/show/source) and secondary items.
     *
     * @return array{primary: ?AbstractItem, secondary: AbstractItem[]}
     */
    public function getSplitPageMenuItems(): array
    {
        $primary = null;
        $secondary = [];
        foreach ($this->getPageMenuItems() as $item) {
            $type = $item->getType();
            if ($primary === null && in_array($type, ['edit', 'create', 'show', 'source'], true)) {
                $primary = $item;
            } elseif ($type !== 'top') {
                $secondary[] = $item;
            }
        }
        return ['primary' => $primary, 'secondary' => $secondary];
    }

    public function getPrimaryPageMenuItem(): ?AbstractItem
    {
        return $this->getSplitPageMenuItems()['primary'];
    }

    /**
     * Whether the optional Add New Page navbar dropdown should render
     * (Bootstrap 3 migration compatibility for plugin:addnewpage).
     */
    public function canShowAddNewPage(): bool
    {
        global $ACT;

        if ($ACT !== 'show') {
            return false;
        }
        if (!$this->shouldShow('showAddNewPage')) {
            return false;
        }
        return function_exists('plugin_isdisabled') && !plugin_isdisabled('addnewpage');
    }

    /**
     * Render the addnewpage plugin form for navbar integration while preventing
     * side-effects from plugins that hook page ID metadata (e.g., struct).
     */
    public function renderAddNewPageForm(): string
    {
        if (!$this->canShowAddNewPage()) {
            return '';
        }
        if (!function_exists('p_render') || !function_exists('p_get_instructions')) {
            return '';
        }

        global $ID, $INFO;
        $hadInfoId = is_array($INFO) && array_key_exists('id', $INFO);
        $prevInfoId = $hadInfoId ? $INFO['id'] : null;

        try {
            if (is_array($INFO)) {
                $INFO['id'] = ((string) $ID) . '_nostruct';
            }
            $info = [];
            $html = p_render('xhtml', p_get_instructions('{{NEWPAGE}}'), $info);
            return is_string($html) ? $html : '';
        } finally {
            if (is_array($INFO)) {
                if ($hadInfoId) {
                    $INFO['id'] = $prevInfoId;
                } else {
                    unset($INFO['id']);
                }
            }
        }
    }

    /**
     * @return AbstractItem[]
     */
    public function getUserMenuItems(): array
    {
        global $conf;
        if (empty($conf['useacl'])) {
            return [];
        }
        $items = (new UserMenu())->getItems();
        if ($this->getBool('hideLoginLink') && !$this->isLoggedIn()) {
            $items = array_values(array_filter(
                $items,
                static fn(AbstractItem $item) => $item->getType() !== 'login'
            ));
        }
        return $items;
    }

    /**
     * Render a DokuWiki Menu item as a Bootstrap 6 .menu-item link.
     */
    public function renderMenuLink(AbstractItem $item, string $extraClass = 'menu-item'): string
    {
        $attrs = $item->getLinkAttributes($extraClass . ' dw-action-');
        $attrs['class'] = trim(($attrs['class'] ?? '') . ' d-flex align-items-center gap-2');
        $icon = Icons::forMenuItem($item);
        return '<a ' . buildAttributes($attrs) . '>' . $icon . '<span>' . hsc($item->getLabel()) . '</span></a>';
    }

    /**
     * Build hierarchical "You are here" breadcrumb items (`$conf['youarehere']`).
     *
     * @return array<int, array{href: string, label: string, current: bool}>
     */
    public function getYouAreHereItems(): array
    {
        global $conf, $ID;

        if (!$this->getBool('showBreadcrumbs', true) || empty($conf['youarehere'])) {
            return [];
        }

        $items = [];
        $parts = explode(':', (string) $ID);
        $start = (string) ($conf['start'] ?? 'start');

        $items[] = [
            'href'    => wl($start),
            'label'   => p_get_first_heading($start) ?: $start,
            'current' => ($ID === $start),
        ];

        $path = '';
        $count = count($parts);
        $prevTarget = $start;
        $resolver = class_exists(\dokuwiki\File\PageResolver::class)
            ? new \dokuwiki\File\PageResolver((string) $ID)
            : null;
        foreach ($parts as $idx => $part) {
            if ($part === '' || ($idx === 0 && $part === $start && $count === 1)) {
                continue;
            }
            $path = $path === '' ? $part : $path . ':' . $part;
            $isLast = ($idx === $count - 1);
            if ($isLast) {
                $target = $path;
            } elseif ($resolver !== null) {
                $target = $resolver->resolveId($path . ':');
            } else {
                $target = $path . ':' . $start;
            }

            if ($isLast && $idx > 0 && $prevTarget === $target) {
                $items[count($items) - 1]['current'] = true;
                break;
            }

            $label = p_get_first_heading($target) ?: $part;
            $items[] = [
                'href'    => wl($target),
                'label'   => $label,
                'current' => $isLast,
            ];
            $prevTarget = $target;
        }

        return $items;
    }

    /**
     * Build recently-visited "Trace" breadcrumb items (`$conf['breadcrumbs']`).
     *
     * @return array<int, array{href: string, label: string, current: bool}>
     */
    public function getTraceItems(): array
    {
        global $conf, $ID;

        if (!$this->getBool('showBreadcrumbs', true) || empty($conf['breadcrumbs'])) {
            return [];
        }

        $items = [];
        foreach (breadcrumbs() as $id => $name) {
            $items[] = [
                'href'    => wl($id),
                'label'   => (string) $name,
                'current' => ((string) $id === (string) $ID),
            ];
        }

        return $items;
    }

    public function getPermalink(): string
    {
        global $ID, $INFO;
        $rev = !empty($INFO['rev']) ? $INFO['rev'] : (!empty($INFO['lastmod']) ? $INFO['lastmod'] : null);
        return wl($ID, $rev ? ['rev' => $rev] : [], true, '&');
    }

    public function getFeedUrl(): string
    {
        global $ID;
        $ns = getNS($ID);
        return DOKU_URL . 'feed.php' . ($ns ? '?ns=' . rawurlencode($ns) : '');
    }

    /**
     * Return structured license metadata from DokuWiki's $license config without legacy bitmap buttons.
     *
     * @return array{name: string, url: string, intro: string}|null
     */
    public function getLicenseInfo(): ?array
    {
        global $conf, $license, $lang;

        $key = (string) ($conf['license'] ?? '');
        if ($key === '' || empty($license[$key]) || !is_array($license[$key])) {
            return null;
        }

        $lic = $license[$key];
        return [
            'name'  => (string) ($lic['name'] ?? $key),
            'url'   => (string) ($lic['url'] ?? ''),
            'intro' => trim(strip_tags((string) ($lang['license'] ?? ''))),
        ];
    }

    public function getBodyClasses(): string
    {
        $raw = implode(' ', [
            tpl_classes(),
            'dokuwiki',
            'tpl_bootstrap6',
            'dw-preset-' . $this->getStylePreset(),
            'dw-surface-' . $this->getContentSurface(),
            $this->getChoice('navbarPosition', ['sticky', 'fixed', 'static'], 'sticky') === 'fixed'
                ? 'dw-navbar-fixed'
                : '',
        ]);

        $tokens = preg_split('/\s+/', trim($raw)) ?: [];
        return implode(' ', array_values(array_unique(array_filter($tokens))));
    }

    public function lang(string $key): string
    {
        return tpl_getLang($key) ?: $key;
    }
}
