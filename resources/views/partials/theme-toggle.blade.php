<script>
(() => {
  const html = document.documentElement;
  const button = document.createElement('button');
  button.type = 'button';
  button.style.cssText = 'background:none;border:0;font-size:1.3rem;cursor:pointer;padding:.4rem .6rem';

  const paint = () => {
    const dark = html.getAttribute('data-bs-theme') !== 'light';
    button.textContent = dark ? '🌙' : '☀️';
    button.title = dark ? 'Dark' : 'Light';
  };

  button.addEventListener('click', () => {
    const next = html.getAttribute('data-bs-theme') === 'light' ? 'dark' : 'light';
    html.setAttribute('data-bs-theme', next);
    try { localStorage.setItem(window.themeKey, next); } catch (e) {}
    paint();
  });

  if (!html.hasAttribute('data-bs-theme')) html.setAttribute('data-bs-theme', 'dark');
  paint();

  const nav = document.querySelector('.app-header .navbar-nav.ms-auto');
  if (nav) {
    const li = document.createElement('li');
    li.className = 'nav-item';
    li.appendChild(button);
    nav.prepend(li);
  } else {
    button.style.cssText += ';position:fixed;bottom:16px;left:16px;z-index:9999';
    document.body.appendChild(button);
  }
})();
</script>
