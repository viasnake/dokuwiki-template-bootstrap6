<?php
/**
 * Page Actions partial: Compact (Primary Edit + `...` BS6 Menu) or Expanded Toolbar.
 *
 * @license Apache-2.0
 */

if (!defined('DOKU_INC')) {
    die();
}

use viasnake\dokuwiki\template\bootstrap6\Icons;

$tpl = bs6_tpl();
$style = $tpl->getPageToolsStyle();
$showIcons = $tpl->getBool('showPageIcons', true);

if ($style === 'none' && !$showIcons) {
    return;
}

$pageItems = $style !== 'none' ? $tpl->getPageMenuItems() : [];
// Filter out redundant 'top' item in compact header (we have floating back-to-top)
$primaryItem = null;
$secondaryItems = [];
foreach ($pageItems as $item) {
    $type = $item->getType();
    if ($primaryItem === null && in_array($type, ['edit', 'create', 'show', 'source'], true)) {
        $primaryItem = $item;
    } elseif ($type !== 'top') {
        $secondaryItems[] = $item;
    }
}
?>
<nav id="dw__pagetools" class="ms-auto print:d-none" aria-label="<?php echo hsc($tpl->lang('page_tools')); ?>">
    <?php if ($style === 'compact'): ?>
        <?php if ($primaryItem !== null): ?>
            <?php
                $attrs = $primaryItem->getLinkAttributes('btn-subtle theme-primary btn-xs dw-tool-link dw-action-');
            ?>
            <a <?php echo buildAttributes($attrs); ?>>
                <?php echo Icons::forMenuItem($primaryItem); ?>
                <span><?php echo hsc($primaryItem->getLabel()); ?></span>
            </a>
        <?php endif; ?>

        <?php if (!empty($secondaryItems) || $showIcons): ?>
            <div>
                <button
                    type="button"
                    class="btn-text theme-secondary btn-xs btn-icon"
                    data-bs-toggle="menu"
                    data-bs-placement="bottom-end"
                    aria-expanded="false"
                    aria-label="<?php echo hsc($tpl->lang('more_actions')); ?>"
                    title="<?php echo hsc($tpl->lang('more_actions')); ?>"
                >
                    <?php echo bs6_icon('three-dots'); ?>
                </button>
                <div class="menu">
                    <?php foreach ($secondaryItems as $item): ?>
                        <?php echo $tpl->renderMenuLink($item); ?>
                    <?php endforeach; ?>

                    <?php if (!empty($secondaryItems) && $showIcons): ?>
                        <hr class="menu-divider" />
                    <?php endif; ?>

                    <?php if ($showIcons): ?>
                        <button
                            type="button"
                            class="menu-item d-flex align-items-center gap-2"
                            data-dw-copy-url="<?php echo hsc($tpl->getPermalink()); ?>"
                            data-copied-label="<?php echo hsc($tpl->lang('permalink_copied')); ?>"
                        >
                            <?php echo bs6_icon('link-45deg'); ?>
                            <span><?php echo hsc($tpl->lang('copy_permalink')); ?></span>
                        </button>
                        <button
                            type="button"
                            class="menu-item d-flex align-items-center gap-2"
                            data-dw-copy-url="<?php echo hsc($tpl->getFeedUrl()); ?>"
                            data-copied-label="<?php echo hsc($tpl->lang('rss_url_copied')); ?>"
                        >
                            <?php echo bs6_icon('rss'); ?>
                            <span><?php echo hsc($tpl->lang('copy_rss_url')); ?></span>
                        </button>
                        <button type="button" class="menu-item d-flex align-items-center gap-2" data-dw-print>
                            <?php echo bs6_icon('printer'); ?>
                            <span><?php echo hsc($tpl->lang('print_page')); ?></span>
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    <?php elseif ($style === 'toolbar'): ?>
        <?php $hideTop = $tpl->getBool('showBackToTop', true); ?>
        <ul class="dw-pagetools-list">
            <?php foreach ($pageItems as $item): ?>
                <?php
                    if ($hideTop && $item->getType() === 'top') {
                        continue;
                    }
                    $isPrimary = in_array($item->getType(), ['edit', 'create', 'show'], true);
                    $cls = $isPrimary ? 'btn-subtle theme-primary btn-xs' : 'btn-text theme-secondary btn-xs';
                    $attrs = $item->getLinkAttributes($cls . ' dw-tool-link dw-action-');
                ?>
                <li>
                    <a <?php echo buildAttributes($attrs); ?>>
                        <?php echo Icons::forMenuItem($item); ?>
                        <span class="d-none sm:d-inline"><?php echo hsc($item->getLabel()); ?></span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
        <?php if ($showIcons): ?>
            <span class="dw-pagetools-divider" aria-hidden="true"></span>
            <div class="d-flex align-items-center gap-1">
                <button
                    type="button"
                    class="btn-text theme-secondary btn-xs btn-icon"
                    data-dw-copy-url="<?php echo hsc($tpl->getPermalink()); ?>"
                    data-copied-label="<?php echo hsc($tpl->lang('permalink_copied')); ?>"
                    title="<?php echo hsc($tpl->lang('copy_permalink')); ?>"
                    aria-label="<?php echo hsc($tpl->lang('copy_permalink')); ?>"
                >
                    <?php echo bs6_icon('link-45deg'); ?>
                </button>
                <button
                    type="button"
                    class="btn-text theme-secondary btn-xs btn-icon"
                    data-dw-copy-url="<?php echo hsc($tpl->getFeedUrl()); ?>"
                    data-copied-label="<?php echo hsc($tpl->lang('rss_url_copied')); ?>"
                    title="<?php echo hsc($tpl->lang('copy_rss_url')); ?>"
                    aria-label="<?php echo hsc($tpl->lang('copy_rss_url')); ?>"
                >
                    <?php echo bs6_icon('rss'); ?>
                </button>
                <button type="button" class="btn-text theme-secondary btn-xs btn-icon" data-dw-print title="<?php echo hsc($tpl->lang('print_page')); ?>">
                    <?php echo bs6_icon('printer'); ?>
                </button>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</nav>
