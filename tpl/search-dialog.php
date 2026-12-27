<?php
/**
 * Native Bootstrap 6 <dialog> Command Search Palette (Ctrl+K / Cmd+K).
 *
 * @license Apache-2.0
 */

if (!defined('DOKU_INC')) {
    die();
}

global $ID, $QUERY, $lang;

$tpl = bs6_tpl();
if ($tpl->getSearchStyle() !== 'dialog') {
    return;
}
?>
<dialog class="dialog print:d-none" id="dw__search_dialog" aria-labelledby="dw__search_dialog_label">
    <form action="<?php echo wl(); ?>" method="get" accept-charset="utf-8" role="search">
        <input type="hidden" name="do" value="search" />
        <input type="hidden" name="id" value="<?php echo hsc($ID); ?>" />

        <div class="dw-cmd-header">
            <span class="fg-3 d-inline-flex align-items-center" aria-hidden="true">
                <?php echo bs6_icon('search'); ?>
            </span>
            <label id="dw__search_dialog_label" for="dw__cmd_input" class="visually-hidden">
                <?php echo hsc($tpl->lang('search_dialog_title')); ?>
            </label>
            <input
                id="dw__cmd_input"
                class="dw-cmd-input"
                type="search"
                name="q"
                value="<?php echo hsc($QUERY ?? ''); ?>"
                placeholder="<?php echo hsc($tpl->lang('search_placeholder')); ?>"
                autocomplete="off"
                data-ajax-url="<?php echo hsc(DOKU_BASE . 'lib/exe/ajax.php'); ?>"
                data-empty-label="<?php echo hsc($tpl->lang('search_hint')); ?>"
            />
            <button type="button" class="btn-close" data-bs-dismiss="dialog" aria-label="<?php echo hsc($tpl->lang('close')); ?>"></button>
        </div>

        <div id="dw__cmd_results" class="dw-cmd-results" aria-live="polite">
            <div class="dw-cmd-empty"><?php echo hsc($tpl->lang('search_hint')); ?></div>
        </div>

        <div class="dw-cmd-footer">
            <span><kbd>Enter</kbd> <?php echo hsc($tpl->lang('search_submit')); ?></span>
            <button type="submit" class="btn-subtle theme-primary btn-xs">
                <?php echo hsc($lang['btn_search']); ?>
            </button>
        </div>
    </form>
</dialog>
