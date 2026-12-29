@php $ar = app()->getLocale() === 'ar'; @endphp
<style>
  select.gh-native { position: absolute !important; width: 1px !important; height: 1px !important; padding: 0 !important; border: 0 !important; opacity: 0; pointer-events: none; }
  button.gh-select { display: block; width: 100%; text-align: start; overflow: hidden; white-space: nowrap; text-overflow: ellipsis; cursor: pointer; }
  select.w-auto + button.gh-select { width: auto; min-width: 150px; }
  @media (max-width: 767px) { .card-header select + button.gh-select { width: 100%; } }
  #gh-options { margin: auto; width: min(420px, 92vw); padding: 14px; border-radius: 18px; border: 1px solid var(--bs-border-color, rgba(128,128,128,.3)); background: var(--bs-body-bg, #161a20); color: var(--bs-body-color, #e5e7eb); box-shadow: 0 24px 60px rgba(0,0,0,.45); }
  #gh-options::backdrop { background: rgba(0,0,0,.65); }
  #gh-options input { margin-bottom: 10px; }
  #gh-options .list { max-height: 55vh; overflow-y: auto; }
  #gh-options .item { display: flex; justify-content: space-between; gap: 10px; width: 100%; padding: 12px 14px; border: 0; border-radius: 12px; background: none; color: inherit; text-align: start; }
  #gh-options .item:hover, #gh-options .item:focus-visible { background: rgba(34,197,94,.12); }
  #gh-options .item.on { background: rgba(34,197,94,.22); font-weight: 700; }
  #gh-options .item.on::after { content: '✓'; color: #22c55e; }
</style>
<script>
(() => {
  let current = null;
  let box = null;
  const text = (select) => select.options[select.selectedIndex]?.text.trim() || '—';
  const refresh = (select) => {
    const button = select.nextElementSibling;
    if (button?.classList.contains('gh-select')) button.textContent = text(select);
  };
  const enhance = () => {
    document.querySelectorAll('select.form-select:not([multiple]):not([size]):not(.gh-native)').forEach((select) => {
      select.classList.add('gh-native');
      select.tabIndex = -1;
      const button = document.createElement('button');
      button.type = 'button';
      button.className = 'form-select gh-select';
      button.disabled = select.disabled;
      select.after(button);
      refresh(select);
    });
  };
  const render = () => {
    const query = box.querySelector('input').value.trim().toLowerCase();
    box.querySelector('.list').replaceChildren(...[...current.options]
      .filter((o) => !o.disabled && o.text.toLowerCase().includes(query))
      .map((o) => {
        const item = document.createElement('button');
        item.type = 'button';
        item.className = 'item' + (o.selected ? ' on' : '');
        item.textContent = o.text.trim();
        item.onclick = () => {
          current.value = o.value;
          current.dispatchEvent(new Event('input', { bubbles: true }));
          current.dispatchEvent(new Event('change', { bubbles: true }));
          refresh(current);
          box.close();
        };
        return item;
      }));
  };
  const build = () => {
    box = document.createElement('dialog');
    box.id = 'gh-options';
    box.innerHTML = `<input type="search" class="form-control" placeholder="{{ $ar ? 'بحث...' : 'Search...' }}"><div class="list"></div>`;
    document.body.appendChild(box);
    box.querySelector('input').oninput = render;
    box.querySelector('input').onkeydown = (e) => { if (e.key === 'Enter') e.preventDefault(); };
    box.onclick = (e) => { if (e.target === box) box.close(); };
  };
  document.addEventListener('click', (e) => {
    const button = e.target.closest('button.gh-select');
    if (!button) return;
    current = button.previousElementSibling;
    if (!box) build();
    const search = box.querySelector('input');
    search.value = '';
    search.hidden = current.options.length <= 7;
    render();
    box.showModal();
  });
  document.addEventListener('change', (e) => { if (e.target.matches('select.gh-native')) refresh(e.target); });
  document.addEventListener('DOMContentLoaded', () => {
    enhance();
    new MutationObserver(enhance).observe(document.body, { childList: true, subtree: true });
  });
})();
</script>
