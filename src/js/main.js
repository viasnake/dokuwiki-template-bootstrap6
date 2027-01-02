import '../scss/main.scss';
import { TOOLBAR_ICONS } from './toolbar-icons.js';

import Alert from 'bootstrap/js/dist/alert.js';
import Button from 'bootstrap/js/dist/button.js';
import Carousel from 'bootstrap/js/dist/carousel.js';
import Collapse from 'bootstrap/js/dist/collapse.js';
import Dialog from 'bootstrap/js/dist/dialog.js';
import Drawer from 'bootstrap/js/dist/drawer.js';
import Menu from 'bootstrap/js/dist/menu.js';
import Popover from 'bootstrap/js/dist/popover.js';
import ScrollSpy from 'bootstrap/js/dist/scrollspy.js';
import Tab from 'bootstrap/js/dist/tab.js';
import Toast from 'bootstrap/js/dist/toast.js';
import Toggler from 'bootstrap/js/dist/toggler.js';
import Tooltip from 'bootstrap/js/dist/tooltip.js';

window.DWBootstrap6 = {
  Alert,
  Button,
  Carousel,
  Collapse,
  Dialog,
  Drawer,
  Menu,
  Popover,
  ScrollSpy,
  Tab,
  Toast,
  Toggler,
  Tooltip,
};

const STORAGE_KEY = 'dw-bs6-theme';
const VALID_THEMES = ['light', 'dark', 'auto'];

function getCookieTheme() {
  try {
    const match = document.cookie.match(/(?:^|;\s*)dw_bs6_theme=(light|dark|auto)(?:;|$)/);
    return match ? match[1] : null;
  } catch {
    return null;
  }
}

function getStoredTheme() {
  const cookieVal = getCookieTheme();
  if (cookieVal) return cookieVal;
  try {
    const value = window.localStorage.getItem(STORAGE_KEY);
    return VALID_THEMES.includes(value) ? value : null;
  } catch {
    return null;
  }
}

function setStoredTheme(theme) {
  try {
    window.localStorage.setItem(STORAGE_KEY, theme);
  } catch {
    // Storage may be unavailable
  }
  try {
    document.cookie = `dw_bs6_theme=${theme}; Path=/; Max-Age=31536000; SameSite=Lax`;
  } catch {
    // Cookie may be unavailable
  }
}

function resolveColorMode(theme) {
  if (theme === 'auto') {
    return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
  }
  return theme;
}

function applyColorMode(theme, suppressTransitions = false) {
  const root = document.documentElement;
  if (suppressTransitions) {
    root.classList.add('dw-theme-switching');
  }
  const resolved = resolveColorMode(theme);
  root.setAttribute('data-bs-theme', resolved);
  root.setAttribute('data-dw-theme-pref', theme);
  root.style.colorScheme = resolved;
  const meta = document.querySelector('meta[name="color-scheme"]');
  if (meta) {
    meta.setAttribute('content', resolved);
  }
  if (suppressTransitions) {
    void root.offsetHeight;
    root.classList.remove('dw-theme-switching');
  }
}

function syncThemeSwitchers(theme) {
  document.querySelectorAll('[data-bs-theme-value]').forEach((btn) => {
    const isActive = btn.getAttribute('data-bs-theme-value') === theme;
    btn.classList.toggle('active', isActive);
    btn.setAttribute('aria-pressed', String(isActive));
  });

  document.querySelectorAll('[data-dw-theme-indicator]').forEach((indicator) => {
    const activeIcon = document.querySelector(`[data-bs-theme-value="${theme}"] svg`);
    if (activeIcon) {
      indicator.innerHTML = activeIcon.outerHTML;
    }
  });
}

function initColorModeSwitcher() {
  const root = document.documentElement;
  const switcherEnabled = root.dataset.dwColorSwitcher !== '0';
  const defaultTheme = root.dataset.dwDefaultColorMode || 'auto';
  const currentTheme = switcherEnabled ? (getStoredTheme() || defaultTheme) : defaultTheme;
  applyColorMode(currentTheme);
  syncThemeSwitchers(currentTheme);

  window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', () => {
    const active = switcherEnabled ? (getStoredTheme() || defaultTheme) : defaultTheme;
    if (active === 'auto') {
      applyColorMode('auto', true);
    }
  });

  if (!switcherEnabled) return;

  document.querySelectorAll('[data-bs-theme-value]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const next = btn.getAttribute('data-bs-theme-value');
      if (!VALID_THEMES.includes(next)) return;
      setStoredTheme(next);
      applyColorMode(next, true);
      syncThemeSwitchers(next);
    });
  });
}

