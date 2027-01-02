<?php
/**
 * FOUC-free inline color mode initializer (runs in <head> before CSS/paint).
 *
 * When a visitor has selected Light/Dark (stored in cookie `dw_bs6_theme`) or the site
 * default is explicit, PHP emits the exact `<meta name="color-scheme">` and inline
 * `color-scheme` from byte zero. When mode is `auto` (no cookie yet), `<meta name="color-scheme">`
 * is created by the inline script AFTER reading `localStorage` so a Dark-OS browser never
 * paints a black canvas before JS resolves a stored Light preference.
 *
 * @license Apache-2.0
 */

if (!defined('DOKU_INC')) {
    die();
}

$tpl = bs6_tpl();
$switcherEnabled = $tpl->getBool('showColorModeSwitcher', true);
$sidebarCollapsible = $tpl->getBool('sidebarCollapsible', false);
$tocCollapsible = $tpl->getBool('tocCollapsible', false);
$effectiveColorMode = $tpl->getEffectiveColorMode();
$hasThemeCookie = $switcherEnabled && isset($_COOKIE['dw_bs6_theme']) && in_array((string) $_COOKIE['dw_bs6_theme'], ['auto', 'light', 'dark'], true);
?>
<?php if ($effectiveColorMode !== 'auto'): ?>
<meta name="color-scheme" content="<?php echo hsc($effectiveColorMode); ?>" />
<?php else: ?>
<noscript><meta name="color-scheme" content="light dark" /></noscript>
<?php endif; ?>
<script>
(() => {
  const key = 'dw-bs6-theme';
  const cookieName = 'dw_bs6_theme';
  const valid = ['light', 'dark', 'auto'];
  const switcherEnabled = <?php echo $switcherEnabled ? 'true' : 'false'; ?>;
  const hasCookie = <?php echo $hasThemeCookie ? 'true' : 'false'; ?>;
  const fallback = <?php echo json_encode($effectiveColorMode, JSON_HEX_TAG); ?>;
  let stored = null;
  if (switcherEnabled && !hasCookie) {
    try {
      const val = localStorage.getItem(key);
      if (valid.includes(val)) stored = val;
    } catch {}
  }
  const pref = stored || fallback;
  if (switcherEnabled && stored && !document.cookie.includes(cookieName + '=' + stored)) {
    document.cookie = cookieName + '=' + stored + '; Path=/; Max-Age=31536000; SameSite=Lax';
  }
  const resolved = pref === 'auto'
    ? (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light')
    : pref;
  const root = document.documentElement;
  root.setAttribute('data-bs-theme', resolved);
  root.setAttribute('data-dw-theme-pref', pref);
  root.style.colorScheme = resolved;
  let meta = document.querySelector('meta[name="color-scheme"]');
  if (!meta) {
    meta = document.createElement('meta');
    meta.name = 'color-scheme';
    document.head.appendChild(meta);
  }
  meta.setAttribute('content', resolved);
  try {
    if (<?php echo $sidebarCollapsible ? 'true' : 'false'; ?>) {
      if (localStorage.getItem('dw-bs6-sidebar-hidden') === '1') {
        root.setAttribute('data-dw-sidebar-hidden', '1');
      }
      if (localStorage.getItem('dw-bs6-rightsidebar-hidden') === '1') {
        root.setAttribute('data-dw-rightsidebar-hidden', '1');
      }
    }
    if (<?php echo $tocCollapsible ? 'true' : 'false'; ?> && localStorage.getItem('dw-bs6-toc-hidden') === '1') {
      root.setAttribute('data-dw-toc-hidden', '1');
    }
  } catch {}
})();
</script>
