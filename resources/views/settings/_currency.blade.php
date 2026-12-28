@php $ar = app()->getLocale() === 'ar'; @endphp
<input type="hidden" id="currency" name="currency" value="{{ old('currency', $currency) }}">
<button type="button" id="cur-open" class="form-select text-start">{{ old('currency', $currency) }}</button>
<dialog id="cur-box">
  <div class="cur-head">
    <strong>{{ $ar ? 'اختر العملة' : 'Choose currency' }}</strong>
    <button type="button" id="cur-close" class="btn-close" aria-label="{{ $ar ? 'إغلاق' : 'Close' }}"></button>
  </div>
  <input type="search" id="cur-search" class="form-control" autocomplete="off" placeholder="{{ $ar ? 'ابحث باسم العملة أو رمزها' : 'Search by name or code' }}">
  <div id="cur-list"></div>
</dialog>
<style>
  #cur-box { margin: auto; width: min(460px, 92vw); padding: 18px; border-radius: 16px; border: 1px solid var(--bs-border-color); background: var(--bs-body-bg); color: var(--bs-body-color); box-shadow: 0 24px 60px rgba(0,0,0,.45); }
  #cur-box::backdrop { background: rgba(0,0,0,.6); }
  .cur-head { display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; }
  #cur-list { height: min(360px, 50vh); overflow-y: auto; margin-top: 10px; }
  .cur-item { display: flex; justify-content: space-between; gap: 12px; width: 100%; padding: 10px 12px; border: 0; border-radius: 10px; background: none; color: inherit; text-align: start; }
  .cur-item:hover, .cur-item:focus-visible { background: rgba(34,197,94,.12); }
  .cur-item.on { background: rgba(34,197,94,.22); }
  .cur-item b { color: #22c55e; white-space: nowrap; }
</style>
<script>
(() => {
  const $ = (id) => document.getElementById('cur-' + id);
  const value = document.getElementById('currency');
  const codes = Intl.supportedValuesOf ? Intl.supportedValuesOf('currency') : ['ILS', 'USD', 'EUR', 'JOD', 'EGP', 'SAR', 'AED', 'GBP'];
  const ar = new Intl.DisplayNames(['ar'], { type: 'currency' });
  const en = new Intl.DisplayNames(['en'], { type: 'currency' });
  const clean = (text) => text.toLowerCase().replace(/[أإآ]/g, 'ا').replace(/ة/g, 'ه').trim();
  const list = codes.map((code) => {
    const symbol = new Intl.NumberFormat('en', { style: 'currency', currency: code }).formatToParts(0).find((p) => p.type === 'currency').value;
    return { symbol, name: (@json($ar) ? ar : en).of(code), text: clean([ar.of(code), en.of(code), code, symbol].join(' ')) };
  });
  const label = () => {
    const found = list.find((c) => c.symbol === value.value);
    $('open').textContent = found ? found.name + ' (' + found.symbol + ')' : value.value;
  };
  const render = () => {
    const query = clean($('search').value);
    $('list').replaceChildren(...list.filter((c) => c.text.includes(query)).map((c) => {
      const item = document.createElement('button');
      item.type = 'button';
      item.className = 'cur-item' + (c.symbol === value.value ? ' on' : '');
      const name = document.createElement('span');
      const sign = document.createElement('b');
      name.textContent = c.name;
      sign.textContent = c.symbol;
      item.append(name, sign);
      item.onclick = () => { value.value = c.symbol; label(); $('box').close(); };
      return item;
    }));
  };
  $('open').onclick = () => { $('search').value = ''; render(); $('box').showModal(); $('search').focus(); };
  $('close').onclick = () => $('box').close();
  $('box').onclick = (e) => { if (e.target === $('box')) $('box').close(); };
  $('search').oninput = render;
  $('search').onkeydown = (e) => { if (e.key === 'Enter') e.preventDefault(); };
  label();
})();
</script>