function initCommandSearchDialog() {
  const dialogEl = document.getElementById('dw__search_dialog');
  const input = document.getElementById('dw__cmd_input');
  const results = document.getElementById('dw__cmd_results');
  if (!dialogEl || !input || !results) return;

  // Platform-aware keyboard hint
  const isMac = /Mac|iPhone|iPad|iPod/i.test(navigator.platform || navigator.userAgent);
  document.querySelectorAll('[data-dw-shortcut-kbd]').forEach((el) => {
    el.textContent = isMac ? '⌘K' : 'Ctrl K';
  });

  const dialog = Dialog.getOrCreateInstance(dialogEl);

  dialogEl.addEventListener('shown.bs.dialog', () => {
    input.focus();
    input.select();
  });

  // Global Ctrl+K / Cmd+K shortcut
  document.addEventListener('keydown', (event) => {
    if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 'k') {
      event.preventDefault();
      if (dialogEl.open) {
        dialog.hide();
      } else {
        dialog.show();
      }
      return;
    }

    // Pressing '/' outside text inputs opens search dialog
    if (
      event.key === '/' &&
      !event.ctrlKey &&
      !event.metaKey &&
      !event.altKey &&
      !dialogEl.open &&
      !/^(INPUT|TEXTAREA|SELECT)$/i.test(document.activeElement?.tagName || '') &&
      !document.activeElement?.isContentEditable
    ) {
      event.preventDefault();
      dialog.show();
    }
  });

  // Debounced live DokuWiki AJAX Quicksearch inside the dialog + keyboard arrow navigation
  let timer = null;
  let controller = null;
  let activeIndex = -1;
  const ajaxUrl = input.dataset.ajaxUrl;
  const emptyHint = results.querySelector('.dw-cmd-empty');

  const getLinks = () => Array.from(results.querySelectorAll('a[href]'));

  const setActive = (idx) => {
    const links = getLinks();
    links.forEach((link) => {
      link.classList.remove('is-selected');
      link.removeAttribute('aria-selected');
    });
    if (idx < 0 || idx >= links.length) {
      activeIndex = -1;
      return;
    }
    activeIndex = idx;
    const target = links[activeIndex];
    target.classList.add('is-selected');
    target.setAttribute('aria-selected', 'true');
    target.scrollIntoView({ block: 'nearest' });
  };

  dialogEl.addEventListener('show.bs.dialog', () => {
    setActive(-1);
  });

  input.addEventListener('keydown', (event) => {
    if (event.isComposing) return;
    const links = getLinks();
    if (links.length === 0) return;

    if (event.key === 'Enter' && links[activeIndex]) {
      event.preventDefault();
      links[activeIndex].click();
    } else if (event.key === 'ArrowDown') {
      event.preventDefault();
      setActive((activeIndex + 1) % links.length);
    } else if (event.key === 'ArrowUp') {
      event.preventDefault();
      setActive(activeIndex <= 0 ? links.length - 1 : activeIndex - 1);
    }
  });

  input.addEventListener('input', () => {
    const query = input.value.trim();
    if (timer) window.clearTimeout(timer);
    if (controller) controller.abort();

    // Invalidate links immediately without re-announcing the hint on every keystroke.
    activeIndex = -1;
    if (!results.contains(emptyHint)) results.replaceChildren(emptyHint ?? '');
    if (!query || !ajaxUrl) return;

    timer = window.setTimeout(async () => {
      controller = new AbortController();
      const { signal } = controller;
      try {
        const body = new URLSearchParams({ call: 'qsearch', q: query });
        const resp = await fetch(ajaxUrl, {
          method: 'POST',
          headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
          body,
          signal,
        });
        if (!resp.ok) return;
        const html = (await resp.text()).trim();
        if (html && !signal.aborted && input.value.trim() === query) {
          results.innerHTML = html;
        }
      } catch {
        // The full-text form remains available when quicksearch fails.
      }
    }, 180);
  });
}

