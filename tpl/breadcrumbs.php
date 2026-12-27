<?php
/**
 * Bootstrap 6 Breadcrumb partial using explicit .breadcrumb-divider elements.
 *
 * @license Apache-2.0
 */

if (!defined('DOKU_INC')) {
    die();
}

$crumbs = bs6_tpl()->getBreadcrumbItems();
if (empty($crumbs)) {
    return;
}
?>
<nav aria-label="Breadcrumb" class="print:d-none">
    <ol class="breadcrumb mb-0">
        <?php foreach ($crumbs as $idx => $crumb): ?>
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
