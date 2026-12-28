<div id="gh-intro" aria-hidden="true">
    <div class="gh-ring">
        <svg viewBox="0 0 64 32"><path d="M2 12v8M10 7v18M18 3v26M18 16h28M46 3v26M54 7v18M62 12v8"/></svg>
    </div>
    <strong>GymHub</strong>
    <div class="gh-track"><i></i></div>
    <span>0%</span>
</div>

<style>
    #gh-intro {
        --a: #22c55e;
        position: fixed; inset: 0; z-index: 99999; direction: ltr;
        display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 1rem;
        background: var(--bg, #0b0f11); color: var(--fg, #fff);
        transition: transform .7s cubic-bezier(.76,0,.24,1);
    }
    #gh-intro.out { transform: translateY(-100%); }
    .gh-ring { position: relative; width: 150px; height: 150px; display: grid; place-items: center; }
    .gh-ring::before {
        content: ""; position: absolute; inset: 0; border-radius: 50%;
        background: conic-gradient(transparent 20%, var(--a));
        -webkit-mask: radial-gradient(farthest-side, transparent calc(100% - 7px), #000 0);
        mask: radial-gradient(farthest-side, transparent calc(100% - 7px), #000 0);
        animation: gh-spin 1s linear infinite;
    }
    .gh-ring svg { width: 90px; fill: none; stroke: var(--a); stroke-width: 4; stroke-linecap: round; animation: gh-lift .9s ease-in-out infinite alternate; }
    #gh-intro strong { font: 900 2.2rem system-ui, sans-serif; }
    .gh-track { width: min(340px, 75vw); height: 8px; border-radius: 9px; overflow: hidden; background: rgba(128,128,128,.25); }
    .gh-track i { display: block; height: 100%; width: 0; background: var(--a); box-shadow: 0 0 12px var(--a); }
    #gh-intro span { font: 700 1rem system-ui, sans-serif; }
    @keyframes gh-spin { to { transform: rotate(360deg); } }
    @keyframes gh-lift { from { transform: translateY(12px); } to { transform: translateY(-12px) scale(1.1); } }
</style>

<script>
(() => {
    const box = document.getElementById('gh-intro');
    if (performance.getEntriesByType('navigation')[0].type !== 'reload' && document.referrer.startsWith(location.origin)) return box.remove();
    sessionStorage.setItem('ghSeen', '1');

    const bar = box.querySelector('i'), num = box.querySelector('span'), start = performance.now();
    const step = now => {
        const n = Math.max(0, Math.min(100, Math.round((now - start) / 22)));
        bar.style.width = num.textContent = n + '%';
        if (n < 100) return requestAnimationFrame(step);
        box.classList.add('out');
        setTimeout(() => box.remove(), 800);
    };
    requestAnimationFrame(step);
})();
</script>