function initSearchFilters() {
  document.querySelectorAll('form.search-results-form .advancedOptions').forEach((filters, index) => {
    // DokuWiki's search.js toggles .advancedOptions and aria-hidden from a saved preference.
    filters.classList.replace('advancedOptions', 'dw-search-filters');
    filters.style.removeProperty('display');
    filters.removeAttribute('aria-hidden');

    filters.querySelectorAll(':scope > .toggle').forEach((toggle) => {
      const current = toggle.querySelector(':scope > .current');
      const list = toggle.querySelector(':scope > ul');
      if (!current || !list) return;

      const details = document.createElement('details');
      details.name = `dw-search-filters-${index}`;
      details.className = toggle.className;
      const summary = document.createElement('summary');
      summary.className = current.className;
      summary.append(...current.childNodes);
      current.replaceWith(summary);
      list.removeAttribute('aria-expanded');
      details.append(...toggle.childNodes);
      toggle.replaceWith(details);

      details.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && details.open) {
          details.open = false;
          summary.focus();
        }
      });
    });
  });
}

function initScrollSpy() {
  const tocNav = document.querySelector('#dw__toc .dw-toc-nav');
  if (!tocNav || !tocNav.querySelector('a[href^="#"]')) return;

  const navbar = document.getElementById('dw__navbar');
  const offsetPx = (navbar ? navbar.offsetHeight : 56) + 24;

  ScrollSpy.getOrCreateInstance(document.body, {
    target: '#dw__toc .dw-toc-nav',
    topMargin: `${offsetPx}px`,
  });
}

function initHeadingAnchors() {
  const content = document.querySelector('.dw-content[data-dw-anchors="1"]');
  if (!content) return;

  content.querySelectorAll('h1[id], h2[id], h3[id], h4[id]').forEach((heading) => {
    if (heading.querySelector('.dw-anchor-link')) return;
    const anchor = document.createElement('a');
    anchor.className = 'dw-anchor-link';
    anchor.href = `#${heading.id}`;
    anchor.setAttribute('aria-label', heading.textContent.trim());
    anchor.textContent = '#';
    heading.appendChild(anchor);
  });
}

function initNavbarHeightSync() {
  const navbar = document.getElementById('dw__navbar');
  if (!navbar) return;

  const sync = () => {
    const h = Math.round(navbar.getBoundingClientRect().height);
    if (h > 0) {
      document.documentElement.style.setProperty('--dw-navbar-actual-height', `${h}px`);
    }
  };

  sync();
  if (typeof ResizeObserver !== 'undefined') {
    new ResizeObserver(sync).observe(navbar);
  } else {
    window.addEventListener('resize', sync, { passive: true });
  }
}

function initBackToTop() {
  const btn = document.getElementById('dw__back_to_top');
  if (btn) {
    const update = () => {
      btn.classList.toggle('is-visible', window.scrollY > 260);
    };
    update();
    window.addEventListener('scroll', update, { passive: true });
  }

  document.querySelectorAll('a[href="#dokuwiki__top"]').forEach((link) => {
    link.addEventListener('click', (event) => {
      event.preventDefault();
      const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      window.scrollTo({ top: 0, behavior: reduced ? 'auto' : 'smooth' });
      if (window.location.hash) {
        history.replaceState(null, '', window.location.pathname + window.location.search);
      }
    });
  });
}

function initTooltipsAndPopovers() {
  document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach((el) => {
    Tooltip.getOrCreateInstance(el);
  });
  document.querySelectorAll('[data-bs-toggle="popover"]').forEach((el) => {
    Popover.getOrCreateInstance(el);
  });
}

async function copyText(text) {
  if (navigator.clipboard && window.isSecureContext) {
    await navigator.clipboard.writeText(text);
    return;
  }
  const textarea = document.createElement('textarea');
  textarea.value = text;
  textarea.setAttribute('readonly', '');
  textarea.style.position = 'fixed';
  textarea.style.opacity = '0';
  document.body.appendChild(textarea);
  textarea.select();
  const ok = document.execCommand('copy');
  textarea.remove();
  if (!ok) {
    throw new Error('Copy command failed');
  }
}

