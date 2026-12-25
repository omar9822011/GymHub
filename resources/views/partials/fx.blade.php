<style>
  .fx-title {
    background: linear-gradient(100deg, currentColor 0%, currentColor 35%, #22c55e 50%, currentColor 65%, currentColor 100%);
    background-size: 250% 100%;
    animation: fx-shine 4s linear infinite;
  }
  @keyframes fx-shine { from { background-position: 150% 0 } to { background-position: -100% 0 } }
  .fx-cta { animation: fx-pulse 1.8s ease-out infinite; }
  @keyframes fx-pulse { 0% { box-shadow: 0 0 0 0 rgba(34,197,94,.6) } 100% { box-shadow: 0 0 0 18px rgba(34,197,94,0) } }
  .fx-card { transition: translate .3s ease, scale .3s ease, box-shadow .3s ease; }
  .fx-card:hover { translate: 0 -10px; scale: 1.03; box-shadow: 0 18px 45px rgba(34,197,94,.28) !important; }
  #fx-bar { position: fixed; top: 0; right: 0; height: 3px; width: 0; z-index: 9999; background: linear-gradient(90deg, #15803d, #4ade80); box-shadow: 0 0 12px #22c55e; }
  #fx-canvas { position: fixed; inset: 0; pointer-events: none; z-index: 1; opacity: .55; }
</style>

<script>
(() => {
  if (matchMedia('(prefers-reduced-motion: reduce)').matches) return;

  const title = document.querySelector('h1');
  if (title) {
    const color = getComputedStyle(title).color;
    title.classList.add('fx-title');
    const paint = () => {
      const base = getComputedStyle(document.body).color || color;
      title.style.backgroundImage = `linear-gradient(100deg, ${base} 35%, #22c55e 50%, ${base} 65%)`;
      title.style.webkitBackgroundClip = 'text';
      title.style.backgroundClip = 'text';
      title.style.webkitTextFillColor = 'transparent';
    };
    paint();
    new MutationObserver(paint).observe(document.documentElement, { attributes: true, attributeFilter: ['data-bs-theme'] });

    const cta = title.parentElement.querySelector('a, button');
    if (cta) cta.classList.add('fx-cta');
  }

  const cards = [...document.querySelectorAll('h3, h4, h5')].map(h => h.parentElement);
  cards.forEach(card => card.classList.add('fx-card'));

  const items = [...new Set([...document.querySelectorAll('h1, h2'), ...cards])];
  const seen = new IntersectionObserver(entries => {
    entries.filter(e => e.isIntersecting).forEach((entry, i) => {
      entry.target.animate(
        [{ opacity: 0, translate: '0 60px', filter: 'blur(8px)' }, { opacity: 1, translate: '0 0', filter: 'blur(0)' }],
        { duration: 800, delay: i * 130, easing: 'cubic-bezier(.2,.8,.2,1)', fill: 'backwards' }
      );
      seen.unobserve(entry.target);
    });
  }, { threshold: .15 });
  items.forEach(el => seen.observe(el));

  const bar = document.createElement('div');
  bar.id = 'fx-bar';
  const canvas = document.createElement('canvas');
  canvas.id = 'fx-canvas';
  document.body.append(bar, canvas);

  addEventListener('scroll', () => {
    const max = document.documentElement.scrollHeight - innerHeight;
    bar.style.width = (max > 0 ? scrollY / max * 100 : 0) + '%';
  });

  const ctx = canvas.getContext('2d');
  const resize = () => { canvas.width = innerWidth; canvas.height = innerHeight; };
  resize();
  addEventListener('resize', resize);

  const dots = Array.from({ length: 45 }, () => ({
    x: Math.random(), y: Math.random(), r: Math.random() * 2.5 + .8, s: Math.random() * .0012 + .0004
  }));

  const draw = () => {
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    ctx.fillStyle = '#4ade80';
    ctx.shadowColor = '#22c55e';
    ctx.shadowBlur = 12;
    dots.forEach(d => {
      d.y -= d.s;
      if (d.y < 0) { d.y = 1; d.x = Math.random(); }
      ctx.beginPath();
      ctx.arc(d.x * canvas.width, d.y * canvas.height, d.r, 0, Math.PI * 2);
      ctx.fill();
    });
    requestAnimationFrame(draw);
  };
  draw();
})();
</script>
