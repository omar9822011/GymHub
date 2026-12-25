<script>
  (function () {
    var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var fine = window.matchMedia && window.matchMedia('(hover: hover) and (pointer: fine)').matches;

    if (reduce) { return; }

    document.addEventListener('click', function (e) {
      var target = e.target.closest ? e.target.closest('.btn, .pill, button.primary') : null;
      if (!target) { return; }
      var rect = target.getBoundingClientRect();
      var dot = document.createElement('span');
      dot.className = 'mo-ripple';
      dot.style.left = (e.clientX - rect.left) + 'px';
      dot.style.top = (e.clientY - rect.top) + 'px';
      target.appendChild(dot);
      setTimeout(function () { if (dot.parentNode) { dot.parentNode.removeChild(dot); } }, 700);
    });

    if (fine) {
      document.querySelectorAll('.small-box, .feature, .plan, .panel.stat').forEach(function (el) {
        el.addEventListener('pointermove', function (e) {
          var r = el.getBoundingClientRect();
          var x = (e.clientX - r.left) / r.width - .5;
          var y = (e.clientY - r.top) / r.height - .5;
          el.style.setProperty('--ry', (x * 8).toFixed(2) + 'deg');
          el.style.setProperty('--rx', (-y * 8).toFixed(2) + 'deg');
        });
        el.addEventListener('pointerleave', function () {
          el.style.setProperty('--rx', '0deg');
          el.style.setProperty('--ry', '0deg');
        });
      });

      document.querySelectorAll('.card, .panel, .feature, .plan').forEach(function (el) {
        el.addEventListener('pointermove', function (e) {
          var r = el.getBoundingClientRect();
          el.style.setProperty('--mx', (e.clientX - r.left) + 'px');
          el.style.setProperty('--my', (e.clientY - r.top) + 'px');
        });
      });
    }

    function countUp(el) {
      var node = null;
      for (var i = 0; i < el.childNodes.length; i++) {
        var n = el.childNodes[i];
        if (n.nodeType === 3 && /\d/.test(n.nodeValue)) { node = n; break; }
      }
      if (!node) { return; }

      var m = node.nodeValue.match(/[\d,]+(?:\.\d+)?/);
      if (!m) { return; }

      var raw = m[0];
      var target = parseFloat(raw.replace(/,/g, ''));
      if (!isFinite(target) || target === 0) { return; }

      var decimals = (raw.split('.')[1] || '').length;
      var comma = raw.indexOf(',') !== -1;
      var before = node.nodeValue.slice(0, m.index);
      var after = node.nodeValue.slice(m.index + raw.length);
      var t0 = null;

      function format(v) {
        var s = v.toFixed(decimals);
        if (comma) {
          var p = s.split('.');
          p[0] = p[0].replace(/\B(?=(\d{3})+(?!\d))/g, ',');
          s = p.join('.');
        }
        return s;
      }

      function step(ts) {
        if (!t0) { t0 = ts; }
        var p = Math.min(1, (ts - t0) / 1300);
        var eased = 1 - Math.pow(1 - p, 3);
        node.nodeValue = before + format(target * eased) + after;
        if (p < 1) { requestAnimationFrame(step); }
      }

      requestAnimationFrame(step);
    }

    function start() {
      document.querySelectorAll('tbody tr').forEach(function (tr, i) {
        tr.classList.add('mo-row');
        tr.style.setProperty('--d', Math.min(i, 12) * 45 + 'ms');
      });

      document.querySelectorAll('.small-box .inner h3, .stat .num, .big').forEach(countUp);

      if (!('IntersectionObserver' in window)) { return; }

      var items = Array.prototype.slice.call(document.querySelectorAll(
        '.small-box, .app-content .card, .panel, .feature, .plan, .hero h1, .hero p, .hero .d-flex'
      ));
      if (!items.length) { return; }

      items.forEach(function (el) { el.classList.add('mo-reveal'); });

      var io = new IntersectionObserver(function (entries) {
        var i = 0;
        entries.forEach(function (en) {
          if (!en.isIntersecting) { return; }
          en.target.style.setProperty('--d', Math.min(i++, 6) * 80 + 'ms');
          en.target.classList.add('mo-in');
          io.unobserve(en.target);
        });
      }, { threshold: .08 });

      items.forEach(function (el) { io.observe(el); });
    }

    if (window.__ghReady || !document.getElementById('preloader')) {
      start();
    } else {
      document.addEventListener('gh:ready', start, { once: true });
    }
  })();
</script>