function showCopyToast(message) {
  let container = document.getElementById('dw__toast_container');
  if (!container) {
    container = document.createElement('div');
    container.id = 'dw__toast_container';
    container.className = 'toast-container position-fixed bottom-0 end-0 p-3 print:d-none';
    document.body.appendChild(container);
  }

  container.querySelectorAll('.toast[data-dw-copy-toast]').forEach((el) => {
    Toast.getInstance(el)?.dispose();
    el.remove();
  });

  const toastEl = document.createElement('div');
  toastEl.className = 'toast';
  toastEl.dataset.dwCopyToast = '1';
  toastEl.setAttribute('role', 'status');
  toastEl.setAttribute('aria-live', 'polite');
  toastEl.setAttribute('aria-atomic', 'true');

  const row = document.createElement('div');
  row.className = 'd-flex align-items-center';

  const body = document.createElement('div');
  body.className = 'toast-body flex-grow-1';
  body.textContent = message;

  const closeBtn = document.createElement('button');
  closeBtn.type = 'button';
  closeBtn.className = 'btn-close me-2 flex-shrink-0';
  closeBtn.setAttribute('data-bs-dismiss', 'toast');
  closeBtn.setAttribute('aria-label', 'Close');

  row.append(body, closeBtn);
  toastEl.appendChild(row);
  container.appendChild(toastEl);

  toastEl.addEventListener('hidden.bs.toast', () => {
    Toast.getInstance(toastEl)?.dispose();
    toastEl.remove();
  }, { once: true });

  Toast.getOrCreateInstance(toastEl, { delay: 2800 }).show();
}

function initShareActions() {
  document.querySelectorAll('[data-dw-copy-url]').forEach((btn) => {
    btn.addEventListener('click', async (event) => {
      event.preventDefault();
      const url = btn.getAttribute('data-dw-copy-url') || window.location.href;
      try {
        await copyText(url);
        showCopyToast(btn.dataset.copiedLabel || 'Copied');
      } catch {
        // Clipboard permission denied
      }
    });
  });

  document.querySelectorAll('[data-dw-print]').forEach((btn) => {
    btn.addEventListener('click', (event) => {
      event.preventDefault();
      window.print();
    });
  });
}

function initProseMirrorDropdownClamp() {
  document.addEventListener('click', (event) => {
    const target = event.target instanceof Element ? event.target : null;
    const trigger = target?.closest('.prosemirror_wrapper .menubar .menuitem.dropdown');
    if (!trigger) return;

    const dropdown = trigger.querySelector(':scope > .dropdown_content');
    if (!(dropdown instanceof HTMLElement)) return;

    window.requestAnimationFrame(() => {
      dropdown.style.removeProperty('left');
      dropdown.style.removeProperty('right');
      dropdown.style.removeProperty('transform');

      const rect = dropdown.getBoundingClientRect();
      if (rect.width === 0) return;

      const pad = 8;
      if (rect.right > window.innerWidth - pad) {
        dropdown.style.left = 'auto';
        dropdown.style.right = '0';
        const flipped = dropdown.getBoundingClientRect();
        if (flipped.left < pad) {
          dropdown.style.transform = `translateX(${Math.round(pad - flipped.left)}px)`;
        }
      } else if (rect.left < pad) {
        dropdown.style.left = '0';
        dropdown.style.right = 'auto';
        const shifted = dropdown.getBoundingClientRect();
        if (shifted.left < pad) {
          dropdown.style.transform = `translateX(${Math.round(pad - shifted.left)}px)`;
        }
      }
    });
  });
}

function initBootswrapperCompat() {
  document.querySelectorAll('.bs-wrap.alert [data-dismiss="alert"]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const alertEl = btn.closest('.alert');
      if (alertEl) {
        Alert.getOrCreateInstance(alertEl).close();
      }
    });
  });
}

function upgradeToolbarContainer(container) {
  if (!container) return;

  container.querySelectorAll('button.toolbutton img').forEach((img) => {
    const src = img.getAttribute('src') || '';
    const file = src.split('/').pop()?.split('?')[0] || '';
    const inner = TOOLBAR_ICONS[file];
    if (!inner) return;

    const svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
    svg.setAttribute('class', 'dw-icon');
    svg.setAttribute('viewBox', '0 0 16 16');
    svg.setAttribute('width', '16');
    svg.setAttribute('height', '16');
    svg.setAttribute('fill', 'currentColor');
    svg.setAttribute('aria-hidden', 'true');
    svg.innerHTML = inner;
    img.replaceWith(svg);
  });
}

