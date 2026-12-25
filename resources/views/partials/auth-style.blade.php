<style>
  * { box-sizing: border-box; margin: 0; padding: 0; }

  :root { --ease: cubic-bezier(.2, .8, .2, 1); }

  [data-theme="light"] {
    --bg: #f1f6f3; --text: #1f2937; --panel: rgba(255, 255, 255, .82); --line: #dfe8e3; --muted: #6b7280; --field: #ffffff; --blob: .30;
    --shadow: 0 1px 2px rgba(16, 24, 40, .05), 0 24px 60px rgba(16, 24, 40, .12);
  }

  [data-theme="dark"] {
    --bg: #070a0d; --text: #e5e7eb; --panel: rgba(18, 22, 27, .78); --line: #1f2a24; --muted: #9ca3af; --field: rgba(7, 10, 13, .7); --blob: .26;
    --shadow: 0 1px 2px rgba(0, 0, 0, .4), 0 24px 60px rgba(0, 0, 0, .5);
  }

  body {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    background: var(--bg);
    color: var(--text);
    font-family: 'Tajawal', Tahoma, Arial, sans-serif;
    font-weight: 500;
    padding: 20px;
    overflow-x: hidden;
    position: relative;
  }

  .bg { position: fixed; inset: 0; overflow: hidden; z-index: 0; pointer-events: none; }

  .bg::before {
    content: '';
    position: absolute;
    inset: 0;
    background-image:
      linear-gradient(rgba(34, 197, 94, .07) 1px, transparent 1px),
      linear-gradient(90deg, rgba(34, 197, 94, .07) 1px, transparent 1px);
    background-size: 48px 48px;
    mask-image: radial-gradient(ellipse at center, #000 30%, transparent 75%);
    -webkit-mask-image: radial-gradient(ellipse at center, #000 30%, transparent 75%);
  }

  .blob { position: absolute; border-radius: 50%; filter: blur(70px); opacity: var(--blob); will-change: transform; }
  .b1 { width: 420px; height: 420px; top: -120px; inset-inline-start: -100px; background: #22c55e; translate: calc(var(--px, 0) * 30px) calc(var(--py, 0) * 30px); animation: drift1 14s ease-in-out infinite; }
  .b2 { width: 360px; height: 360px; bottom: -120px; inset-inline-end: -80px; background: #16a34a; translate: calc(var(--px, 0) * -40px) calc(var(--py, 0) * -40px); animation: drift2 17s ease-in-out infinite; }
  .b3 { width: 240px; height: 240px; top: 42%; inset-inline-end: 28%; background: #86efac; opacity: calc(var(--blob) * .6); translate: calc(var(--px, 0) * 55px) calc(var(--py, 0) * 25px); animation: drift3 20s ease-in-out infinite; }

  .float-icon { position: absolute; color: #22c55e; opacity: .16; animation: floaty 9s ease-in-out infinite; }
  .f1 { font-size: 54px; top: 14%; inset-inline-end: 12%; }
  .f2 { font-size: 40px; bottom: 16%; inset-inline-start: 10%; animation-delay: -3s; animation-duration: 11s; }
  .f3 { font-size: 46px; top: 62%; inset-inline-end: 6%; animation-delay: -6s; animation-duration: 12s; }
  .f4 { font-size: 36px; top: 20%; inset-inline-start: 8%; animation-delay: -2s; animation-duration: 10s; }

  .card {
    position: relative;
    z-index: 1;
    width: 100%;
    max-width: 430px;
    background: var(--panel);
    -webkit-backdrop-filter: blur(16px);
    backdrop-filter: blur(16px);
    border: 1px solid var(--line);
    border-radius: 24px;
    padding: 38px 32px;
    box-shadow: var(--shadow);
    opacity: 0;
  }

  body.go .card { animation: card-in .9s var(--ease) both, glow 4.5s ease-in-out 1s infinite; }

  .stagger { opacity: 0; }
  body.go .stagger { animation: rise .7s var(--ease) both; animation-delay: var(--d, .3s); }

  .logo {
    display: flex; align-items: center; justify-content: center; gap: 12px;
    font-size: 26px; font-weight: 800; color: var(--text); text-decoration: none;
  }

  .logo-badge {
    display: inline-flex; align-items: center; justify-content: center;
    width: 42px; height: 42px; border-radius: 13px; color: #fff; font-size: 20px;
    background: linear-gradient(135deg, #22c55e, #15803d);
    box-shadow: 0 8px 20px rgba(22, 163, 74, .45);
    animation: bolt 2.6s ease-in-out infinite;
  }

  .subtitle { text-align: center; color: var(--muted); font-size: 14px; margin: 6px 0 26px; }

  .field { margin-bottom: 16px; }
  .field label { display: block; font-size: 14px; font-weight: 700; margin-bottom: 6px; transition: color .2s ease; }
  .field:focus-within label { color: #16a34a; }

  .control { position: relative; }

  .control .icon {
    position: absolute;
    inset-inline-start: 14px;
    top: 50%;
    translate: 0 -50%;
    color: var(--muted);
    font-size: 17px;
    pointer-events: none;
    transition: color .2s ease, scale .25s var(--ease);
  }

  .control:focus-within .icon { color: #16a34a; scale: 1.2; }

  .control input {
    width: 100%;
    padding: 13px 44px;
    background: var(--field);
    border: 1px solid var(--line);
    border-radius: 14px;
    color: var(--text);
    font-family: inherit;
    font-size: 15px;
    outline: none;
    transition: border-color .2s ease, box-shadow .25s ease, translate .2s ease;
  }

  .control input:hover { border-color: rgba(34, 197, 94, .55); }
  .control input:focus { border-color: #16a34a; box-shadow: 0 0 0 4px rgba(22, 163, 74, .16); translate: 0 -2px; }

  .eye {
    position: absolute;
    inset-inline-end: 8px;
    top: 50%;
    translate: 0 -50%;
    width: 34px;
    height: 34px;
    border: 0;
    border-radius: 10px;
    background: none;
    color: var(--muted);
    font-size: 18px;
    cursor: pointer;
    transition: color .2s ease, background .2s ease, scale .2s ease;
  }

  .eye:hover { color: #16a34a; background: rgba(34, 197, 94, .1); scale: 1.1; }

  .remember { display: flex; align-items: center; gap: 8px; font-size: 14px; font-weight: 500; color: var(--muted); margin: 4px 0 20px; cursor: pointer; }
  .remember input { accent-color: #16a34a; width: 16px; height: 16px; }

  button.primary {
    position: relative;
    overflow: hidden;
    width: 100%;
    padding: 14px;
    border: none;
    border-radius: 14px;
    color: #fff;
    font-family: inherit;
    font-size: 16px;
    font-weight: 800;
    cursor: pointer;
    background: linear-gradient(110deg, #15803d, #22c55e, #15803d);
    background-size: 200% 100%;
    box-shadow: 0 10px 24px rgba(22, 163, 74, .35);
    transition: background-position .5s ease, transform .2s ease, box-shadow .25s ease;
  }

  button.primary:hover { background-position: 100% 0; transform: translateY(-2px); box-shadow: 0 16px 32px rgba(22, 163, 74, .45); }
  button.primary:active { transform: scale(.97); }

  button.primary::before {
    content: '';
    position: absolute;
    top: 0; bottom: 0; left: -80%;
    width: 50%;
    background: linear-gradient(100deg, transparent, rgba(255, 255, 255, .4), transparent);
    transform: skewX(-20deg);
    transition: left .7s ease;
    pointer-events: none;
  }

  button.primary:hover::before { left: 135%; }

  .spinner {
    display: none;
    width: 16px; height: 16px;
    margin-inline-end: 8px;
    vertical-align: -2px;
    border: 2px solid rgba(255, 255, 255, .4);
    border-top-color: #fff;
    border-radius: 50%;
    animation: spin .7s linear infinite;
  }

  button.primary.loading .spinner { display: inline-block; }

  .mo-ripple {
    position: absolute;
    width: 40px; height: 40px;
    margin: -20px 0 0 -20px;
    border-radius: 50%;
    background: rgba(255, 255, 255, .5);
    transform: scale(0);
    animation: ripple .65s ease-out forwards;
    pointer-events: none;
  }

  .error {
    background: rgba(220, 38, 38, .08);
    border: 1px solid rgba(220, 38, 38, .35);
    color: #dc2626;
    padding: 11px 14px;
    border-radius: 14px;
    font-size: 14px;
    margin-bottom: 18px;
    animation: shake .5s ease;
  }

  .error ul { padding-inline-start: 18px; }

  .switch { text-align: center; margin-top: 24px; font-size: 14px; color: var(--muted); }

  .switch a {
    color: #16a34a;
    font-weight: 800;
    text-decoration: none;
    background: linear-gradient(currentColor, currentColor) no-repeat 0 100% / 0 2px;
    transition: background-size .3s ease;
  }

  [dir="rtl"] .switch a { background-position: 100% 100%; }
  .switch a:hover { background-size: 100% 2px; }

  @keyframes card-in { from { opacity: 0; transform: translateY(34px) scale(.95); filter: blur(8px); } to { opacity: 1; transform: none; filter: none; } }
  @keyframes rise { from { opacity: 0; translate: 0 18px; } to { opacity: 1; translate: 0 0; } }
  @keyframes glow { 0%, 100% { box-shadow: var(--shadow); } 50% { box-shadow: var(--shadow), 0 0 44px rgba(34, 197, 94, .22); } }
  @keyframes bolt { 0%, 100% { transform: rotate(0deg) scale(1); } 50% { transform: rotate(-6deg) scale(1.08); } }
  @keyframes drift1 { 0%, 100% { transform: translate(0, 0); } 50% { transform: translate(70px, 50px); } }
  @keyframes drift2 { 0%, 100% { transform: translate(0, 0); } 50% { transform: translate(-60px, -70px); } }
  @keyframes drift3 { 0%, 100% { transform: translate(0, 0) scale(1); } 50% { transform: translate(-50px, 40px) scale(1.25); } }
  @keyframes floaty { 0%, 100% { transform: translateY(0) rotate(0deg); } 50% { transform: translateY(-28px) rotate(12deg); } }
  @keyframes spin { to { transform: rotate(360deg); } }
  @keyframes ripple { to { transform: scale(4); opacity: 0; } }
  @keyframes shake { 0%, 100% { transform: translateX(0); } 20%, 60% { transform: translateX(-7px); } 40%, 80% { transform: translateX(7px); } }

  @media (prefers-reduced-motion: reduce) {
    *, *::before, *::after { animation: none !important; transition: none !important; }
    .card, .stagger { opacity: 1 !important; }
  }
</style>
<noscript><style>.card, .stagger { opacity: 1 !important; }</style></noscript>
