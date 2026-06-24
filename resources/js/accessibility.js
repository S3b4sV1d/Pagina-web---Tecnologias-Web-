/**
 * Trux-up — Widget de Accesibilidad (WCAG 2.1)
 */

const STORAGE_KEY = 'trux_a11y_settings';

const DEFAULTS = {
  'font-size': 'normal',
  'contrast': 'normal',
  'cursor': 'normal',
  'reading-mask': false,
  'font-family': 'normal',
  'line-spacing': 'normal',
  'profile': null,
  'lang': 'es'
};

let settings = {};
let maskHandler = null;

function loadSettings() {
  try {
    const saved = localStorage.getItem(STORAGE_KEY);
    settings = saved ? { ...DEFAULTS, ...JSON.parse(saved) } : { ...DEFAULTS };
  } catch {
    settings = { ...DEFAULTS };
  }
}

function saveSettings() {
  localStorage.setItem(STORAGE_KEY, JSON.stringify(settings));
}

function applyAll() {
  const html = document.documentElement;

  html.setAttribute('data-a11y-active', 'true');

  if (settings.profile) {
    html.setAttribute('data-a11y-profile', settings.profile);
    html.removeAttribute('data-a11y-font-size');
    html.removeAttribute('data-a11y-contrast');
    html.removeAttribute('data-a11y-cursor');
    html.removeAttribute('data-a11y-font');
    html.removeAttribute('data-a11y-spacing');
  } else {
    html.removeAttribute('data-a11y-profile');
    html.setAttribute('data-a11y-font-size', settings['font-size']);
    html.setAttribute('data-a11y-contrast', settings.contrast);
    html.setAttribute('data-a11y-cursor', settings.cursor);

    if (settings['font-family'] === 'friendly') {
      html.setAttribute('data-a11y-font', 'friendly');
    } else {
      html.removeAttribute('data-a11y-font');
    }

    if (settings['line-spacing'] === 'wide') {
      html.setAttribute('data-a11y-spacing', 'wide');
    } else {
      html.removeAttribute('data-a11y-spacing');
    }
  }

  toggleReadingMask(settings['reading-mask']);
  syncUI();
  saveSettings();
}

function syncUI() {
  document.querySelectorAll('.a11y-option-btn').forEach(btn => {
    const setting = btn.dataset.setting;
    const value = btn.dataset.value;
    const isActive = settings[setting] === value;
    btn.classList.toggle('active', isActive);
    btn.setAttribute('aria-checked', isActive ? 'true' : 'false');
  });

  document.querySelectorAll('.a11y-profile-btn').forEach(btn => {
    const isActive = settings.profile === btn.dataset.profile;
    btn.setAttribute('aria-pressed', isActive ? 'true' : 'false');
  });

  const maskCheckbox = document.getElementById('a11y-reading-mask');
  if (maskCheckbox) {
    maskCheckbox.checked = settings['reading-mask'];
  }

  const langSelect = document.getElementById('a11y-lang');
  if (langSelect) {
    langSelect.value = settings.lang;
  }
}

function toggleReadingMask(active) {
  const overlay = document.getElementById('a11y-reading-mask-overlay');
  if (!overlay) return;

  if (active) {
    overlay.classList.add('active');
    overlay.setAttribute('aria-hidden', 'false');
    if (!maskHandler) {
      maskHandler = (e) => updateMaskPosition(e, overlay);
      document.addEventListener('mousemove', maskHandler, { passive: true });
    }
  } else {
    overlay.classList.remove('active');
    overlay.setAttribute('aria-hidden', 'true');
    if (maskHandler) {
      document.removeEventListener('mousemove', maskHandler);
      maskHandler = null;
    }
  }
}

function updateMaskPosition(e, overlay) {
  const stripHeight = 120;
  const top = Math.max(0, e.clientY - stripHeight / 2);
  const bottom = window.innerHeight - top - stripHeight;

  const maskTop = overlay.querySelector('.a11y-mask-top');
  const maskBottom = overlay.querySelector('.a11y-mask-bottom');

  if (maskTop) maskTop.style.height = top + 'px';
  if (maskBottom) maskBottom.style.height = Math.max(0, bottom) + 'px';
}

