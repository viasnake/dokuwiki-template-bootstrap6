<?php
/**
 * Modern vector Footer partial (replaces legacy 88x31 bitmap license buttons with clean SVG + typography).
 *
 * @license Apache-2.0
 */

if (!defined('DOKU_INC')) {
    die();
}

global $conf;

$tpl = bs6_tpl();
$footerLayout = $tpl->getFooterLayout();
$footerText = trim($tpl->getString('footerText'));
$licenseInfo = $footerLayout === 'detailed' ? $tpl->getLicenseInfo() : null;
?>
<?php if ($footerLayout !== 'none'): ?>
<footer id="dokuwiki__footer" class="print:d-none">
    <div class="<?php echo hsc($tpl->getContainerClass()); ?>">
        <?php tpl_includeFile('footer.html'); ?>

        <div class="dw-footer-inner">
            <div class="dw-footer-left">
                <?php if ($footerText !== ''): ?>
                    <div class="dw-footer-note"><?php echo hsc($footerText); ?></div>
                <?php endif; ?>

                <?php if ($licenseInfo !== null): ?>
                    <div id="dw__license" class="dw-footer-license">
                        <span class="dw-license-icon" aria-hidden="true"><?php echo bs6_icon('shield-check'); ?></span>
                        <span class="dw-license-text">
                            <?php if ($licenseInfo['intro'] !== ''): ?>
                                <span><?php echo hsc($licenseInfo['intro']); ?></span>
                            <?php endif; ?>
                            <?php if ($licenseInfo['url'] !== ''): ?>
                                <a href="<?php echo hsc($licenseInfo['url']); ?>" rel="license noopener noreferrer" target="_blank">
                                    <?php echo hsc($licenseInfo['name']); ?>
                                </a>
                            <?php else: ?>
                                <span><?php echo hsc($licenseInfo['name']); ?></span>
                            <?php endif; ?>
                        </span>
                    </div>
                <?php elseif ($footerText === ''): ?>
                    <div class="dw-footer-note"><?php echo hsc($conf['title']); ?></div>
                <?php endif; ?>
            </div>

            <?php if ($tpl->getBool('showBadges', true)): ?>
                <div class="dw-footer-badges">
                    <span class="dw-footer-powered"><?php echo hsc($tpl->lang('powered_by')); ?></span>
                    <a href="https://www.dokuwiki.org" target="_blank" rel="noopener noreferrer" class="dw-footer-pill">
                        DokuWiki
                    </a>
                    <a href="https://getbootstrap.com" target="_blank" rel="noopener noreferrer" class="dw-footer-pill">
                        Bootstrap 6
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</footer>
<?php endif; ?>

<?php if ($tpl->getBool('showBackToTop', true)): ?>
<a
    id="dw__back_to_top"
    href="#dokuwiki__top"
    class="dw-btt-btn print:d-none"
    title="<?php echo hsc($tpl->lang('back_to_top')); ?>"
    aria-label="<?php echo hsc($tpl->lang('back_to_top')); ?>"
    accesskey="t"
>
    <?php echo bs6_icon('chevron-up'); ?>
</a>
<?php endif; ?>
