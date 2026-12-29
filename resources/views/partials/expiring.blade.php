@php
  $ar = app()->getLocale() === 'ar';
  $items = \App\Models\Subscription::with(['member', 'membershipPlan'])
    ->where('status', 'active')
    ->whereDate('end_date', '>=', today())
    ->whereDate('end_date', '<=', today()->addDays(7))
    ->orderBy('end_date')
    ->get();
@endphp
<dialog id="gh-expiring">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="h4 fw-bold m-0">{{ $ar ? 'اشتراكات تنتهي خلال 7 أيام' : 'Expiring within 7 days' }} ({{ $items->count() }})</h2>
    <button type="button" class="btn-close" aria-label="{{ $ar ? 'إغلاق' : 'Close' }}"></button>
  </div>
  <div class="exp-grid">
    @forelse ($items as $item)
      @php $left = (int) today()->diffInDays($item->end_date->copy()->startOfDay(), false); @endphp
      <div class="exp-card">
        <div class="fw-bold fs-5">{{ $item->member?->full_name ?? '—' }}</div>
        <div dir="ltr">{{ $item->member?->phone }}</div>
        <div class="text-secondary">{{ $item->membershipPlan?->name }} · {{ $item->end_date->format('Y-m-d') }}</div>
        <div class="exp-left">{{ $left === 0 ? ($ar ? 'ينتهي اليوم' : 'Ends today') : ($ar ? "متبقي $left يوم" : "$left days left") }}</div>
      </div>
    @empty
      <div class="exp-empty"><i class="bi bi-check-circle"></i>{{ $ar ? 'لا توجد اشتراكات تنتهي قريباً' : 'Nothing expiring soon' }}</div>
    @endforelse
  </div>
</dialog>
<style>
  #gh-expiring { margin: auto; width: 92vw; max-width: 1100px; height: 82vh; padding: 28px; border-radius: 22px; border: 1px solid rgba(34,197,94,.35); background: var(--bs-body-bg); color: var(--bs-body-color); box-shadow: 0 24px 70px rgba(0,0,0,.5); }
  #gh-expiring::backdrop { background: rgba(0,0,0,.7); }
  #gh-expiring .exp-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 14px; align-content: start; height: calc(100% - 64px); overflow-y: auto; }
  #gh-expiring .exp-card { display: flex; flex-direction: column; align-items: center; gap: 6px; padding: 18px; border-radius: 16px; background: rgba(34,197,94,.1); border: 1px solid rgba(34,197,94,.3); text-align: center; }
  #gh-expiring .exp-left { color: #22c55e; font-weight: 800; }
  #gh-expiring .exp-empty { grid-column: 1 / -1; text-align: center; padding: 60px 0; font-size: 1.1rem; }
  #gh-expiring .exp-empty i { display: block; font-size: 3rem; color: #22c55e; margin-bottom: 10px; }
</style>
<script>
(() => {
  const box = document.getElementById('gh-expiring');
  const card = document.querySelector('.small-box.text-bg-warning');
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
