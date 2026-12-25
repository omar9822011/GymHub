<script>
  (function () {
    function go() { document.body.classList.add('go'); }

    if (window.__ghReady || !document.getElementById('preloader')) { go(); }
    else { document.addEventListener('gh:ready', go, { once: true }); }

    var bg = document.getElementById('bg');
    if (bg && window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
      document.addEventListener('pointermove', function (e) {
        bg.style.setProperty('--px', (e.clientX / window.innerWidth - .5).toFixed(3));
        bg.style.setProperty('--py', (e.clientY / window.innerHeight - .5).toFixed(3));
      });
    }

    document.querySelectorAll('.eye').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var input = btn.parentNode.querySelector('input');
        var icon = btn.querySelector('i');
        var show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        icon.className = show ? 'bi bi-eye-slash' : 'bi bi-eye';
      });
    });

    document.querySelectorAll('button.primary').forEach(function (btn) {
      btn.addEventListener('click', function (e) {
        var r = btn.getBoundingClientRect();
        var dot = document.createElement('span');
        dot.className = 'mo-ripple';
        dot.style.left = (e.clientX - r.left) + 'px';
        dot.style.top = (e.clientY - r.top) + 'px';
        btn.appendChild(dot);
        setTimeout(function () { if (dot.parentNode) { dot.parentNode.removeChild(dot); } }, 700);
      });
    });

    document.querySelectorAll('form').forEach(function (form) {
      form.addEventListener('submit', function () {
        var btn = form.querySelector('button.primary');
        if (!btn) { return; }
        btn.classList.add('loading');
        setTimeout(function () { btn.disabled = true; }, 0);
      });
    });
  })();
</script>
