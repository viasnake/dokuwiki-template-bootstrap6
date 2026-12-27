<?php
/**
 * Responsive Sidebar partial: desktop rail/minimal/card column + native BS6 Drawer on mobile.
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
<aside id="<?php echo $asideId; ?>" class="dw-sidebar <?php echo hsc($styleClass); ?> d-none lg:d-block print:d-none" aria-label="<?php echo hsc($lang['sidebar'] ?? 'Sidebar'); ?>">
    <div class="dw-sidebar-inner<?php echo $stickyClass; ?>">
        <div class="dw-sidebar-body">
            <?php echo $sidebarHtml; ?>
        </div>
    </div>
</aside>

<?php if ($tpl->getPrimaryMobileSidebarSide() === $side): ?>
<dialog class="drawer <?php echo $side === 'right' ? 'drawer-end' : 'drawer-start'; ?> lg:d-none print:d-none" id="dw__sidebar_drawer" aria-labelledby="dw__sidebar_drawer_label">
    <div class="drawer-header">
        <h5 class="drawer-title" id="dw__sidebar_drawer_label"><?php echo hsc($lang['sidebar'] ?? 'Sidebar'); ?></h5>
        <button type="button" class="btn-close" data-bs-dismiss="drawer" aria-label="<?php echo hsc($tpl->lang('close')); ?>"></button>
    </div>
    <div class="drawer-body dw-sidebar">
        <div class="dw-sidebar-body">
            <?php echo $sidebarHtml; ?>
        </div>
    </div>
</dialog>
<?php endif; ?>