function initModernToolbarIcons() {
  const toolbar = document.getElementById('tool__bar');
  if (toolbar) {
    upgradeToolbarContainer(toolbar);
    const observer = new MutationObserver(() => upgradeToolbarContainer(toolbar));
    observer.observe(toolbar, { childList: true, subtree: true });
  }

  const sizeCtl = document.getElementById('size__ctl');
  if (sizeCtl) {
    const upgradeSize = () => {
      sizeCtl.querySelectorAll('img').forEach((img) => {
        const src = img.getAttribute('src') || '';
        const file = src.split('/').pop()?.split('?')[0] || '';
        const inner = TOOLBAR_ICONS[file];
        if (!inner) return;

        // Keep original img hidden or swap visually via inline SVG data URI so DokuWiki's jQuery click handler stays bound on the img!
        const svgData = `data:image/svg+xml,${encodeURIComponent(
          `<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="#64748b">${inner}</svg>`
        )}`;
        if (img.src !== svgData) {
          img.src = svgData;
        }
      });
    };
    upgradeSize();
    const obs = new MutationObserver(upgradeSize);
    obs.observe(sizeCtl, { childList: true, subtree: true });
  }
}

function initMobileSidebarDrawer() {
  const drawerBody = document.getElementById('dw__sidebar_drawer_body');
  if (!drawerBody) return;

  const leftSlot = document.querySelector('#dokuwiki__aside .dw-sidebar-inner');
  const rightSlot = document.querySelector('#dokuwiki__rightaside .dw-sidebar-inner');
  const leftBody = leftSlot?.querySelector('.dw-sidebar-body') || null;
  const rightBody = rightSlot?.querySelector('.dw-sidebar-body') || null;
  if (!leftBody && !rightBody) return;

  const sep = leftBody && rightBody ? document.createElement('hr') : null;
  if (sep) sep.className = 'my-3';

  const drawerEl = document.getElementById('dw__sidebar_drawer');
  const mq = window.matchMedia('(max-width: 1023.98px)');
  const sync = (isMobile) => {
    if (isMobile) {
      if (leftBody) drawerBody.appendChild(leftBody);
      if (sep) drawerBody.appendChild(sep);
      if (rightBody) drawerBody.appendChild(rightBody);
    } else {
      if (drawerEl?.open) {
        Drawer.getOrCreateInstance(drawerEl).hide();
      }
      sep?.remove();
      if (leftBody && leftSlot) leftSlot.appendChild(leftBody);
      if (rightBody && rightSlot) rightSlot.appendChild(rightBody);
    }
  };

  sync(mq.matches);
  mq.addEventListener('change', (e) => sync(e.matches));
}

function initCollapsiblePanel({ attr, storageKey, selector, onShow = null }) {
  const root = document.documentElement;

  const syncButtons = () => {
    const hidden = root.getAttribute(attr) === '1';
    document.querySelectorAll(selector).forEach((btn) => {
      btn.setAttribute('aria-expanded', String(!hidden));
    });
  };

  syncButtons();

  document.addEventListener('click', (event) => {
    const target = event.target instanceof Element ? event.target : null;
    if (!target || !target.closest(selector)) return;

    const nextHidden = root.getAttribute(attr) !== '1';
    if (nextHidden) {
      root.setAttribute(attr, '1');
    } else {
      root.removeAttribute(attr);
    }
    try {
      if (nextHidden) {
        window.localStorage.setItem(storageKey, '1');
      } else {
        window.localStorage.removeItem(storageKey);
      }
    } catch {
      // Storage may be unavailable
    }
    syncButtons();
    if (!nextHidden && typeof onShow === 'function') {
      onShow();
    }
  });
}

function initCollapsiblePanels() {
  initCollapsiblePanel({
    attr: 'data-dw-sidebar-hidden',
    storageKey: 'dw-bs6-sidebar-hidden',
    selector: '[data-dw-sidebar-toggle="left"]',
  });

  initCollapsiblePanel({
    attr: 'data-dw-rightsidebar-hidden',
    storageKey: 'dw-bs6-rightsidebar-hidden',
    selector: '[data-dw-sidebar-toggle="right"]',
  });

  initCollapsiblePanel({
    attr: 'data-dw-toc-hidden',
    storageKey: 'dw-bs6-toc-hidden',
    selector: '[data-dw-toc-toggle]',
    onShow: () => {
      const spy = ScrollSpy.getInstance(document.body);
      if (spy) {
        spy.refresh();
      } else {
        initScrollSpy();
      }
    },
  });
}

document.addEventListener('DOMContentLoaded', () => {
  initColorModeSwitcher();
  initNavbarHeightSync();
  initMobileSidebarDrawer();
  initCollapsiblePanels();
  initCommandSearchDialog();
  initSearchFilters();
  initModernToolbarIcons();
  initHeadingAnchors();
  initScrollSpy();
  initBackToTop();
  initTooltipsAndPopovers();
  initShareActions();
  initBootswrapperCompat();
  initProseMirrorDropdownClamp();
});
