<?php

declare(strict_types=1);

/**
 * DokuWiki Bootstrap 6 Template - Media Manager Popup
 *
 * @license Apache-2.0
 */

if (!defined('DOKU_INC')) {
    die();
}

require_once __DIR__ . '/tpl_functions.php';

global $conf, $lang;

$tpl = bs6_tpl();
?><!DOCTYPE html>
<html <?php echo $tpl->getHtmlAttributes(); ?>>
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="color-scheme" content="light dark" />
    <title><?php echo hsc($lang['mediaselect']); ?> [<?php echo hsc(strip_tags($conf['title'])); ?>]</title>
    <script>(function(H){H.className=H.className.replace(/\bno-js\b/,'js')})(document.documentElement)</script>
    <?php require __DIR__ . '/tpl/head-theme-init.php'; ?>
    <?php echo tpl_favicon(['favicon', 'mobile']); ?>
    <?php tpl_includeFile('meta.html'); ?>
    <?php tpl_metaheaders(); ?>
</head>
<body class="<?php echo hsc($tpl->getBodyClasses()); ?> mode_media">
<div id="media__manager" class="container-fluid py-3 dokuwiki">
    <div id="dw__msgarea"><?php html_msgarea(); ?></div>

    <div class="row g-3">
        <aside id="mediamgr__aside" class="col-12 md:col-4 lg:col-3">
            <div class="card h-100">
                <div class="card-header">
                    <h1 class="h6 mb-0"><?php echo hsc($lang['mediaselect']); ?></h1>
                </div>
                <div class="card-body small">
                    <div id="media__opts"></div>
                    <?php tpl_mediaTree(); ?>
                </div>
            </div>
        </aside>

        <main id="mediamgr__content" class="col-12 md:col-8 lg:col-9">
            <div class="card h-100">
                <div class="card-body">
                    <?php tpl_mediaContent(); ?>
                </div>
            </div>
        </main>
    </div>
</div>
</body>
</html>
