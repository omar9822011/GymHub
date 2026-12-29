@php
  $ar = app()->getLocale() === 'ar';
  $now = now();
  $periods = [
    [$ar ? 'اليوم' : 'Today', $now->copy()->startOfDay(), $now->copy()->endOfDay(), 'bi-calendar-day'],
    [$ar ? 'هذا الشهر' : 'This month', $now->copy()->startOfMonth(), $now->copy()->endOfMonth(), 'bi-calendar-month'],
    [$ar ? 'هذه السنة' : 'This year', $now->copy()->startOfYear(), $now->copy()->endOfYear(), 'bi-calendar3'],
  ];
@endphp
<dialog id="gh-revenue">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="h4 fw-bold m-0">{{ $ar ? 'الإيرادات' : 'Revenue' }}</h2>
    <button type="button" class="btn-close" aria-label="{{ $ar ? 'إغلاق' : 'Close' }}"></button>
  </div>
  <div class="rev-grid">
    @foreach ($periods as [$label, $from, $to, $icon])
      @php $query = \App\Models\Payment::whereBetween('paid_at', [$from, $to]); @endphp
      <div class="rev-card">
        <i class="bi {{ $icon }}"></i>
        <div class="rev-label">{{ $label }}</div>
        <div class="rev-sum">{{ number_format((clone $query)->sum('amount'), 2) }} <small>{{ \App\Models\Setting::currency() }}</small></div>
        <div class="text-secondary">{{ $ar ? 'عدد الدفعات' : 'Payments' }}: {{ $query->count() }}</div>
      </div>
    @endforeach
  </div>
</dialog>
<style>
  .small-box-gym { cursor: pointer; }
  #gh-revenue { margin: auto; width: 92vw; max-width: 1100px; height: 82vh; padding: 28px; border-radius: 22px; border: 1px solid rgba(34,197,94,.35); background: var(--bs-body-bg); color: var(--bs-body-color); box-shadow: 0 24px 70px rgba(0,0,0,.5); }
  #gh-revenue::backdrop { background: rgba(0,0,0,.7); }
  #gh-revenue .rev-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(230px, 1fr)); gap: 18px; height: calc(100% - 64px); overflow-y: auto; }
  #gh-revenue .rev-card { display: flex; flex-direction: column; justify-content: center; align-items: center; gap: 10px; padding: 24px; min-height: 180px; border-radius: 18px; background: rgba(34,197,94,.1); border: 1px solid rgba(34,197,94,.3); text-align: center; }
  #gh-revenue .rev-card i { font-size: 2.2rem; color: #22c55e; }
  #gh-revenue .rev-label { font-weight: 700; font-size: 1.1rem; }
  #gh-revenue .rev-sum { font-weight: 800; font-size: clamp(1.8rem, 4vw, 2.8rem); color: #22c55e; }
</style>
<script>
(() => {
  const box = document.getElementById('gh-revenue');
  const card = document.querySelector('.small-box-gym');
  if (!card) return;
  card.tabIndex = 0;
  card.setAttribute('role', 'button');
  card.addEventListener('click', () => box.showModal());
  card.addEventListener('keydown', (e) => {
    if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); box.showModal(); }
  });
  box.querySelector('.btn-close').onclick = () => box.close();
  box.onclick = (e) => { if (e.target === box) box.close(); };
})();
</script>
