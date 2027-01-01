<?php

declare(strict_types=1);

/**
 * DokuWiki Bootstrap 6 Template - Modern Editorial Documentation Layout
 *
 * @license Apache-2.0
 * @link    https://github.com/viasnake/dokuwiki-template-bootstrap6
 */

if (!defined('DOKU_INC')) {
    die();
}

require_once __DIR__ . '/tpl_functions.php';

global $conf, $lang, $ID, $ACT;

$tpl = bs6_tpl();
$hasLeft = $tpl->hasLeftSidebar();
$hasRight = $tpl->hasRightSidebar();
$sidebarCollapsible = $tpl->getBool('sidebarCollapsible', false);
$tocCollapsible = $tpl->getBool('tocCollapsible', false);
$tocLayout = $tpl->getChoice('tocLayout', ['aside', 'inline', 'none'], 'aside');
$effectiveTocLayout = ($ACT === 'admin' && $tocLayout === 'none') ? 'aside' : $tocLayout;
$surfaceClass = 'dw-surface-' . $tpl->getContentSurface();
$isWideWorkspace = in_array((string) $ACT, ['admin', 'edit', 'preview', 'draft', 'recover', 'conflict', 'locked', 'diff', 'revisions', 'recent', 'media', 'search'], true);
if ($isWideWorkspace) {
    $surfaceClass .= ' dw-workspace-wide';
}

// Buffer page content so TOC metadata is always populated before rendering layout columns
ob_start();
tpl_content(false);
$pageContent = (string) ob_get_clean();

$tocItems = $tpl->getTocItems();
$hasAsideToc = ($effectiveTocLayout === 'aside' && !$hasRight && !empty($tocItems));
$hasInlineToc = (($effectiveTocLayout === 'inline' || ($effectiveTocLayout === 'aside' && $hasRight)) && !empty($tocItems));
$hasRightCol = $hasRight || $hasAsideToc;

// Resolve breadcrumbs before any HTML output because DokuWiki's breadcrumbs() may lazily open the session
$youAreHere = $tpl->getYouAreHereItems();
$trace = $tpl->getTraceItems();

$gridClasses = ['dw-layout-grid'];
if ($hasLeft) {
    $gridClasses[] = 'has-left';
}
if ($hasRightCol) {
    $gridClasses[] = 'has-right-col';
}
?><!DOCTYPE html>
<html <?php echo $tpl->getHtmlAttributes(); ?>>
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <?php require __DIR__ . '/tpl/head-theme-init.php'; ?>
    <title><?php tpl_pagetitle(); ?> [<?php echo hsc(strip_tags($conf['title'])); ?>]</title>
    <script>(function(H){H.className=H.className.replace(/\bno-js\b/,'js')})(document.documentElement)</script>
    <?php echo tpl_favicon(['favicon', 'mobile']); ?>
    <?php tpl_includeFile('meta.html'); ?>
    <?php tpl_metaheaders(); ?>
