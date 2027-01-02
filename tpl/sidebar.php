<?php
/**
 * Desktop Sidebar partial (rendered once per side; reparented into #dw__sidebar_drawer on <1024px).
 *
 * Expects $sidebarSide ('left' | 'right') to be defined by the caller.
 *
 * @license Apache-2.0
 */

if (!defined('DOKU_INC')) {
    die();
}

global $lang;

$tpl = bs6_tpl();
$side = ($sidebarSide ?? 'left') === 'right' ? 'right' : 'left';
$sidebarPage = $tpl->getSidebarPage($side);

if ($sidebarPage === null) {
    return;
}

$stickyClass = $tpl->getBool('sidebarSticky', true) ? ' dw-sidebar-sticky' : '';
$sidebarCollapsible = $tpl->getBool('sidebarCollapsible', false);
$styleClass = 'dw-sidebar-' . $tpl->getSidebarStyle();
$asideId = $side === 'left' ? 'dokuwiki__aside' : 'dokuwiki__rightaside';
$headerFile = $side === 'left' ? 'sidebarheader.html' : 'rightsidebarheader.html';
$footerFile = $side === 'left' ? 'sidebarfooter.html' : 'rightsidebarfooter.html';

ob_start();
tpl_includeFile($headerFile);
tpl_include_page($sidebarPage, true, true);
tpl_includeFile($footerFile);
$sidebarHtml = $tpl->markCurrentLinks((string) ob_get_clean());
?>
<aside id="<?php echo $asideId; ?>" class="dw-sidebar <?php echo hsc($styleClass); ?> d-none lg:d-block" aria-label="<?php echo hsc($lang['sidebar'] ?? 'Sidebar'); ?>">
    <div class="dw-sidebar-inner<?php echo $stickyClass; ?>">
        <?php if ($sidebarCollapsible): ?>
            <div class="dw-sidebar-header d-flex align-items-center justify-content-between gap-2">
                <span class="dw-sidebar-title"><?php echo hsc($lang['sidebar'] ?? 'Sidebar'); ?></span>
                <button
                    type="button"
                    class="dw-panel-toggle-btn"
                    data-dw-sidebar-toggle="<?php echo $side; ?>"
                    aria-controls="<?php echo $asideId; ?>"
                    aria-expanded="true"
                    aria-label="<?php echo hsc($tpl->lang('sidebar_hide')); ?>"
                    title="<?php echo hsc($tpl->lang('sidebar_hide')); ?>"
                >
                    <?php echo bs6_icon($side === 'right' ? 'chevron-right' : 'chevron-left'); ?>
                </button>
            </div>
        <?php endif; ?>
        <div class="dw-sidebar-body">
            <?php echo $sidebarHtml; ?>
        </div>
    </div>
</aside>
