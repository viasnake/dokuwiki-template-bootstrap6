<?php
/**
 * Bootstrap 6 Breadcrumb partial supporting both hierarchical "You are here"
 * (`$conf['youarehere']`) and recently-visited "Trace" (`$conf['breadcrumbs']`)
 * independently or simultaneously.
 *
 * @license Apache-2.0
 */

if (!defined('DOKU_INC')) {
    die();
}

global $lang;

$tpl = bs6_tpl();
$youAreHere = isset($youAreHere) && is_array($youAreHere) ? $youAreHere : $tpl->getYouAreHereItems();
$trace = isset($trace) && is_array($trace) ? $trace : $tpl->getTraceItems();

if (empty($youAreHere) && empty($trace)) {
    return;
}
?>
<div class="dw-breadcrumbs-stack print:d-none">
    <?php if (!empty($youAreHere)): ?>
        <nav aria-label="<?php echo hsc(rtrim((string) ($lang['youarehere'] ?? 'You are here'), ': ')); ?>" class="dw-breadcrumbs-youarehere">
            <ol class="breadcrumb mb-0">
                <?php foreach ($youAreHere as $idx => $crumb): ?>
                    <?php if ($idx > 0): ?>
                        <li class="breadcrumb-divider" aria-hidden="true"></li>
                    <?php endif; ?>
                    <li class="breadcrumb-item"<?php echo $crumb['current'] ? ' aria-current="page"' : ''; ?>>
                        <a class="breadcrumb-link<?php echo $crumb['current'] ? ' active' : ''; ?>" href="<?php echo hsc($crumb['href']); ?>">
                            <?php if ($idx === 0): ?>
                                <?php echo bs6_icon('house'); ?>
                            <?php endif; ?>
                            <span><?php echo hsc($crumb['label']); ?></span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ol>
        </nav>
    <?php endif; ?>

    <?php if (!empty($trace)): ?>
        <nav aria-label="<?php echo hsc(rtrim((string) ($lang['breadcrumb'] ?? 'Trace'), ': ')); ?>" class="dw-breadcrumbs-trace">
            <ol class="breadcrumb dw-breadcrumb-trace mb-0">
                <li class="dw-trace-label" aria-hidden="true">
                    <?php echo bs6_icon('clock-history'); ?>
                    <span><?php echo hsc(rtrim((string) ($lang['breadcrumb'] ?? 'Trace'), ': ')); ?>:</span>
                </li>
                <?php foreach ($trace as $idx => $crumb): ?>
                    <?php if ($idx > 0): ?>
                        <li class="breadcrumb-divider" aria-hidden="true"></li>
                    <?php endif; ?>
                    <li class="breadcrumb-item"<?php echo $crumb['current'] ? ' aria-current="page"' : ''; ?>>
                        <a class="breadcrumb-link<?php echo $crumb['current'] ? ' active' : ''; ?>" href="<?php echo hsc($crumb['href']); ?>">
                            <span><?php echo hsc($crumb['label']); ?></span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ol>
        </nav>
    <?php endif; ?>
</div>
