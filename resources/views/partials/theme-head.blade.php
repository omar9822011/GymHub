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
