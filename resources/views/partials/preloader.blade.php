<style>
  #preloader {
    position: fixed;
    inset: 0;
    z-index: 99999;
    display: flex;
    align-items: center;
    justify-content: center;
    background:
      radial-gradient(520px 320px at 50% 38%, rgba(34, 197, 94, .22), transparent 70%),
      #070a0d;
    color: #e5e7eb;
    font-family: 'Tajawal', 'Inter', system-ui, sans-serif;
    transition: opacity .5s ease, visibility .5s ease, transform .5s ease;
  }

  #preloader.pl-hide { opacity: 0; visibility: hidden; transform: scale(1.04); }

  #preloader .pl-inner { text-align: center; padding: 20px; width: min(360px, 90vw); }

  #preloader .pl-stage { position: relative; height: 120px; display: flex; align-items: center; justify-content: center; }

  #preloader .pl-bell {
    color: #e5e7eb;
    filter: drop-shadow(0 0 14px rgba(34, 197, 94, .55));
    animation: pl-lift 1.1s ease-in-out infinite;
  }

  #preloader .pl-shadow {
    position: absolute;
    bottom: 6px;
    width: 120px;
    height: 10px;
    border-radius: 50%;
    background: rgba(34, 197, 94, .35);
    filter: blur(6px);
    animation: pl-shadow 1.1s ease-in-out infinite;
  }

  #preloader .pl-brand {
    margin-top: 10px;
    font-size: 2rem;
    font-weight: 800;
    letter-spacing: 6px;
    direction: ltr;
  }

  #preloader .pl-brand span {
    display: inline-block;
    opacity: 0;
    transform: translateY(14px);
    animation: pl-letter .5s ease forwards;
  }

  #preloader .pl-brand .pl-green { color: #22c55e; }

  #preloader .pl-tag {
    margin-top: 6px;
    color: #9ca3af;
    font-weight: 700;
    animation: pl-pulse 1.4s ease-in-out infinite;
  }

  #preloader .pl-progress {
    margin: 22px auto 0;
    height: 8px;
    border-radius: 999px;
    background: rgba(255, 255, 255, .08);
    overflow: hidden;
  }

  #preloader .pl-progress span {
    display: block;
    height: 100%;
    width: 0;
    border-radius: 999px;
    background: linear-gradient(90deg, #15803d, #22c55e, #86efac);
    box-shadow: 0 0 14px rgba(34, 197, 94, .7);
    animation: pl-fill 1.9s cubic-bezier(.25, .8, .35, 1) forwards;
  }

  @keyframes pl-lift {
    0%, 100% { transform: translateY(16px) scale(1); }
    50% { transform: translateY(-14px) scale(1.08) rotate(-2deg); }
  }

  @keyframes pl-shadow {
    0%, 100% { transform: scaleX(1); opacity: .9; }
    50% { transform: scaleX(.55); opacity: .35; }
  }

  @keyframes pl-letter { to { opacity: 1; transform: translateY(0); } }
  @keyframes pl-pulse { 0%, 100% { opacity: .55; } 50% { opacity: 1; } }
  @keyframes pl-fill { 0% { width: 0; } 60% { width: 78%; } 100% { width: 100%; } }

  @media (prefers-reduced-motion: reduce) {
    #preloader .pl-bell, #preloader .pl-shadow, #preloader .pl-tag { animation: none; }
  }
</style>

<div id="preloader" aria-hidden="true">
  <div class="pl-inner">
    <div class="pl-stage">
      <svg class="pl-bell" viewBox="0 0 160 70" width="170" height="74" fill="none">
        <rect x="30" y="31" width="100" height="8" rx="4" fill="currentColor"/>
        <rect x="18" y="12" width="12" height="46" rx="4" fill="#22c55e"/>
        <rect x="5" y="22" width="13" height="26" rx="4" fill="#16a34a"/>
        <rect x="130" y="12" width="12" height="46" rx="4" fill="#22c55e"/>
        <rect x="142" y="22" width="13" height="26" rx="4" fill="#16a34a"/>
      </svg>
      
    </div>

    <div class="pl-brand">
      <span style="animation-delay: .05s">G</span><span style="animation-delay: .12s">Y</span><span style="animation-delay: .19s">M</span>
      <span class="pl-green" style="animation-delay: .3s">H</span><span class="pl-green" style="animation-delay: .37s">U</span><span class="pl-green" style="animation-delay: .44s">B</span>
    </div>

    <div class="pl-tag">{{ __('جاهز للتحدي؟') }}</div>

    <div class="pl-progress"><span></span></div>
  </div>
</div>

<script>
  (function () {
    var el = document.getElementById('preloader');
    if (!el) return;

    var seen = false;
    try { seen = sessionStorage.getItem('gh_loaded') === '1'; } catch (e) {}

    if (seen) { window.__ghReady = true; el.parentNode.removeChild(el); return; }

    document.documentElement.style.overflow = 'hidden';

    var start = Date.now();
    var minTime = 2100;

    function hide() {
      var wait = Math.max(0, minTime - (Date.now() - start));
      setTimeout(function () {
        el.classList.add('pl-hide');
        window.__ghReady = true;
        document.dispatchEvent(new Event('gh:ready'));
        document.documentElement.style.overflow = '';
        try { sessionStorage.setItem('gh_loaded', '1'); } catch (e) {}
        setTimeout(function () { if (el.parentNode) el.parentNode.removeChild(el); }, 700);
      }, wait);
    }

    if (document.readyState === 'complete') { hide(); } else { window.addEventListener('load', hide); }
  })();
</script>
