(() => {
  let theme = null;
  try { theme = localStorage.getItem('gallery-desk.theme'); } catch { /* storage blocked */ }
  if (theme !== 'light' && theme !== 'dark') theme = matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
  document.documentElement.dataset.theme = theme;
})();
