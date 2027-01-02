<?php
/**
 * Table of Contents partial: BS6 ScrollSpy desktop rail or compact native <details> card.
 *
 * Expects $tocItems (array), $tocMode ('aside' | 'inline'), and optional $tocInlineId.
 *
 * @license Apache-2.0
 */

if (!defined('DOKU_INC')) {
    die();
}

global $ACT, $lang;

$tpl = bs6_tpl();
if (empty($tocItems)) {
    return;
}

$tocHtml = $tpl->renderTocList($tocItems);
$tocMode = $tocMode ?? 'aside';
$tocInlineId = $tocInlineId ?? 'dw__toc_inline';
$itemCount = count($tocItems);
$tocHeading = ($ACT === 'admin' && !empty($lang['toc'])) ? (string) $lang['toc'] : $tpl->lang('toc_title');
$openByDefault = ((($tocInlineId === 'dw__toc_inline' && $ACT === 'show') || $ACT === 'admin') && $itemCount <= 8);
$bodyClass = 'dw-toc-inline-body' . ($itemCount >= 6 ? ' is-multicolumn' : '');
?>
<?php if ($tocMode === 'inline'): ?>
<div class="dw-toc-inline print:d-none" id="<?php echo hsc($tocInlineId); ?>">
    <details<?php echo $openByDefault ? ' open' : ''; ?>>
        <summary class="dw-toc-summary">
            <span class="d-inline-flex align-items-center gap-2">
                <?php echo bs6_icon('list-ul'); ?>
                <span><?php echo hsc($tocHeading); ?></span>
            </span>
            <span class="dw-toc-chevron" aria-hidden="true"><?php echo bs6_icon('chevron-down'); ?></span>
        </summary>
        <div class="<?php echo hsc($bodyClass); ?>">
            <nav class="dw-toc-nav" aria-label="<?php echo hsc($tocHeading); ?>">
                <?php echo $tocHtml; ?>
            </nav>
        </div>
    </details>
</div>
<?php else: ?>
<?php $tocCollapsible = $tpl->getBool('tocCollapsible', false); ?>
<aside id="dw__toc" class="d-none lg:d-block print:d-none" aria-label="<?php echo hsc($tocHeading); ?>">
    <div class="dw-toc-sticky">
        <div class="dw-toc-header d-flex align-items-center justify-content-between gap-2">
            <div class="dw-toc-title d-flex align-items-center gap-2">
                <?php echo bs6_icon('list-ul'); ?>
                <span><?php echo hsc($tocHeading); ?></span>
            </div>
            <?php if ($tocCollapsible): ?>
                <button
                    type="button"
                    class="dw-panel-toggle-btn"
                    data-dw-toc-toggle
                    aria-controls="dw__toc"
                    aria-expanded="true"
                    aria-label="<?php echo hsc($tpl->lang('toc_hide')); ?>"
                    title="<?php echo hsc($tpl->lang('toc_hide')); ?>"
                >
                    <?php echo bs6_icon('chevron-right'); ?>
                </button>
            <?php endif; ?>
        </div>
        <nav class="dw-toc-nav">
            <?php echo $tocHtml; ?>
        </nav>
    </div>
</aside>
<?php endif; ?>
