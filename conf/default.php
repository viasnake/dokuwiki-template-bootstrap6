<?php
/**
 * Default configuration for the Bootstrap 6 DokuWiki template.
 *
 * @license Apache-2.0
 */

// Appearance & Theme
$conf['stylePreset']           = 'modern';
$conf['accentColor']           = 'indigo';
$conf['customAccentColor']     = '';
$conf['defaultColorMode']      = 'auto';
$conf['showColorModeSwitcher'] = 1;
$conf['borderRadius']          = 'default';
$conf['fontFamily']            = 'sans';
$conf['fontSize']              = 'default';

// Header & Navigation
$conf['brandLogoMode']         = 'wiki';
$conf['brandLogoImage']        = ':wiki:logo.png';
$conf['brandLogoIcon']         = 'book';
$conf['navbarPosition']        = 'sticky';
$conf['navbarStyle']           = 'surface';
$conf['navbarTranslucent']     = 1;
$conf['navbarPage']            = 'navbar';
$conf['searchStyle']           = 'dialog';
$conf['showSearchForm']        = 'always';
$conf['showSiteTools']         = 'always';
$conf['showNavbarEditAction']  = 0;
$conf['showAddNewPage']        = 'never';
$conf['homePageURL']           = '';
$conf['hideLoginLink']         = 0;

// Layout, Sidebars & TOC
$conf['containerWidth']        = 'wide';
$conf['contentSurface']        = 'clean';
$conf['readingWidth']          = 'optimal';
$conf['tableWidth']            = 'full';
$conf['sidebarPosition']       = 'left';
$conf['sidebarStyle']          = 'rail';
$conf['rightSidebar']          = 'rightsidebar';
$conf['sidebarSticky']         = 1;
$conf['sidebarCollapsible']    = 0;
$conf['tocLayout']             = 'aside';
$conf['tocCollapsible']        = 0;

// Content & Page Tools
$conf['pageToolsStyle']        = 'compact';
$conf['showPageTools']         = 'always';
$conf['showBreadcrumbs']       = 1;
$conf['showPageId']            = 0;
$conf['showPageInfo']          = 1;
$conf['showPageIcons']         = 1;
$conf['showHeadingAnchors']    = 1;
$conf['showBackToTop']         = 1;

// Footer
$conf['footerLayout']          = 'detailed';
$conf['footerText']            = '';
$conf['showBadges']            = 1;
