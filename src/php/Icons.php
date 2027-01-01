<?php

declare(strict_types=1);

namespace viasnake\dokuwiki\template\bootstrap6;

use dokuwiki\Menu\Item\AbstractItem;

/**
 * Lightweight inline SVG icon renderer backed by MIT-licensed Bootstrap Icons.
 *
 * @license Apache-2.0
 */
final class Icons
{
    /** @var array<string, string>|null */
    private static ?array $map = null;

    /** @var array<string, string> */
    private const MENU_ICON_MAP = [
        'edit'      => 'pencil-square',
        'create'    => 'file-earmark-plus',
        'show'      => 'book',
        'source'    => 'code-slash',
        'revs'      => 'clock-history',
        'backlink'  => 'link-45deg',
        'subscribe' => 'bell',
        'top'       => 'arrow-up',
        'recent'    => 'clock-history',
        'media'     => 'images',
        'index'     => 'list-nested',
        'admin'     => 'sliders',
        'profile'   => 'person-circle',
        'register'  => 'person-plus',
        'login'     => 'box-arrow-in-right',
        'logout'    => 'box-arrow-right',
        'revert'      => 'arrow-left',
        'imgbackto'   => 'arrow-left',
        'plugin_move' => 'arrow-left-right',
    ];

    /**
     * Load the prebuilt SVG path map once per request.
     *
     * @return array<string, string>
     */
    private static function map(): array
    {
        if (self::$map === null) {
            $path = dirname(__DIR__, 2) . '/assets/icons/icons.php';
            self::$map = is_file($path) ? (require $path) : [];
        }
        return self::$map;
    }

    /**
     * Render a named Bootstrap Icon as an accessible inline SVG.
     */
    public static function render(string $name, string $extraClass = ''): string
    {
        $icons = self::map();
        if (!isset($icons[$name])) {
            return '';
        }

        $class = trim('dw-icon ' . $extraClass);
        return sprintf(
            '<svg class="%s" viewBox="0 0 16 16" width="16" height="16" fill="currentColor" aria-hidden="true">%s</svg>',
            hsc($class),
            $icons[$name]
        );
    }

    /**
     * Render an icon for a DokuWiki Menu item, falling back to the item's own SVG
     * so third-party plugin menu items always display cleanly.
     */
    public static function forMenuItem(AbstractItem $item, string $extraClass = ''): string
    {
        $type = $item->getType();
        if (isset(self::MENU_ICON_MAP[$type])) {
            return self::render(self::MENU_ICON_MAP[$type], $extraClass);
        }

        $svgPath = $item->getSvg();
        if ($svgPath && is_file($svgPath)) {
            $svg = inlineSVG($svgPath);
            if ($svg) {
                return '<span class="dw-icon d-inline-flex align-items-center ' . hsc($extraClass) . '" aria-hidden="true">' . $svg . '</span>';
            }
        }

        return self::render('chevron-right', $extraClass);
    }
}
