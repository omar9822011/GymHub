<canvas id="gym-rain" aria-hidden="true" style="position:fixed;inset:0;width:100%;height:100%;pointer-events:none;z-index:2000"></canvas>
<script>
(() => {
  const canvas = document.getElementById('gym-rain');
  if (!canvas || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

  const ctx = canvas.getContext('2d');
  let drops = [];

  const newDrop = () => ({
    x: Math.random() * innerWidth,
    y: Math.random() * innerHeight,
    length: 10 + Math.random() * 16,
    speed: 2 + Math.random() * 3,
    alpha: 0.12 + Math.random() * 0.22
  });

  const resize = () => {
    canvas.width = innerWidth;
    canvas.height = innerHeight;
    drops = Array.from({ length: Math.min(110, Math.round(innerWidth / 12)) }, newDrop);
  };

  const draw = () => {
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    ctx.lineWidth = 1.2;

    for (const drop of drops) {
      ctx.strokeStyle = `rgba(34, 197, 94, ${drop.alpha})`;
      ctx.beginPath();
      ctx.moveTo(drop.x, drop.y);
      ctx.lineTo(drop.x, drop.y + drop.length);
      ctx.stroke();

      drop.y += drop.speed;

      if (drop.y > canvas.height) {
        drop.y = -drop.length;
        drop.x = Math.random() * canvas.width;
      }
    }

    requestAnimationFrame(draw);
  };

  addEventListener('resize', resize);
  resize();
  draw();
})();
</script>