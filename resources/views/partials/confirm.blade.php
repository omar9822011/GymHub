@php $ar = app()->getLocale() === 'ar'; @endphp
<style>
  #gh-confirm { margin: auto; width: min(320px, 90vw); padding: 24px; border-radius: 18px; border: 1px solid var(--bs-border-color, rgba(128,128,128,.3)); background: var(--bs-body-bg, #161a20); color: var(--bs-body-color, #e5e7eb); text-align: center; box-shadow: 0 24px 60px rgba(0,0,0,.45); }
  #gh-confirm::backdrop { background: rgba(0,0,0,.65); }
  #gh-confirm .ico { width: 58px; height: 58px; margin: 0 auto 12px; border-radius: 50%; display: grid; place-items: center; background: rgba(220,38,38,.15); color: #ef4444; font-size: 26px; }
  #gh-confirm h2 { font-size: 1.15rem; font-weight: 700; margin: 0 0 6px; }
  #gh-confirm p { margin: 0 0 4px; }
  #gh-confirm small { display: block; opacity: .65; margin-bottom: 18px; }
  #gh-confirm .row-btns { display: flex; gap: 10px; }
  #gh-confirm button { flex: 1; padding: 10px; border: 0; border-radius: 12px; font: inherit; font-weight: 700; cursor: pointer; }
  #gh-confirm .no { background: rgba(128,128,128,.2); color: inherit; }
  #gh-confirm .yes { background: #dc2626; color: #fff; }
</style>
<script>
(() => {
  let form = null;
  let box = null;
  const build = () => {
    box = document.createElement('dialog');
    box.id = 'gh-confirm';
    box.innerHTML = `<div class="ico"><i class="bi bi-trash"></i></div>
      <h2>{{ $ar ? 'تأكيد الحذف' : 'Confirm delete' }}</h2>
      <p></p>
      <small>{{ $ar ? 'لا يمكن التراجع بعد الحذف' : 'This cannot be undone' }}</small>
      <div class="row-btns">
        <button type="button" class="no">{{ $ar ? 'إلغاء' : 'Cancel' }}</button>
        <button type="button" class="yes">{{ $ar ? 'حذف' : 'Delete' }}</button>
      </div>`;
    document.body.appendChild(box);
    box.querySelector('.no').onclick = () => box.close();
    box.querySelector('.yes').onclick = () => { box.close(); form.submit(); };
    box.onclick = (e) => { if (e.target === box) box.close(); };
  };
  document.addEventListener('submit', (e) => {
    if (!e.target.matches('form[data-confirm]')) return;
    e.preventDefault();
    e.stopImmediatePropagation();
    form = e.target;
    if (!box) build();
    box.querySelector('p').textContent = form.dataset.confirm;
    box.showModal();
    box.querySelector('.no').focus();
  }, true);
})();
</script>
