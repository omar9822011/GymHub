<style>
  :root { --mo-ease: cubic-bezier(.2, .8, .2, 1); }

  @keyframes mo-fade-up { from { opacity: 0; translate: 0 22px; } to { opacity: 1; translate: 0 0; } }
  @keyframes mo-slide-in { from { opacity: 0; translate: 18px 0; } to { opacity: 1; translate: 0 0; } }
  @keyframes mo-grow { from { transform: scaleX(0); } to { transform: scaleX(1); } }
  @keyframes mo-ripple { to { transform: scale(4); opacity: 0; } }
  @keyframes mo-bolt { 0%, 100% { filter: drop-shadow(0 0 0 rgba(255, 255, 255, 0)); } 50% { filter: drop-shadow(0 0 6px rgba(255, 255, 255, .9)); scale: 1.12; } }
  @keyframes mo-ping { 0% { box-shadow: 0 0 0 0 rgba(239, 68, 68, .6); } 70% { box-shadow: 0 0 0 9px rgba(239, 68, 68, 0); } 100% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0); } }
  @keyframes mo-float { 0%, 100% { translate: 0 0; } 50% { translate: 0 -26px; } }
  @keyframes mo-line { from { width: 0; } to { width: 46px; } }
  @keyframes mo-alert { from { opacity: 0; translate: 0 -12px; } to { opacity: 1; translate: 0 0; } }

  .mo-reveal { opacity: 0; }
  .mo-reveal.mo-in { animation: mo-fade-up .7s var(--mo-ease) both; animation-delay: var(--d, 0ms); }
  .mo-row { animation: mo-slide-in .5s var(--mo-ease) both; animation-delay: var(--d, 0ms); }

  .app-content-header h1,
  .page-title { animation: mo-fade-up .6s var(--mo-ease) both; }

  .app-content-header h1::after,
  .page-title::after {
    content: '';
    display: block;
    height: 4px;
    margin-top: 8px;
    border-radius: 4px;
    background: linear-gradient(90deg, #22c55e, #86efac);
    animation: mo-line .8s .25s var(--mo-ease) both;
  }

  .alert { animation: mo-alert .45s var(--mo-ease) both; }

  .sidebar-menu .nav-item { animation: mo-slide-in .5s var(--mo-ease) both; }
  .sidebar-menu .nav-item:nth-child(1) { animation-delay: 0.15s; }
  .sidebar-menu .nav-item:nth-child(2) { animation-delay: 0.20s; }
  .sidebar-menu .nav-item:nth-child(3) { animation-delay: 0.25s; }
  .sidebar-menu .nav-item:nth-child(4) { animation-delay: 0.30s; }
  .sidebar-menu .nav-item:nth-child(5) { animation-delay: 0.35s; }
  .sidebar-menu .nav-item:nth-child(6) { animation-delay: 0.40s; }
  .sidebar-menu .nav-item:nth-child(7) { animation-delay: 0.45s; }
  .sidebar-menu .nav-item:nth-child(8) { animation-delay: 0.50s; }
  .sidebar-menu .nav-item:nth-child(9) { animation-delay: 0.55s; }
  .sidebar-menu .nav-item:nth-child(10) { animation-delay: 0.60s; }

  [dir="rtl"] .sidebar-menu .nav-item { animation-name: mo-slide-in-rtl; }
  @keyframes mo-slide-in-rtl { from { opacity: 0; translate: -18px 0; } to { opacity: 1; translate: 0 0; } }

  .sidebar-menu .nav-link { transition: background .2s ease, color .2s ease, transform .25s var(--mo-ease); }
  .sidebar-menu .nav-link:hover { transform: translateX(5px); }
  [dir="rtl"] .sidebar-menu .nav-link:hover { transform: translateX(-5px); }
  .sidebar-menu .nav-icon { transition: transform .3s var(--mo-ease); }
  .sidebar-menu .nav-link:hover .nav-icon { transform: scale(1.28) rotate(-8deg); }

  .brand-badge i { display: inline-block; animation: mo-bolt 2.4s ease-in-out infinite; }
  .navbar-badge { animation: mo-ping 2.2s infinite; }

  .avatar { transition: transform .3s var(--mo-ease); }
  .avatar:hover { transform: rotate(12deg) scale(1.12); }

  .card, .panel, .feature, .plan { position: relative; }

  .card::before, .panel::before, .feature::before, .plan::before {
    content: '';
    position: absolute;
    inset: 0;
    border-radius: inherit;
    pointer-events: none;
    background: radial-gradient(280px circle at var(--mx, 50%) var(--my, 50%), rgba(34, 197, 94, .13), transparent 62%);
    opacity: 0;
    transition: opacity .3s ease;
  }

  .card:hover::before, .panel:hover::before, .feature:hover::before, .plan:hover::before { opacity: 1; }

  html .small-box,
  html .small-box:hover,
  html .feature,
  html .feature:hover,
  html .plan,
  html .plan:hover,
  html .panel.stat,
  html .panel.stat:hover {
    transform: perspective(800px) rotateX(var(--rx, 0deg)) rotateY(var(--ry, 0deg)) translateY(var(--ty, 0px));
    transition: transform .18s ease-out, box-shadow .3s ease, border-color .3s ease;
  }

  html .small-box:hover, html .feature:hover, html .plan:hover, html .panel.stat:hover { --ty: -6px; }

  .small-box:hover { box-shadow: 0 18px 38px rgba(22, 163, 74, .25); }
  .small-box .small-box-icon { transition: transform .4s var(--mo-ease), opacity .3s ease; }
  .small-box:hover .small-box-icon { transform: scale(1.2) rotate(-8deg); opacity: .3; }

  .btn, button.primary, .pill { position: relative; overflow: hidden; }

  .btn-warning::before, .btn-gym::before, button.primary::before {
    content: '';
    position: absolute;
    top: 0;
    bottom: 0;
    left: -80%;
    width: 50%;
    background: linear-gradient(100deg, transparent, rgba(255, 255, 255, .38), transparent);
    transform: skewX(-20deg);
    transition: left .7s ease;
    pointer-events: none;
  }

  .btn-warning:hover::before, .btn-gym:hover::before, button.primary:hover::before { left: 135%; }

  .btn:active, button.primary:active { transform: scale(.96); }

  .btn-sm i { display: inline-block; transition: transform .3s var(--mo-ease); }
  .btn-sm:hover i { transform: scale(1.25) rotate(-10deg); }

  .badge { transition: transform .2s ease; }
  .badge:hover { transform: scale(1.1); }

  .pill { transition: background .2s ease, color .2s ease, transform .25s var(--mo-ease); }
  .pill:hover { transform: translateY(-2px); }
  .pill i { display: inline-block; transition: transform .3s var(--mo-ease); }
  .pill:hover i { transform: scale(1.25) rotate(-8deg); }

  .list-row { transition: padding .25s var(--mo-ease), background .25s ease; }
  .list-row:hover { padding-inline-start: 10px; background: rgba(34, 197, 94, .06); }

  tbody tr { transition: background .2s ease; }
  tbody tr:hover > td:first-child { box-shadow: inset 3px 0 0 #22c55e; }
  [dir="rtl"] tbody tr:hover > td:first-child { box-shadow: inset -3px 0 0 #22c55e; }

  .progress-bar { transform-origin: left center; animation: mo-grow 1.2s var(--mo-ease) both; }
  [dir="rtl"] .progress-bar { transform-origin: right center; }

  .form-control, .form-select { transition: border-color .2s ease, box-shadow .2s ease, translate .2s ease; }
  .form-control:focus, .form-select:focus { translate: 0 -2px; }

  .hero { position: relative; overflow: hidden; }
  .hero::after {
    content: '';
    position: absolute;
    width: 380px;
    height: 380px;
    top: -70px;
    inset-inline-end: 6%;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(34, 197, 94, .28), transparent 70%);
    animation: mo-float 8s ease-in-out infinite;
    pointer-events: none;
  }

  .mo-ripple {
    position: absolute;
    width: 40px;
    height: 40px;
    margin: -20px 0 0 -20px;
    border-radius: 50%;
    background: rgba(255, 255, 255, .45);
    transform: scale(0);
    animation: mo-ripple .65s ease-out forwards;
    pointer-events: none;
  }

  @media (prefers-reduced-motion: reduce) {
    *, *::before, *::after { animation: none !important; transition: none !important; }
    .mo-reveal { opacity: 1 !important; }
  }
</style>
