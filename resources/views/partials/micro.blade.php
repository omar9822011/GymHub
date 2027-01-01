<div id="micro-text" data-hold="{{ __('اضغط مطولاً للتأكيد') }}" hidden></div>
@verbatim
<style>
  .hold-btn { position: relative; overflow: hidden; touch-action: none; user-select: none; }
  .hold-btn::after, .busy-btn::after { content: ""; position: absolute; left: 0; bottom: 0; height: 4px; width: 0; background: currentColor; pointer-events: none; }
  .hold-btn.holding::after { width: 100%; transition: width 1s linear; }
  .busy-btn { position: relative; overflow: hidden; pointer-events: none; opacity: .85; }
  .busy-btn::after { animation: busy-fill 6s cubic-bezier(.1, .7, .3, 1) forwards; }
  @keyframes busy-fill { to { width: 95%; } }

  .sidebar-menu { position: relative; }
  .glide-pill { position: absolute; top: 0; left: 0; border-radius: 12px; background: var(--gym-soft); pointer-events: none; transition: transform .3s ease, width .3s ease, height .3s ease; }
  .sidebar-menu.has-pill .nav-link, .sidebar-menu.has-pill .nav-link:hover { background: transparent !important; }

  .card-header input[name="q"] { width: 220px; max-width: 100%; transition: width .3s ease; }
  .card-header input[name="q"]:focus { width: 340px; }

  .magnetic { transition: translate .15s ease-out; }
  @media (prefers-reduced-motion: reduce) {
    .glide-pill, .magnetic, .card-header input[name="q"] { transition: none; }
    .busy-btn::after { animation: none; width: 100%; }
  }
</style>
<script>
(() => {
  const hint = document.getElementById('micro-text').dataset.hold;

  document.querySelectorAll('form').forEach(form => {
    if (!form.querySelector('input[name="_method"][value="DELETE"]')) return;
    const btn = form.querySelector('button[type="submit"]');
    if (!btn) return;
    let timer = null;
    form.removeAttribute('onsubmit');
    btn.classList.add('hold-btn');
    btn.title = hint;
    btn.setAttribute('aria-label', hint);
    const start = () => {
      if (timer) return;
      btn.classList.add('holding');
      timer = setTimeout(() => form.submit(), 1000);
    };
    const stop = () => { clearTimeout(timer); timer = null; btn.classList.remove('holding'); };
    btn.addEventListener('click', e => e.preventDefault());
    btn.addEventListener('contextmenu', e => e.preventDefault());
    btn.addEventListener('pointerdown', e => { if (e.button === 0) start(); });
    ['pointerup', 'pointerleave', 'pointercancel', 'blur', 'keyup'].forEach(n => btn.addEventListener(n, stop));
    btn.addEventListener('keydown', e => {
      if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); start(); }
    });
  });

  document.addEventListener('submit', e => {
    const btn = e.submitter;
    if (e.defaultPrevented || !btn || e.target.method !== 'post' || e.target.target === '_blank') return;
    btn.classList.add('busy-btn');
  });
  window.addEventListener('pageshow', () => document.querySelectorAll('.busy-btn').forEach(b => b.classList.remove('busy-btn')));

  const menu = document.querySelector('.sidebar-menu');
  if (menu) {
    const pill = document.createElement('li');
    pill.className = 'glide-pill';
    pill.setAttribute('aria-hidden', 'true');
    const active = menu.querySelector('.sidebar-link-active');
    const move = link => {
      if (!link) { pill.style.opacity = 0; return; }
      const a = link.getBoundingClientRect(), m = menu.getBoundingClientRect();
      pill.style.opacity = 1;
      pill.style.width = a.width + 'px';
      pill.style.height = a.height + 'px';
      pill.style.transform = `translate(${a.left - m.left}px, ${a.top - m.top}px)`;
    };
    setTimeout(() => {
      menu.prepend(pill);
      menu.classList.add('has-pill');
      move(active);
      menu.querySelectorAll('.nav-link').forEach(l => l.addEventListener('mouseenter', () => move(l)));
      menu.addEventListener('mouseleave', () => move(active));
    }, 700);
  }

  if (matchMedia('(pointer: fine)').matches && !matchMedia('(prefers-reduced-motion: reduce)').matches && !menu) {
    document.querySelectorAll('a, button').forEach(el => {
      const s = getComputedStyle(el);
      if (s.backgroundColor === 'rgba(0, 0, 0, 0)' && s.backgroundImage === 'none' && parseFloat(s.borderTopWidth) === 0) return;
      el.classList.add('magnetic');
      el.addEventListener('mousemove', e => {
        const r = el.getBoundingClientRect();
        el.style.translate = `${(e.clientX - r.left - r.width / 2) * .2}px ${(e.clientY - r.top - r.height / 2) * .35}px`;
      });
      el.addEventListener('mouseleave', () => { el.style.translate = ''; });
    });
  }
})();
</script>
@endverbatim
