<script>
  window.themeKey = 'gym-theme-{{ auth()->id() ?? 'guest' }}';
  try {
    const saved = localStorage.getItem(window.themeKey);
    if (saved) document.documentElement.setAttribute('data-bs-theme', saved);
  } catch (e) {}
</script>
