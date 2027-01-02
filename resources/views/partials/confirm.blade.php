@php $ar = app()->getLocale() === 'ar'; @endphp
<style>
  #gh-confirm { --tone: #ef4444; margin: auto; width: min(340px, 90vw); padding: 24px; border-radius: 18px; border: 1px solid var(--bs-border-color, rgba(128,128,128,.3)); background: var(--bs-body-bg, #161a20); color: var(--bs-body-color, #e5e7eb); text-align: center; box-shadow: 0 24px 60px rgba(0,0,0,.45); }
  #gh-confirm[data-tone="renew"] { --tone: #16a34a; }
  #gh-confirm[data-tone="logout"], #gh-confirm[data-tone="warning"] { --tone: #d97706; }
  #gh-confirm::backdrop { background: rgba(0,0,0,.65); }
  #gh-confirm .ico { width: 58px; height: 58px; margin: 0 auto 12px; border-radius: 50%; display: grid; place-items: center; background: color-mix(in srgb, var(--tone) 16%, transparent); color: var(--tone); font-size: 26px; }
  #gh-confirm h2 { font-size: 1.15rem; font-weight: 700; margin: 0 0 6px; }
  #gh-confirm p { margin: 0 0 4px; }
  #gh-confirm small { display: block; opacity: .65; margin-bottom: 18px; }
  #gh-confirm .row-btns { display: flex; gap: 10px; }
  #gh-confirm button { flex: 1; padding: 10px; border: 0; border-radius: 12px; font: inherit; font-weight: 700; cursor: pointer; }
  #gh-confirm .no { background: rgba(128,128,128,.2); color: inherit; }
  #gh-confirm .yes { background: var(--tone); color: #fff; }
</style>
<script>
(() => {
  const types = {
    delete: { icon: 'bi-trash', title: @json($ar ? 'تأكيد الحذف' : 'Confirm delete'), note: @json($ar ? 'لا يمكن التراجع بعد الحذف' : 'This cannot be undone'), yes: @json($ar ? 'حذف' : 'Delete') },
    renew: { icon: 'bi-arrow-repeat', title: @json($ar ? 'تجديد الاشتراك' : 'Renew subscription'), note: @json($ar ? 'سيتم إنشاء اشتراك جديد' : 'A new subscription will be created'), yes: @json($ar ? 'تجديد' : 'Renew') },
    logout: { icon: 'bi-box-arrow-right', title: @json($ar ? 'تسجيل الخروج' : 'Log out'), note: '', yes: @json($ar ? 'خروج' : 'Log out') },
    warning: { icon: 'bi-exclamation-triangle', title: @json($ar ? 'تأكيد العملية' : 'Please confirm'), note: '', yes: @json($ar ? 'متابعة' : 'Continue') },
  };
  let form = null;
  let box = null;
  const build = () => {
    box = document.createElement('dialog');
    box.id = 'gh-confirm';
    box.innerHTML = `<div class="ico"><i></i></div><h2></h2><p></p><small></small>
      <div class="row-btns">
        <button type="button" class="no">{{ $ar ? 'إلغاء' : 'Cancel' }}</button>
        <button type="button" class="yes"></button>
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
    const method = form.querySelector('input[name="_method"]');
    const name = form.dataset.type || (method && method.value === 'DELETE' ? 'delete' : 'warning');
    const type = types[name] || types.warning;
    box.dataset.tone = name;
    box.querySelector('.ico i').className = 'bi ' + type.icon;
    box.querySelector('h2').textContent = type.title;
    box.querySelector('p').textContent = form.dataset.confirm;
    box.querySelector('small').textContent = type.note;
    box.querySelector('.yes').textContent = type.yes;
    box.showModal();
    box.querySelector('.no').focus();
  }, true);
})();
</script>
