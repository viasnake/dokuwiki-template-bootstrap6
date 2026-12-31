<?php

declare(strict_types=1);

/**
 * DokuWiki Bootstrap 6 Template - Image Detail Page
 *
 * @license Apache-2.0
 */

if (!defined('DOKU_INC')) {
    die();
}

require_once __DIR__ . '/tpl_functions.php';

global $conf, $lang, $ID, $IMG, $ERROR;

$tpl = bs6_tpl();
?><!DOCTYPE html>
<html <?php echo $tpl->getHtmlAttributes(); ?>>
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <?php require __DIR__ . '/tpl/head-theme-init.php'; ?>
    <title><?php echo hsc(tpl_img_getTag('IPTC.Headline', $IMG)); ?> [<?php echo hsc(strip_tags($conf['title'])); ?>]</title>
    <script>(function(H){H.className=H.className.replace(/\bno-js\b/,'js')})(document.documentElement)</script>
    <?php echo tpl_favicon(['favicon', 'mobile']); ?>
    <?php tpl_includeFile('meta.html'); ?>
    <?php tpl_metaheaders(); ?>
</head>
<body class="<?php echo hsc($tpl->getBodyClasses()); ?> mode_detail">
<div id="dokuwiki__top"></div>
<div id="dokuwiki__site">
    <?php require __DIR__ . '/tpl/navbar.php'; ?>
    <?php require __DIR__ . '/tpl/search-dialog.php'; ?>

    <main id="dw__main" class="<?php echo hsc($tpl->getContainerClass()); ?> py-5">
        <div id="dw__msgarea"><?php html_msgarea(); ?></div>

        <?php if ($ERROR): ?>
            <div class="alert theme-danger"><?php echo hsc($ERROR); ?></div>
        <?php else: ?>
            <div class="card">
                <div class="card-header d-flex flex-row align-items-center justify-content-between flex-wrap gap-2">
                    <h1 class="h5 mb-0 d-inline-flex align-items-center gap-2">
                        <?php echo bs6_icon('image'); ?>
                        <span><?php echo hsc(tpl_img_getTag('IPTC.Headline', $IMG)); ?></span>
                    </h1>
                    <a href="<?php echo wl($ID); ?>" class="btn-outline theme-secondary btn-sm text-decoration-none d-inline-flex align-items-center gap-1">
                        <?php echo bs6_icon('arrow-left'); ?>
                        <span><?php echo hsc($lang['img_backto'] ?? 'Back'); ?></span>
                    </a>
                </div>
                <div class="card-body">
                    <div class="row g-4 align-items-start">
                        <div class="col-12 lg:col-8 text-center">
                            <div class="dw-detail-preview p-3 bg-1 rounded-5 border">
                                <?php tpl_img(900, 700); ?>
                            </div>
                        </div>
                        <div class="col-12 lg:col-4">
                            <div class="dw-detail-meta">
                                <?php tpl_img_meta(); ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </main>

    <?php require __DIR__ . '/tpl/footer.php'; ?>
</div>
</body>
</html>
