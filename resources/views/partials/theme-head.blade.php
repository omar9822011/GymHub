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
  @media (max-width: 991px) { #gym-arm { display: none; } }
  @media (max-width: 767px) {
    h1 { font-size: 1.5rem !important; }
    .card-body .table th, .card-body .table td { white-space: nowrap; font-size: .85rem; }
    .card-header form, .card-header .btn { width: 100%; }
    .card-header form { flex-wrap: wrap; }
    .card-header form .form-control, .card-header form .form-select { width: 100% !important; }
    .card-header form .btn { width: auto; flex: 1; }
  }
</style>
