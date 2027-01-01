<?php

declare(strict_types=1);

namespace viasnake\dokuwiki\template\bootstrap6;

use dokuwiki\Extension\Event;
use dokuwiki\Form\Form;

/**
 * Modern DokuWiki event hooks for Bootstrap 6 asset injection and form styling.
 *
 * @license Apache-2.0
 */
final class EventHandlers
{
    private static bool $registered = false;

    public static function register(): void
    {
        if (self::$registered) {
            return;
        }
        self::$registered = true;

        global $EVENT_HANDLER;
        if (!$EVENT_HANDLER) {
            return;
        }

        $handler = new self();

        $EVENT_HANDLER->register_hook('TPL_METAHEADER_OUTPUT', 'BEFORE', $handler, 'onMetaHeaderOutput');
        $EVENT_HANDLER->register_hook('HTML_SECEDIT_BUTTON', 'AFTER', $handler, 'onSecEditButton');
        $EVENT_HANDLER->register_hook('PLUGIN_TPLINC_LOCATIONS_SET', 'BEFORE', $handler, 'onTplIncLocations');

        $formEvents = [
            'FORM_LOGIN_OUTPUT',
            'FORM_REGISTER_OUTPUT',
            'FORM_RESENDPWD_OUTPUT',
            'FORM_UPDATEPROFILE_OUTPUT',
            'FORM_PROFILEDELETE_OUTPUT',
            'FORM_EDIT_OUTPUT',
            'FORM_DRAFT_OUTPUT',
            'FORM_CONFLICT_OUTPUT',
            'FORM_REVISIONS_OUTPUT',
            'FORM_RECENT_OUTPUT',
            'FORM_SUBSCRIBE_OUTPUT',
            'FORM_UPLOAD_OUTPUT',
            'FORM_SEARCHMEDIA_OUTPUT',
            'FORM_SEARCH_OUTPUT',
        ];

        foreach ($formEvents as $eventName) {
            $EVENT_HANDLER->register_hook($eventName, 'BEFORE', $handler, 'onFormOutput');
        }
    }

    /**
     * Inject compiled Bootstrap 6 CSS (native stylesheet, bypassing lesserphp)
     * and ESM JavaScript bundle.
     */
    public function onMetaHeaderOutput(Event $event): void
    {
        $baseDir = tpl_basedir();
        $tplRoot = dirname(__DIR__, 2);

        $cssFile = $tplRoot . '/assets/dist/bootstrap6.css';
        $jsFile  = $tplRoot . '/assets/dist/bootstrap6.bundle.js';

        $cssVer = is_file($cssFile) ? (string) filemtime($cssFile) : '1';
        $jsVer  = is_file($jsFile) ? (string) filemtime($jsFile) : '1';

        $event->data['link'][] = [
            'rel'  => 'stylesheet',
            'href' => $baseDir . 'assets/dist/bootstrap6.css?v=' . $cssVer,
        ];

        $event->data['script'][] = [
            'type' => 'module',
            'src'  => $baseDir . 'assets/dist/bootstrap6.bundle.js?v=' . $jsVer,
        ];
    }

    /**
     * Style DokuWiki \dokuwiki\Form\Form buttons with Bootstrap 6 classes.
     * Note: DokuWiki's InputElement / CheckableElement apply addClass() to both the
     * outer <label> and inner <input>, so input/checkbox styling is handled cleanly in CSS.
     */
    public function onFormOutput(Event $event): void
    {
        if (!($event->data instanceof Form)) {
            return;
        }

        /** @var Form $form */
        $form = $event->data;
        $count = $form->elementCount();

        for ($i = 0; $i < $count; $i++) {
            $el = $form->getElementAt($i);
            if ($el->getType() !== 'button') {
                continue;
            }

            $name = (string) $el->attr('name');
            $btnType = (string) $el->attr('type');

            if (str_contains($name, 'delete') || str_contains($name, 'draftdel')) {
                $el->addClass('btn-solid theme-danger');
            } elseif (
                $btnType === 'submit'
                && ($name === '' || str_contains($name, 'save') || str_contains($name, 'login') || str_contains($name, 'register') || str_contains($name, 'diff'))
            ) {
                $el->addClass('btn-solid theme-primary');
            } else {
                $el->addClass('btn-outline theme-secondary');
            }
        }
    }

    /**
     * Style section edit buttons cleanly without external HTML parser dependencies.
     */
    public function onSecEditButton(Event $event): void
    {
        if (!is_string($event->result) || $event->result === '') {
            return;
        }

        $pencil = Icons::render('pencil');
        $event->result = preg_replace_callback(
            '/<button\b([^>]*)>/i',
            static function (array $m) use ($pencil): string {
                $attrs = $m[1];
                if (preg_match('/\bclass="([^"]*)"/i', $attrs)) {
                    $attrs = preg_replace('/\bclass="([^"]*)"/i', 'class="$1 btn-outline btn-xs theme-secondary dw-secedit-btn"', $attrs, 1) ?? $attrs;
                } else {
                    $attrs .= ' class="btn-outline btn-xs theme-secondary dw-secedit-btn"';
                }
                return '<button' . $attrs . '>' . $pencil . '<span>';
            },
            $event->result,
            1
        ) ?? $event->result;
        $event->result = preg_replace('/<\/button>/i', '</span></button>', $event->result, 1) ?? $event->result;
    }

    /**
     * Advertise supported include hooks to the DokuWiki tplinc plugin.
     */
    public function onTplIncLocations(Event $event): void
    {
        $event->data['navbar_items']  = 'Inside the top navbar action list (navbar_items)';
        $event->data['header']        = 'Below the top navbar (header)';
        $event->data['pageheader']    = 'Above page content (pageheader)';
        $event->data['pagefooter']    = 'Below page content (pagefooter)';
        $event->data['sidebarheader'] = 'Above sidebar content (sidebarheader)';
        $event->data['sidebarfooter'] = 'Below sidebar content (sidebarfooter)';
        $event->data['footer']        = 'Inside page footer (footer)';
    }
}
