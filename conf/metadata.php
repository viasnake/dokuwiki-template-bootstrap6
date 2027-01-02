<?php
/**
 * Configuration metadata for the Bootstrap 6 DokuWiki template.
 *
 * @license Apache-2.0
 */

// Appearance & Theme
$meta['stylePreset']           = ['multichoice', '_choices' => ['modern', 'minimal', 'editorial', 'flatly', 'classic']];
$meta['accentColor']           = ['multichoice', '_choices' => ['indigo', 'blue', 'teal', 'emerald', 'violet', 'amber', 'rose', 'slate']];
$meta['customAccentColor']     = ['string'];
$meta['defaultColorMode']      = ['multichoice', '_choices' => ['auto', 'light', 'dark']];
$meta['showColorModeSwitcher'] = ['onoff'];
$meta['borderRadius']          = ['multichoice', '_choices' => ['sharp', 'default', 'rounded', 'pill']];
$meta['fontFamily']            = ['multichoice', '_choices' => ['sans', 'system', 'serif', 'mono']];
$meta['fontSize']              = ['multichoice', '_choices' => ['compact', 'default', 'comfortable']];

// Header & Navigation
$meta['brandLogoMode']         = ['multichoice', '_choices' => ['wiki', 'image', 'icon', 'none']];
$meta['brandLogoImage']        = ['string'];
$meta['brandLogoIcon']         = ['multichoice', '_choices' => ['book', 'journal-text', 'house', 'compass', 'globe', 'layers', 'code-slash', 'terminal', 'shield-check', 'bookmark', 'star', 'gear']];
$meta['navbarPosition']        = ['multichoice', '_choices' => ['sticky', 'fixed', 'static']];
$meta['navbarStyle']           = ['multichoice', '_choices' => ['surface', 'dark', 'accent', 'transparent']];
$meta['navbarTranslucent']     = ['onoff'];
$meta['navbarPage']            = ['string'];
$meta['searchStyle']           = ['multichoice', '_choices' => ['dialog', 'inline', 'none']];
$meta['showSearchForm']        = ['multichoice', '_choices' => ['always', 'logged', 'never']];
$meta['showSiteTools']         = ['multichoice', '_choices' => ['always', 'logged', 'never']];
$meta['showNavbarEditAction']  = ['onoff'];
$meta['showAddNewPage']        = ['multichoice', '_choices' => ['always', 'logged', 'never']];
$meta['homePageURL']           = ['string'];
$meta['hideLoginLink']         = ['onoff'];

// Layout, Sidebars & TOC
$meta['containerWidth']        = ['multichoice', '_choices' => ['standard', 'wide', 'fluid']];
$meta['contentSurface']        = ['multichoice', '_choices' => ['clean', 'card', 'bordered']];
$meta['readingWidth']          = ['multichoice', '_choices' => ['optimal', 'wide', 'full']];
$meta['tableWidth']            = ['multichoice', '_choices' => ['full', 'auto']];
$meta['sidebarPosition']       = ['multichoice', '_choices' => ['left', 'right', 'both', 'none']];
$meta['sidebarStyle']          = ['multichoice', '_choices' => ['rail', 'minimal', 'card']];
$meta['rightSidebar']          = ['string'];
$meta['sidebarSticky']         = ['onoff'];
$meta['sidebarCollapsible']    = ['onoff'];
$meta['tocLayout']             = ['multichoice', '_choices' => ['aside', 'inline', 'none']];
$meta['tocCollapsible']        = ['onoff'];

// Content & Page Tools
$meta['pageToolsStyle']        = ['multichoice', '_choices' => ['compact', 'toolbar', 'none']];
$meta['showPageTools']         = ['multichoice', '_choices' => ['always', 'logged', 'never']];
$meta['showBreadcrumbs']       = ['onoff'];
$meta['showPageId']            = ['onoff'];
$meta['showPageInfo']          = ['onoff'];
$meta['showPageIcons']         = ['onoff'];
$meta['showHeadingAnchors']    = ['onoff'];
$meta['showBackToTop']         = ['onoff'];

// Footer
$meta['footerLayout']          = ['multichoice', '_choices' => ['detailed', 'minimal', 'none']];
$meta['footerText']            = ['string'];
$meta['showBadges']            = ['onoff'];