</head>
<body class="<?php echo hsc($tpl->getBodyClasses()); ?>" data-page-id="<?php echo hsc($ID); ?>">
<div id="dokuwiki__top"></div>
<div id="dokuwiki__site">
    <a href="#dokuwiki__content" class="dw-skip-link btn-solid theme-primary btn-sm">
        <?php echo hsc($lang['skip_to_content']); ?>
    </a>

    <?php require __DIR__ . '/tpl/navbar.php'; ?>
    <?php require __DIR__ . '/tpl/search-dialog.php'; ?>

    <?php tpl_includeFile('header.html'); ?>

    <main id="dw__main" class="<?php echo hsc($tpl->getContainerClass()); ?>">
        <div class="<?php echo hsc(implode(' ', $gridClasses)); ?>">
            <?php
                $sidebarSide = 'left';
                require __DIR__ . '/tpl/sidebar.php';
            ?>

            <article id="dokuwiki__content">
                <div class="dw-article-frame <?php echo hsc($surfaceClass); ?>">
                    <div id="dw__msgarea"><?php html_msgarea(); ?></div>

                    <div class="dw-article-topbar">
                        <?php require __DIR__ . '/tpl/breadcrumbs.php'; ?>
                        <?php require __DIR__ . '/tpl/page-tools.php'; ?>
                    </div>

                    <?php tpl_includeFile('pageheader.html'); ?>

                    <?php if ($hasInlineToc): ?>
                        <?php
                            $tocMode = 'inline';
                            $tocInlineId = 'dw__toc_inline';
                            require __DIR__ . '/tpl/toc.php';
                        ?>
                    <?php elseif ($hasAsideToc): ?>
                        <div class="lg:d-none">
                            <?php
                                $tocMode = 'inline';
                                $tocInlineId = 'dw__toc_mobile';
                                require __DIR__ . '/tpl/toc.php';
                            ?>
                        </div>
                    <?php endif; ?>

                    <?php tpl_flush(); ?>

                    <!-- wikipage start -->
                    <div class="page dw-content" data-dw-anchors="<?php echo $tpl->getBool('showHeadingAnchors', true) ? '1' : '0'; ?>">
                        <?php echo $pageContent; ?>
                    </div>
                    <!-- wikipage stop -->

                    <?php tpl_flush(); ?>
                    <?php tpl_includeFile('pagefooter.html'); ?>

                    <?php if ($ACT === 'show' && ($tpl->getBool('showPageInfo', true) || $tpl->getBool('showPageId', false))): ?>
                        <div class="dw-article-meta">
                            <?php if ($tpl->getBool('showPageInfo', true)): ?>
                                <div class="docInfo"><?php tpl_pageinfo(); ?></div>
                            <?php endif; ?>

                            <?php if ($tpl->getBool('showPageId', false)): ?>
                                <span class="badge badge-subtle theme-secondary font-monospace ms-auto" title="Page ID">
                                    <?php echo hsc($ID); ?>
                                </span>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </article>

            <?php if ($hasRight): ?>
                <?php
                    $sidebarSide = 'right';
                    require __DIR__ . '/tpl/sidebar.php';
                ?>
            <?php elseif ($hasAsideToc): ?>
                <?php
                    $tocMode = 'aside';
                    require __DIR__ . '/tpl/toc.php';
                ?>
            <?php endif; ?>
        </div>

        <?php if ($sidebarCollapsible && $hasLeft): ?>
            <button
                type="button"
                class="dw-edge-restore-btn dw-edge-restore-sidebar print:d-none"
                data-dw-sidebar-toggle="left"
                aria-controls="dokuwiki__aside"
                aria-expanded="false"
                aria-label="<?php echo hsc($tpl->lang('sidebar_show')); ?>"
                title="<?php echo hsc($tpl->lang('sidebar_show')); ?>"
            >
                <?php echo bs6_icon('chevron-right'); ?>
            </button>
        <?php endif; ?>

        <?php if ($sidebarCollapsible && $hasRight): ?>
            <button
                type="button"
                class="dw-edge-restore-btn dw-edge-restore-rightsidebar print:d-none"
                data-dw-sidebar-toggle="right"
                aria-controls="dokuwiki__rightaside"
                aria-expanded="false"
                aria-label="<?php echo hsc($tpl->lang('sidebar_show')); ?>"
                title="<?php echo hsc($tpl->lang('sidebar_show')); ?>"
            >
                <?php echo bs6_icon('chevron-left'); ?>
            </button>
        <?php endif; ?>

        <?php if ($tocCollapsible && $hasAsideToc): ?>
            <button
                type="button"
                class="dw-edge-restore-btn dw-edge-restore-toc print:d-none"
                data-dw-toc-toggle
                aria-controls="dw__toc"
                aria-expanded="false"
                aria-label="<?php echo hsc($tpl->lang('toc_show')); ?>"
                title="<?php echo hsc($tpl->lang('toc_show')); ?>"
            >
                <?php echo bs6_icon('chevron-left'); ?>
            </button>
        <?php endif; ?>
    </main>

    <?php require __DIR__ . '/tpl/footer.php'; ?>

    <?php $mobileSidebarSide = $tpl->getPrimaryMobileSidebarSide(); ?>
    <?php if ($mobileSidebarSide !== null): ?>
        <dialog class="drawer <?php echo $mobileSidebarSide === 'right' ? 'drawer-end' : 'drawer-start'; ?> lg:d-none" id="dw__sidebar_drawer" aria-labelledby="dw__sidebar_drawer_label">
            <div class="drawer-header">
                <h5 class="drawer-title" id="dw__sidebar_drawer_label"><?php echo hsc($lang['sidebar'] ?? 'Sidebar'); ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="drawer" aria-label="<?php echo hsc($tpl->lang('close')); ?>"></button>
            </div>
            <div class="drawer-body dw-sidebar" id="dw__sidebar_drawer_body"></div>
        </dialog>
    <?php endif; ?>
</div>
<div class="dw-webbug" aria-hidden="true"><?php tpl_indexerWebBug(); ?></div>
</body>
</html>
