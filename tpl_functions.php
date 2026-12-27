<?php

declare(strict_types=1);

/**
 * Bootstrapper for the Bootstrap 6 DokuWiki template.
 *
 * @license Apache-2.0
 */

if (!defined('DOKU_INC')) {
    die();
}

require_once __DIR__ . '/src/php/Icons.php';
require_once __DIR__ . '/src/php/Template.php';
require_once __DIR__ . '/src/php/EventHandlers.php';

use viasnake\dokuwiki\template\bootstrap6\EventHandlers;
use viasnake\dokuwiki\template\bootstrap6\Icons;
use viasnake\dokuwiki\template\bootstrap6\Template;

EventHandlers::register();

function bs6_tpl(): Template
{
    return Template::getInstance();
}

function bs6_icon(string $name, string $extraClass = ''): string
{
    return Icons::render($name, $extraClass);
}
