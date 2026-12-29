<script>
  window.themeKey = 'gym-theme-{{ auth()->id() ?? 'guest' }}';
  try {
    const saved = localStorage.getItem(window.themeKey);
    if (saved) document.documentElement.setAttribute('data-bs-theme', saved);
  } catch (e) {}
</script>
<style>
  img, svg, canvas { max-width: 100%; }
  .card-body.p-0 { overflow-x: auto; }
  @media (max-width: 767px) {
    h1 { font-size: 1.5rem !important; }
    .card-header form { display: flex; flex-wrap: wrap; width: 100%; }
    .card-header form .form-control { flex: 1 1 0; width: auto !important; min-width: 0; }
    .card-header form .form-select { width: 100% !important; }
    .card-header > a.btn { width: 100%; }
    .card-body > a.btn, .card-body > form { width: 100%; }
    .card-body > form .form-control { flex: 1 1 0; width: auto !important; min-width: 0; }
    table.gh-cards, table.gh-cards tbody, table.gh-cards tr, table.gh-cards td { display: block; width: 100%; }
    table.gh-cards thead { display: none; }
    table.gh-cards tr { padding: 10px 0; border-bottom: 1px solid var(--bs-border-color); }
    table.gh-cards td { display: flex; justify-content: space-between; align-items: center; gap: 16px; padding: 6px 16px !important; border: 0 !important; box-shadow: none !important; text-align: end; overflow-wrap: anywhere; font-size: .9rem; }
    table.gh-cards td[data-label]::before { content: attr(data-label); color: var(--bs-secondary-color); font-weight: 700; white-space: nowrap; }
    table.gh-cards td[colspan] { justify-content: center; text-align: center; }
    table.gh-cards .progress { min-width: 120px; }
  }
</style>
<script>
  document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.card table.table').forEach((table) => {
      const heads = [...table.querySelectorAll('thead th')].map((th) => th.textContent.trim());
      if (!heads.length) return;
      table.classList.add('gh-cards');
      table.querySelectorAll('tbody tr').forEach((row) => {
        [...row.children].forEach((cell, i) => {
          if (!cell.hasAttribute('colspan') && heads[i]) cell.dataset.label = heads[i];
        });
      });
    });
  });
</script>
@include('partials.confirm')
@include('partials.select')
<style>
  html body .small-box.text-bg-primary, html body .small-box.text-bg-success, html body .small-box.text-bg-warning { background: rgba(34,197,94,.12) !important; border: 1px solid rgba(34,197,94,.35) !important; color: #86efac !important; }
  html[data-bs-theme="light"] body .small-box.text-bg-primary, html[data-bs-theme="light"] body .small-box.text-bg-success, html[data-bs-theme="light"] body .small-box.text-bg-warning { background: rgba(34,197,94,.1) !important; color: #15803d !important; }
  html body .small-box.text-bg-primary *, html body .small-box.text-bg-success *, html body .small-box.text-bg-warning * { color: inherit !important; }
  html body .badge.text-bg-success { background: rgba(34,197,94,.18) !important; color: #4ade80 !important; }
  html[data-bs-theme="light"] body .badge.text-bg-success { color: #15803d !important; }
</style>
<style>
  h1 { font-size: clamp(1.4rem, 1.1rem + 1.4vw, 2rem) !important; }
  html body .btn, html body .form-control, html body .form-select { min-height: 46px; }
  html body .btn { display: inline-flex; align-items: center; justify-content: center; gap: 6px; border-radius: 12px; }
  html body .btn-sm { min-height: 40px; min-width: 40px; }
  html body .card { border-radius: 16px; }
  html body .card-header form { display: flex; flex-wrap: wrap; align-items: stretch; gap: 8px; flex: 1 1 320px; max-width: 640px; }
  html body .card-header form .form-control:not([type=hidden]) { flex: 1 1 180px; width: auto !important; min-width: 0; margin: 0; }
  html body .card-header form .gh-select { flex: 1 1 130px; width: auto; min-width: 0; margin: 0; }
  html body .card-header form .btn { flex: 0 0 auto; width: auto; min-width: 46px; height: 46px; padding-inline: 14px; }
  .small-box.text-bg-warning, .small-box-gym { cursor: pointer; }
  .small-box h3 { font-size: clamp(1.5rem, 1.1rem + 1.6vw, 2.3rem) !important; }
  .small-box p { font-size: clamp(.8rem, .75rem + .3vw, 1rem); }
  :focus-visible { outline: 2px solid #22c55e; outline-offset: 2px; }
  @media (max-width: 767px) {
    html body .app-content .container-fluid, html body .app-content-header .container-fluid { padding-inline: 12px; }
    html body .app-content .row > [class*="col-"].col-6 { padding-inline: 6px; }
    html body .small-box { height: calc(100% - 12px); margin-bottom: 12px; }
    html body .small-box-icon { display: none; }
    html body .card-header form { flex: 1 1 100%; max-width: none; }
  }
  @media (min-width: 1600px) { .app-content .container-fluid, .app-content-header .container-fluid { max-width: 1500px; } }
</style>
