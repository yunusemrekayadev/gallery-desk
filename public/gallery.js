document.addEventListener('click', (event) => {
  if (event.target instanceof Element && event.target.closest('[data-print]')) window.print();
});
document.addEventListener('submit', (event) => {
  const form = event.target;
  if (form instanceof HTMLFormElement && form.dataset.confirm && !window.confirm(form.dataset.confirm)) {
    event.preventDefault();
  }
});

(() => {
  const themeKey = 'gallery-desk.theme';
  const toggle = document.getElementById('theme-toggle');
  const themeColor = document.querySelector('meta[name="theme-color"]');
  const systemDark = window.matchMedia('(prefers-color-scheme: dark)');
  const stored = () => {
    try {
      const value = localStorage.getItem(themeKey);
      return value === 'light' || value === 'dark' ? value : null;
    } catch { return null; }
  };
  const apply = (theme) => {
    document.documentElement.dataset.theme = theme;
    if (themeColor) themeColor.content = theme === 'dark' ? '#14120f' : '#f7f4ec';
    if (!toggle) return;
    const label = theme === 'dark' ? toggle.dataset.toLight : toggle.dataset.toDark;
    toggle.setAttribute('aria-label', label);
    toggle.title = label;
  };
  apply(stored() ?? (systemDark.matches ? 'dark' : 'light'));
  if (toggle) {
    toggle.hidden = false;
    toggle.addEventListener('click', () => {
      const next = document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark';
      apply(next);
      try { localStorage.setItem(themeKey, next); } catch { /* the theme still applies for this visit */ }
    });
  }
  systemDark.addEventListener('change', (event) => {
    if (!stored()) apply(event.matches ? 'dark' : 'light');
  });
  window.addEventListener('storage', (event) => {
    if (event.key === themeKey || event.key === null) apply(stored() ?? (systemDark.matches ? 'dark' : 'light'));
  });
})();
