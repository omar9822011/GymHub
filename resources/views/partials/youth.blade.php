<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Rubik:wght@400;500;600;700;800&display=swap">
<style>
  body, h1, h2, h3, h4, h5, h6, button, input, select, textarea, .btn { font-family: 'Rubik', 'Tajawal', system-ui, sans-serif !important; }
  h1, h2, h3 { font-weight: 800; }
  .btn:active, .nav-link:active, .small-box:active { transform: scale(.95); }

  @media (max-width: 767.98px) {
    .app-content-header { padding-top: 14px; }
    .app-content-header h1 { font-size: 1.5rem; }
    .form-control, .form-select { font-size: 16px; min-height: 48px; }
    .btn { min-height: 44px; }
    .card { border-radius: 20px; }
    .app-footer { display: none; }
    .app-main { padding-bottom: calc(96px + env(safe-area-inset-bottom, 0px)); }
    .row > *:has(> .small-box) { width: 50%; }
    .small-box { border-radius: 20px; height: calc(100% - 1rem); }
    .small-box .inner { padding: 14px; }
    .small-box .inner h3 { font-size: 1.6rem; }
    .small-box .inner p { font-size: .82rem; }
    .small-box .small-box-icon { display: none; }

    table.gh-cards, table.gh-cards tbody, table.gh-cards tr, table.gh-cards td { display: block; width: 100%; }
    table.gh-cards thead, table.gh-cards tr:has(> th) { display: none; }
    table.gh-cards tr { margin: 10px auto; width: calc(100% - 20px); border: 1px solid var(--bs-border-color); border-radius: 18px; padding: 6px 0; }
    table.gh-cards td { display: flex; justify-content: space-between; align-items: center; gap: 12px; border: 0; padding: 7px 14px !important; white-space: normal; }
    table.gh-cards td[data-label]::before { content: attr(data-label); color: var(--bs-secondary-color); font-size: .8rem; }

    .gh-tabs { position: fixed; bottom: 0; left: 0; right: 0; z-index: 1030; display: flex; justify-content: space-around; padding: 8px 6px calc(8px + env(safe-area-inset-bottom, 0px)); background: color-mix(in srgb, var(--bs-body-bg) 85%, transparent); backdrop-filter: blur(14px); border-top: 1px solid var(--bs-border-color); border-radius: 22px 22px 0 0; }
    .gh-tabs a { flex: 1; display: flex; flex-direction: column; align-items: center; gap: 2px; text-decoration: none; color: var(--bs-secondary-color); font-size: .72rem; font-weight: 600; border-radius: 14px; padding: 6px 0; transition: .15s; }
    .gh-tabs i { font-size: 1.3rem; }
    .gh-tabs a.on { color: var(--gym, #16a34a); background: color-mix(in srgb, var(--gym, #16a34a) 15%, transparent); }
    .gh-tabs a:active { transform: scale(.9); }
  }
  @media (min-width: 768px) { .gh-tabs { display: none; } }
</style>
<script>
document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('table').forEach((table) => {
    const heads = [...table.querySelectorAll('tr:first-child > th')].map((th) => th.textContent.trim());
    if (!heads.length) return;
    table.classList.add('gh-cards');
    table.querySelectorAll('tr').forEach((row) => [...row.children].forEach((cell, i) => {
      if (cell.tagName === 'TD' && cell.colSpan === 1 && heads[i]) cell.dataset.label = heads[i];
    }));
  });
});
</script>
