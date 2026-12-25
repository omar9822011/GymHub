<style>
  @view-transition { navigation: auto; }

  ::view-transition-old(root),
  ::view-transition-new(root) {
    animation: none;
    mix-blend-mode: normal;
  }
</style>

<script>
(() => {
  const KEY = 'theme-origin';
  const DURATION = 500;
  const calm = window.matchMedia('(prefers-reduced-motion: reduce)');
  let replaying = false;

  const reveal = ({ x, y }) => {
    const radius = Math.hypot(
      Math.max(x, window.innerWidth - x),
      Math.max(y, window.innerHeight - y)
    );

    document.documentElement.animate(
      { clipPath: [`circle(0 at ${x}px ${y}px)`, `circle(${radius}px at ${x}px ${y}px)`] },
      { duration: DURATION, easing: 'ease-in-out', pseudoElement: '::view-transition-new(root)' }
    );
  };

  document.addEventListener('click', (event) => {
    const button = event.target.closest('[data-theme-toggle]');
    if (!button || replaying || calm.matches || !document.startViewTransition) return;

    const box = button.getBoundingClientRect();
    const origin = { x: box.left + box.width / 2, y: box.top + box.height / 2 };

    const reloads = button.matches('a[href]:not([href^="#"])') || (button.form ?? button.closest('form'));

    if (reloads) {
      sessionStorage.setItem(KEY, JSON.stringify(origin));
      return;
    }

    event.preventDefault();
    event.stopImmediatePropagation();

    const transition = document.startViewTransition(() => {
      replaying = true;
      button.click();
      replaying = false;
    });

    transition.ready.then(() => reveal(origin));
  }, true);

  window.addEventListener('pagereveal', (event) => {
    const saved = sessionStorage.getItem(KEY);
    sessionStorage.removeItem(KEY);

    if (!event.viewTransition) return;

    if (!saved || calm.matches) {
      event.viewTransition.skipTransition();
      return;
    }

    event.viewTransition.ready.then(() => reveal(JSON.parse(saved)));
  });
})();
</script>