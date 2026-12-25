<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}" data-bs-theme="{{ \App\Models\Setting::get('theme', 'dark') }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'Gym Hub') | Gym Hub</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Tajawal:wght@400;500;700;800&display=swap">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap{{ app()->getLocale() === 'ar' ? '.rtl' : '' }}.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

  <style>
    :root { --gym: #16a34a; --gym-dark: #15803d; --gym-soft: rgba(22, 163, 74, .12); }

    [data-bs-theme="light"] {
      --bs-body-bg: #f5f7f6;
      --bs-body-color: #1f2937;
      --panel: #ffffff;
      --line: #e6ebe8;
      --head: #f9fbfa;
      --muted: #6b7280;
      --shadow: 0 1px 2px rgba(16, 24, 40, .04), 0 8px 24px rgba(16, 24, 40, .06);
    }

    [data-bs-theme="dark"] {
      --bs-body-bg: #0b0e11;
      --bs-body-color: #e5e7eb;
      --panel: #12161b;
      --line: #1f252d;
      --head: #161b21;
      --muted: #9ca3af;
      --shadow: 0 1px 2px rgba(0, 0, 0, .3), 0 8px 24px rgba(0, 0, 0, .28);
    }

    body { font-family: 'Tajawal', 'Inter', system-ui, sans-serif; font-weight: 500; }

    .topbar { border-bottom: 1px solid var(--line); background: var(--panel); position: sticky; top: 0; z-index: 10; }

    .brand { display: flex; align-items: center; gap: 10px; font-weight: 800; font-size: 1.2rem; color: var(--bs-body-color); text-decoration: none; }
    .brand-badge {
      display: inline-flex; align-items: center; justify-content: center;
      width: 34px; height: 34px; border-radius: 10px; color: #fff;
      background: linear-gradient(135deg, #22c55e, #15803d);
      box-shadow: 0 6px 14px rgba(22, 163, 74, .35);
    }

    .pills { display: flex; gap: 6px; overflow-x: auto; }
    .pill {
      display: inline-flex; align-items: center; gap: 6px; white-space: nowrap;
      padding: 8px 14px; border-radius: 12px; font-weight: 700;
      color: var(--muted); text-decoration: none; transition: all .15s ease;
    }
    .pill:hover { background: var(--gym-soft); color: var(--gym); }
    .pill.active { background: var(--gym-soft); color: var(--gym); }

    .avatar {
      display: inline-flex; align-items: center; justify-content: center;
      width: 32px; height: 32px; border-radius: 50%;
      background: var(--gym-soft); color: var(--gym); font-weight: 800;
    }

    .btn-gym {
      background: var(--gym); border-color: var(--gym); color: #fff;
      border-radius: 12px; font-weight: 700;
      box-shadow: 0 6px 14px rgba(22, 163, 74, .25);
    }
    .btn-gym:hover { background: var(--gym-dark); border-color: var(--gym-dark); color: #fff; }

    .btn-line { border: 1px solid var(--line); color: var(--bs-body-color); border-radius: 12px; font-weight: 700; background: var(--panel); }
    .btn-line:hover { border-color: var(--gym); color: var(--gym); }

    .page-title { font-weight: 800; margin-bottom: 20px; }

    .panel {
      background: var(--panel); border: 1px solid var(--line); border-radius: 18px;
      box-shadow: var(--shadow); padding: 22px; margin-bottom: 20px;
    }
    .panel-title { font-weight: 800; font-size: 1.05rem; margin-bottom: 14px; }
    .muted { color: var(--muted); }

    .sub-card { background: linear-gradient(135deg, rgba(34, 197, 94, .14), rgba(22, 163, 74, .04)); border-color: rgba(22, 163, 74, .35); }
    .big { font-size: 3rem; font-weight: 800; color: var(--gym); line-height: 1; }

    .progress { height: 10px; border-radius: 999px; background: var(--line); }
    .progress-bar { background: linear-gradient(90deg, #22c55e, #15803d); border-radius: 999px; }

    .stat { text-align: center; }
    .stat .num { font-size: 2rem; font-weight: 800; color: var(--gym); }

    .list-row { display: flex; justify-content: space-between; align-items: center; gap: 12px; padding: 12px 0; border-bottom: 1px solid var(--line); }
    .list-row:last-child { border-bottom: 0; }

    .badge { border-radius: 999px; padding: .45em .8em; font-weight: 700; }
    .badge-ok { background: rgba(34, 197, 94, .16); color: #16a34a; }
    .badge-warn { background: rgba(245, 158, 11, .16); color: #d97706; }
    .badge-off { background: rgba(107, 114, 128, .18); color: var(--muted); }

    .table { --bs-table-bg: transparent; --bs-table-border-color: var(--line); margin: 0; }
    .table thead th { background: var(--head); color: var(--muted); font-size: .8rem; font-weight: 700; padding: 12px 14px; }
    .table td { padding: 12px 14px; vertical-align: middle; }

    details.plan-item summary { cursor: pointer; font-weight: 800; list-style: none; display: flex; justify-content: space-between; align-items: center; gap: 10px; }
    details.plan-item summary::-webkit-details-marker { display: none; }

    .alert { border-radius: 14px; font-weight: 600; }
    .footer { border-top: 1px solid var(--line); padding: 22px 0; color: var(--muted); }
  </style>
  @include('partials.motion-css')
  @include('partials.theme-head')
  @include('partials.theme-transition')
</head>

<body>
    @include('partials.loader')
@include('partials.preloader')
@php
  $links = [
    ['portal.home',     'الرئيسية',      'bi-house'],
    ['portal.classes',  'الحصص',         'bi-calendar-week'],
    ['portal.workouts', 'خطط التمارين',  'bi-clipboard2-pulse'],
    ['portal.payments', 'مدفوعاتي',      'bi-cash-coin'],
  ];
@endphp

<header class="topbar">
  <div class="container d-flex align-items-center justify-content-between py-3 gap-3 flex-wrap">
    <a href="{{ route('portal.home') }}" class="brand">
      <span class="brand-badge"><i class="bi bi-lightning-charge-fill"></i></span>
      Gym Hub
    </a>

    <nav class="pills">
      @foreach ($links as [$route, $label, $icon])
        <a href="{{ route($route) }}" class="pill {{ request()->routeIs($route . '*') ? 'active' : '' }}">
          <i class="bi {{ $icon }}"></i> {{ __($label) }}
        </a>
      @endforeach
    </nav>

    <div class="d-flex align-items-center gap-2">
      <span class="avatar">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
      <span class="d-none d-md-inline fw-bold">{{ auth()->user()->name }}</span>
      <form method="POST" action="{{ route('logout') }}" class="m-0">
        @csrf
        <button type="submit" class="btn btn-line btn-sm"><i class="bi bi-box-arrow-right"></i> {{ __('خروج') }}</button>
      </form>
    </div>
  </div>
</header>

<main class="container py-4">
  @if (session('success'))
    <div class="alert alert-success">{{ __(session('success')) }}</div>
  @endif
  @if (session('error'))
    <div class="alert alert-danger">{{ __(session('error')) }}</div>
  @endif

  @yield('content')
</main>

<footer class="footer">
  <div class="container text-center">
    © {{ date('Y') }} Gym Hub — {{ __('جميع الحقوق محفوظة') }}
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
@include('partials.motion-js')
@include('partials.theme-toggle')
@include('partials.rain')
</body>
</html>
