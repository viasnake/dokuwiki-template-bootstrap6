<?php
/**
 * FOUC-free inline color mode initializer (runs in <head> before CSS/paint).
 *
 * @license Apache-2.0
 */

if (!defined('DOKU_INC')) {
    die();
}

$defaultColorMode = bs6_tpl()->getDefaultColorMode();
$initialColorScheme = $defaultColorMode === 'auto' ? 'light dark' : $defaultColorMode;
?>
<meta name="color-scheme" content="<?php echo hsc($initialColorScheme); ?>" />
<script>
(() => {
  const key = 'dw-bs6-theme';
  const valid = ['light', 'dark', 'auto'];
  const fallback = <?php echo json_encode($defaultColorMode, JSON_HEX_TAG); ?>;
  let stored = null;
  try {
    const val = localStorage.getItem(key);
    if (valid.includes(val)) stored = val;
  } catch {}
  const pref = stored || fallback;
  const resolved = pref === 'auto'
    ? (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light')
    : pref;
  const root = document.documentElement;
  root.setAttribute('data-bs-theme', resolved);
  root.setAttribute('data-dw-theme-pref', pref);
  root.style.colorScheme = resolved;
  const meta = document.querySelector('meta[name="color-scheme"]');
  if (meta) meta.setAttribute('content', resolved);
})();
</script>