function openPanel() {
  const panel = document.getElementById('a11y-panel');
  const overlay = document.getElementById('a11y-overlay');
  const toggle = document.getElementById('a11y-toggle');

  if (!panel) return;

  panel.classList.add('open');
  panel.setAttribute('aria-hidden', 'false');
  overlay.classList.add('active');
  overlay.setAttribute('aria-hidden', 'false');
  toggle.setAttribute('aria-expanded', 'true');

  const closeBtn = document.getElementById('a11y-close');
  if (closeBtn) closeBtn.focus();

  trapFocus(panel);
}

function closePanel() {
  const panel = document.getElementById('a11y-panel');
  const overlay = document.getElementById('a11y-overlay');
  const toggle = document.getElementById('a11y-toggle');

  if (!panel) return;

  panel.classList.remove('open');
  panel.setAttribute('aria-hidden', 'true');
  overlay.classList.remove('active');
  overlay.setAttribute('aria-hidden', 'true');
  toggle.setAttribute('aria-expanded', 'false');

  releaseFocus();
  toggle.focus();
}

let focusTrapHandler = null;

function trapFocus(element) {
  const focusable = element.querySelectorAll(
    'button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])'
  );
  const first = focusable[0];
  const last = focusable[focusable.length - 1];

  focusTrapHandler = (e) => {
    if (e.key !== 'Tab') return;
    if (e.shiftKey) {
      if (document.activeElement === first) {
        e.preventDefault();
        last.focus();
      }
    } else {
      if (document.activeElement === last) {
        e.preventDefault();
        first.focus();
      }
    }
  };

  element.addEventListener('keydown', focusTrapHandler);
}

function releaseFocus() {
  const panel = document.getElementById('a11y-panel');
  if (panel && focusTrapHandler) {
    panel.removeEventListener('keydown', focusTrapHandler);
    focusTrapHandler = null;
  }
}

function resetAll() {
  settings = { ...DEFAULTS };
  applyAll();

  const html = document.documentElement;
  html.removeAttribute('data-a11y-profile');
  html.removeAttribute('data-a11y-font-size');
  html.removeAttribute('data-a11y-contrast');
  html.removeAttribute('data-a11y-cursor');
  html.removeAttribute('data-a11y-font');
  html.removeAttribute('data-a11y-spacing');
  html.removeAttribute('data-a11y-active');

  toggleReadingMask(false);
  syncUI();
  saveSettings();
}

function init() {
  loadSettings();

  const isDefault = Object.keys(DEFAULTS).every(key => settings[key] === DEFAULTS[key]);
  if (!isDefault) {
    applyAll();
  }

  const toggle = document.getElementById('a11y-toggle');
  const closeBtn = document.getElementById('a11y-close');
  const overlay = document.getElementById('a11y-overlay');
  const resetBtn = document.getElementById('a11y-reset');

  if (toggle) toggle.addEventListener('click', openPanel);
  if (closeBtn) closeBtn.addEventListener('click', closePanel);
  if (overlay) overlay.addEventListener('click', closePanel);
  if (resetBtn) resetBtn.addEventListener('click', resetAll);

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      const panel = document.getElementById('a11y-panel');
      if (panel && panel.classList.contains('open')) {
        closePanel();
      }
    }
  });

  document.querySelectorAll('.a11y-option-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      const settingName = btn.dataset.setting;
      const value = btn.dataset.value;

      settings.profile = null;
      settings[settingName] = value;
      applyAll();
    });
  });

  document.querySelectorAll('.a11y-profile-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      const profile = btn.dataset.profile;

      if (settings.profile === profile) {
        settings.profile = null;
      } else {
        settings.profile = profile;
      }
      applyAll();
    });
  });

  const maskCheckbox = document.getElementById('a11y-reading-mask');
  if (maskCheckbox) {
    maskCheckbox.addEventListener('change', () => {
      settings['reading-mask'] = maskCheckbox.checked;
      applyAll();
    });
  }

  const langSelect = document.getElementById('a11y-lang');
  if (langSelect) {
    langSelect.addEventListener('change', () => {
      const locale = langSelect.value;
      settings.lang = locale;
      saveSettings();

      const csrfToken = document.querySelector('meta[name="csrf-token"]');
      if (!csrfToken) return;

      fetch(`${window.BASE_URL}/lang/${locale}`, {
        method: 'POST',
        headers: {
          'X-CSRF-TOKEN': csrfToken.content,
          'Accept': 'application/json'
        }
      }).then(() => {
        window.location.reload();
      });
    });
  }
}

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', init);
} else {
  init();
}
