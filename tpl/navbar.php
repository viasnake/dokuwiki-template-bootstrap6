<?php
/**
 * Modern Bootstrap 6 Header / Navbar with optional wiki-driven top links,
 * Ctrl+K Command Search trigger (or inline search), Menus, and Drawer navigation.
 *
 * @license Apache-2.0
 */

if (!defined('DOKU_INC')) {
    die();
}

global $conf, $lang, $ID, $QUERY, $INFO, $ACT;

$tpl = bs6_tpl();
$brandLogoMode = $tpl->getBrandLogoMode();
$logoUrl = $tpl->getBrandLogoUrl();
$navbarPage = $tpl->getNavbarPage();
$siteItems = $tpl->shouldShow('showSiteTools') ? $tpl->getSiteMenuItems() : [];
$userItems = $tpl->getUserMenuItems();
$primaryPageItem = (!empty($ACT) && $tpl->getBool('showNavbarEditAction', false) && $tpl->shouldShow('showPageTools')) ? $tpl->getPrimaryPageMenuItem() : null;
$addNewPageHtml = $tpl->canShowAddNewPage() ? $tpl->renderAddNewPageForm() : '';
$hasMobileSidebar = $tpl->getPrimaryMobileSidebarSide() !== null;
$searchStyle = $tpl->getSearchStyle();
$showColorSwitcher = $tpl->getBool('showColorModeSwitcher', true);
?>
<nav <?php echo $tpl->getNavbarAttributes(); ?> aria-label="<?php echo hsc($tpl->lang('navigation')); ?>">
    <div class="<?php echo hsc($tpl->getContainerClass()); ?> d-flex align-items-center justify-content-between gap-2">
        <div class="d-flex align-items-center gap-2 min-w-0">
            <?php if ($hasMobileSidebar): ?>
                <button
                    class="dw-nav-icon-btn lg:d-none flex-shrink-0"
                    type="button"
                    data-bs-toggle="drawer"
                    data-bs-target="#dw__sidebar_drawer"
                    aria-controls="dw__sidebar_drawer"
                    aria-label="<?php echo hsc($tpl->lang('sidebar_toggle')); ?>"
                >
                    <?php echo bs6_icon('layout-sidebar'); ?>
                </button>
            <?php endif; ?>

            <a class="navbar-brand" href="<?php echo hsc($tpl->getHomeUrl()); ?>" accesskey="h" title="<?php echo hsc($conf['title']); ?> [H]">
                <?php if (in_array($brandLogoMode, ['wiki', 'image'], true) && $logoUrl !== null): ?>
                    <img id="dw__logo" class="flex-shrink-0" src="<?php echo hsc($logoUrl); ?>" height="30" alt="" />
                <?php elseif ($brandLogoMode === 'icon'): ?>
                    <span class="dw-brand-mark" data-dw-icon="<?php echo hsc($tpl->getBrandLogoIcon()); ?>" aria-hidden="true"><?php echo bs6_icon($tpl->getBrandLogoIcon()); ?></span>
                <?php endif; ?>
                <span class="d-flex flex-column min-w-0">
                    <span id="dw__title"><?php echo hsc($conf['title']); ?></span>
                    <?php if (!empty($conf['tagline'])): ?>
                        <span class="dw-tagline d-none xl:d-block"><?php echo hsc($conf['tagline']); ?></span>
                    <?php endif; ?>
                </span>
            </a>
        </div>

        <div class="d-flex align-items-center gap-1 lg:d-none flex-shrink-0">
            <?php if ($searchStyle === 'dialog'): ?>
                <button
                    type="button"
                    class="dw-nav-icon-btn"
                    data-bs-toggle="dialog"
                    data-bs-target="#dw__search_dialog"
                    aria-label="<?php echo hsc($lang['btn_search']); ?>"
                >
                    <?php echo bs6_icon('search'); ?>
                </button>
            <?php endif; ?>

            <button
                class="btn-icon btn-text navbar-toggler"
                type="button"
                data-bs-toggle="drawer"
                data-bs-target="#dw__navbar_drawer"
                aria-controls="dw__navbar_drawer"
                aria-label="<?php echo hsc($tpl->lang('menu')); ?>"
            >
                <span class="navbar-toggler-icon" aria-hidden="true"></span>
            </button>
        </div>

        <dialog class="drawer drawer-end" id="dw__navbar_drawer" aria-labelledby="dw__navbar_drawer_label">
            <div class="drawer-header">
                <h5 class="drawer-title" id="dw__navbar_drawer_label"><?php echo hsc($conf['title']); ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="drawer" aria-label="<?php echo hsc($tpl->lang('close')); ?>"></button>
            </div>

            <div class="drawer-body">
                <div class="dw-navbar-shell">
                    <?php if ($navbarPage !== null): ?>
                        <?php
                            ob_start();
                            tpl_include_page($navbarPage, true, true);
                            $navbarLinksHtml = $tpl->renderNavbarLinks((string) ob_get_clean());
                        ?>
                        <div class="dw-navbar-links">
                            <?php echo $navbarLinksHtml; ?>
                        </div>
                    <?php endif; ?>

                    <div class="dw-navbar-controls">
                        <?php if ($searchStyle === 'dialog'): ?>
                            <button
                                type="button"
                                class="dw-search-trigger"
                                data-bs-toggle="dialog"
                                data-bs-target="#dw__search_dialog"
                                aria-label="<?php echo hsc($lang['btn_search']); ?>"
                            >
                                <span class="d-inline-flex align-items-center gap-2">
                                    <?php echo bs6_icon('search'); ?>
                                    <span><?php echo hsc($tpl->lang('search_placeholder')); ?></span>
                                </span>
                                <kbd class="dw-kbd d-none lg:d-inline-block" data-dw-shortcut-kbd>Ctrl K</kbd>
                            </button>
                        <?php elseif ($searchStyle === 'inline'): ?>
                            <form
                                action="<?php echo wl(); ?>"
                                accept-charset="utf-8"
                                class="dw-navbar-search search"
                                id="dw__search"
                                method="get"
                                role="search"
                            >
                                <input type="hidden" name="do" value="search" />
                                <input type="hidden" name="id" value="<?php echo hsc($ID); ?>" />
                                <div class="dw-search-box">
                                    <input
                                        id="qsearch__in"
                                        type="search"
                                        name="q"
                                        value="<?php echo hsc($QUERY ?? ''); ?>"
                                        class="edit"
                                        accesskey="f"
                                        placeholder="<?php echo hsc($tpl->lang('search_placeholder')); ?>"
                                        aria-label="<?php echo hsc($lang['btn_search']); ?>"
                                        autocomplete="off"
                                    />
                                    <button class="dw-search-submit" type="submit" title="<?php echo hsc($lang['btn_search']); ?>">
                                        <?php echo bs6_icon('search'); ?>
                                    </button>
                                </div>
                                <div id="qsearch__out" class="ajax_qsearch JSpopup" aria-live="polite"></div>
                            </form>
                        <?php endif; ?>

                        <ul class="nav navbar-nav flex-column lg:flex-row align-items-stretch lg:align-items-center gap-1">
                            <?php tpl_includeFile('navbar_items.html'); ?>
                            <?php if ($addNewPageHtml !== ''): ?>
                                <li class="nav-item" id="dw__addnewpage">
                                    <button
                                        class="nav-link w-100 justify-content-between lg:justify-content-center"
                                        type="button"
                                        data-bs-toggle="menu"
                                        data-bs-placement="bottom-end"
                                        data-bs-auto-close="outside"
                                        aria-expanded="false"
                                        aria-label="<?php echo hsc($tpl->lang('add_new_page')); ?>"
                                        title="<?php echo hsc($tpl->lang('add_new_page')); ?>"
                                    >
                                        <span class="d-inline-flex align-items-center gap-2">
                                            <?php echo bs6_icon('file-earmark-plus'); ?>
                                            <span class="lg:d-none"><?php echo hsc($tpl->lang('add_new_page')); ?></span>
                                        </span>
                                        <span class="lg:d-none d-inline-flex align-items-center"><?php echo bs6_icon('chevron-down', 'dw-nav-caret'); ?></span>
                                    </button>
                                    <div class="menu dw-addnewpage-menu">
                                        <div class="menu-header d-none lg:d-flex align-items-center gap-2">
                                            <?php echo bs6_icon('file-earmark-plus'); ?>
                                            <span><?php echo hsc($tpl->lang('add_new_page')); ?></span>
                                        </div>
                                        <?php echo $addNewPageHtml; ?>
                                    </div>
                                </li>
                            <?php endif; ?>

                            <?php if ($primaryPageItem !== null): ?>
                                <?php
                                    $primaryNavAttrs = $primaryPageItem->getLinkAttributes('nav-link w-100 justify-content-start lg:justify-content-center dw-nav-page-action dw-action-');
                                    unset($primaryNavAttrs['accesskey']);
                                ?>
                                <li class="nav-item">
                                    <a <?php echo buildAttributes($primaryNavAttrs); ?>>
                                        <span class="d-inline-flex align-items-center gap-2">
                                            <?php echo \viasnake\dokuwiki\template\bootstrap6\Icons::forMenuItem($primaryPageItem); ?>
                                            <span class="lg:d-none"><?php echo hsc($primaryPageItem->getLabel()); ?></span>
                                        </span>
                                    </a>
                                </li>
                            <?php endif; ?>

                            <?php if (!empty($siteItems)): ?>
                                <li class="nav-item">
                                    <button
                                        class="nav-link w-100 justify-content-between lg:justify-content-center"
                                        type="button"
                                        data-bs-toggle="menu"
                                        data-bs-placement="bottom-end"
                                        aria-expanded="false"
                                        title="<?php echo hsc($tpl->lang('site_tools')); ?>"
                                    >
                                        <span class="d-inline-flex align-items-center gap-2">
                                            <?php echo bs6_icon('sliders'); ?>
                                            <span class="lg:d-none"><?php echo hsc($tpl->lang('site_tools')); ?></span>
                                        </span>
                                        <span class="lg:d-none d-inline-flex align-items-center"><?php echo bs6_icon('chevron-down', 'dw-nav-caret'); ?></span>
                                    </button>
                                    <div class="menu">
                                        <div class="menu-header"><?php echo hsc($tpl->lang('site_tools')); ?></div>
                                        <?php foreach ($siteItems as $item): ?>
                                            <?php echo $tpl->renderMenuLink($item); ?>
                                        <?php endforeach; ?>
                                    </div>
                                </li>
                            <?php endif; ?>

                            <?php if ($showColorSwitcher): ?>
                                <?php
                                    $effectiveColorMode = $tpl->getEffectiveColorMode();
                                    $themeIndicatorIcon = match ($effectiveColorMode) {
                                        'light' => 'sun',
                                        'dark'  => 'moon-stars',
                                        default => 'circle-half',
                                    };
                                ?>
                                <li class="nav-item">
                                    <button
                                        class="nav-link w-100 justify-content-between lg:justify-content-center"
                                        type="button"
                                        data-bs-toggle="menu"
                                        data-bs-placement="bottom-end"
                                        aria-expanded="false"
                                        aria-label="<?php echo hsc($tpl->lang('color_mode')); ?>"
                                        title="<?php echo hsc($tpl->lang('color_mode')); ?>"
                                    >
                                        <span class="d-inline-flex align-items-center gap-2">
                                            <span data-dw-theme-indicator><?php echo bs6_icon($themeIndicatorIcon); ?></span>
                                            <span class="lg:d-none"><?php echo hsc($tpl->lang('color_mode')); ?></span>
                                        </span>
                                        <span class="lg:d-none d-inline-flex align-items-center"><?php echo bs6_icon('chevron-down', 'dw-nav-caret'); ?></span>
                                    </button>
                                    <div class="menu">
                                        <div class="menu-header"><?php echo hsc($tpl->lang('color_mode')); ?></div>
                                        <button type="button" class="menu-item d-flex align-items-center gap-2<?php echo $effectiveColorMode === 'light' ? ' active' : ''; ?>" data-bs-theme-value="light" aria-pressed="<?php echo $effectiveColorMode === 'light' ? 'true' : 'false'; ?>">
                                            <?php echo bs6_icon('sun'); ?>
                                            <span><?php echo hsc($tpl->lang('color_mode_light')); ?></span>
                                        </button>
                                        <button type="button" class="menu-item d-flex align-items-center gap-2<?php echo $effectiveColorMode === 'dark' ? ' active' : ''; ?>" data-bs-theme-value="dark" aria-pressed="<?php echo $effectiveColorMode === 'dark' ? 'true' : 'false'; ?>">
                                            <?php echo bs6_icon('moon-stars'); ?>
                                            <span><?php echo hsc($tpl->lang('color_mode_dark')); ?></span>
                                        </button>
                                        <button type="button" class="menu-item d-flex align-items-center gap-2<?php echo $effectiveColorMode === 'auto' ? ' active' : ''; ?>" data-bs-theme-value="auto" aria-pressed="<?php echo $effectiveColorMode === 'auto' ? 'true' : 'false'; ?>">
                                            <?php echo bs6_icon('circle-half'); ?>
                                            <span><?php echo hsc($tpl->lang('color_mode_auto')); ?></span>
                                        </button>
                                    </div>
                                </li>
                            <?php endif; ?>
                        </ul>

                        <?php if (!empty($userItems)): ?>
                            <div class="dw-nav-divider" aria-hidden="true"></div>
                            <div class="d-flex flex-column lg:flex-row lg:align-items-center gap-2">
                                <?php if ($tpl->isLoggedIn()): ?>
                                    <div>
                                        <button
                                            class="nav-link w-100 justify-content-between lg:justify-content-center"
                                            type="button"
                                            data-bs-toggle="menu"
                                            data-bs-placement="bottom-end"
                                            aria-expanded="false"
                                        >
                                            <span class="d-inline-flex align-items-center gap-2">
                                                <?php echo bs6_icon('person-circle'); ?>
                                                <span><?php echo hsc($INFO['userinfo']['name'] ?? ($_SERVER['REMOTE_USER'] ?? '')); ?></span>
                                            </span>
                                            <span class="lg:d-none d-inline-flex align-items-center"><?php echo bs6_icon('chevron-down', 'dw-nav-caret'); ?></span>
                                        </button>
                                        <div class="menu">
                                            <div class="menu-header"><?php echo hsc($_SERVER['REMOTE_USER'] ?? ''); ?></div>
                                            <?php foreach ($userItems as $item): ?>
                                                <?php echo $tpl->renderMenuLink($item); ?>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <?php foreach ($userItems as $item): ?>
                                        <?php
                                            $isLogin = $item->getType() === 'login';
                                            $btnClass = $isLogin ? 'dw-nav-primary-btn' : 'dw-nav-ghost-btn';
                                            $attrs = $item->getLinkAttributes($btnClass . ' dw-action-');
                                        ?>
                                        <a <?php echo buildAttributes($attrs); ?>>
                                            <?php echo \viasnake\dokuwiki\template\bootstrap6\Icons::forMenuItem($item); ?>
                                            <span><?php echo hsc($item->getLabel()); ?></span>
                                        </a>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </dialog>
    </div>
</nav>
