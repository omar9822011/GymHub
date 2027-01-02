<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}" data-bs-theme="{{ \App\Models\Setting::get('theme', 'dark') }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'Gym Hub') | Gym Hub</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Tajawal:wght@400;500;700;800&display=swap">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0/dist/css/adminlte{{ app()->getLocale() === 'ar' ? '.rtl' : '' }}.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

  <style>
    :root {
      --gym: #16a34a;
      --gym-dark: #15803d;
      --gym-soft: rgba(22, 163, 74, .12);
      --radius: 16px;
    }

    [data-bs-theme="light"] {
      --bs-body-bg: #f5f7f6;
      --bs-body-bg-rgb: 245, 247, 246;
      --bs-tertiary-bg: #f5f7f6;
      --bs-tertiary-bg-rgb: 245, 247, 246;
      --bs-secondary-bg: #ffffff;
      --bs-secondary-bg-rgb: 255, 255, 255;
      --bs-body-color: #1f2937;
      --bs-secondary-color: #6b7280;
      --bs-border-color: #e6ebe8;
      --panel: #ffffff;
      --line: #e6ebe8;
      --head: #f9fbfa;
      --shadow: 0 1px 2px rgba(16, 24, 40, .04), 0 8px 24px rgba(16, 24, 40, .06);
      --shadow-hover: 0 2px 4px rgba(16, 24, 40, .06), 0 14px 32px rgba(16, 24, 40, .10);
    }

    [data-bs-theme="dark"] {
      --bs-body-bg: #0b0e11;
      --bs-body-bg-rgb: 11, 14, 17;
      --bs-tertiary-bg: #0b0e11;
      --bs-tertiary-bg-rgb: 11, 14, 17;
      --bs-secondary-bg: #12161b;
      --bs-secondary-bg-rgb: 18, 22, 27;
      --bs-body-color: #e5e7eb;
      --bs-secondary-color: #9ca3af;
      --bs-border-color: #1f252d;
      --panel: #12161b;
      --line: #1f252d;
      --head: #161b21;
      --shadow: 0 1px 2px rgba(0, 0, 0, .3), 0 8px 24px rgba(0, 0, 0, .25);
      --shadow-hover: 0 2px 4px rgba(0, 0, 0, .35), 0 14px 32px rgba(0, 0, 0, .35);
    }

    body {
      font-family: 'Tajawal', 'Inter', system-ui, -apple-system, 'Segoe UI', sans-serif;
      font-weight: 500;
      -webkit-font-smoothing: antialiased;
    }

    .app-header {
      background: var(--panel) !important;
      border-bottom: 1px solid var(--line) !important;
      box-shadow: none;
    }

    .app-header .nav-link { color: var(--bs-secondary-color); font-weight: 600; }
    .app-header .nav-link:hover { color: var(--gym); }

    .avatar {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 28px;
      height: 28px;
      border-radius: 50%;
      background: var(--gym-soft);
      color: var(--gym);
      font-weight: 800;
      font-size: .85rem;
      margin-inline-end: 6px;
    }

    .app-footer {
      background: transparent !important;
      border-top: 1px solid var(--line) !important;
      color: var(--bs-secondary-color);
      font-size: .9rem;
    }

    .app-sidebar {
      background: var(--panel) !important;
      border-inline-start: 1px solid var(--line);
      box-shadow: none !important;
    }

    .sidebar-brand {
      border-bottom: 1px solid var(--line) !important;
      height: 64px;
    }

    .brand-link {
      display: flex;
      align-items: center;
      gap: 10px;
      font-weight: 800;
      font-size: 1.2rem;
      color: var(--bs-body-color) !important;
    }

    .brand-badge {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 34px;
      height: 34px;
      border-radius: 10px;
      background: linear-gradient(135deg, #22c55e, #15803d);
      color: #ffffff;
      box-shadow: 0 6px 14px rgba(22, 163, 74, .35);
    }

    .sidebar-menu .nav-link {
      display: flex;
      align-items: center;
      gap: 10px;
      color: var(--bs-secondary-color);
      border-radius: 12px;
      margin: 3px 12px;
      padding: 10px 14px;
      font-weight: 600;
      transition: background .15s ease, color .15s ease;
    }

    .sidebar-menu .nav-link p { margin: 0; }
    .sidebar-menu .nav-icon { font-size: 1.1rem; margin: 0; }

    .sidebar-menu .nav-link:hover {
      background: var(--gym-soft);
      color: var(--gym);
    }

    .sidebar-link-active {
      background: var(--gym-soft) !important;
      color: var(--gym) !important;
      font-weight: 800 !important;
      box-shadow: inset 3px 0 0 var(--gym);
    }

    [dir="rtl"] .sidebar-link-active { box-shadow: inset -3px 0 0 var(--gym); }

    .app-content-header { padding: 22px 0 6px; }
    .app-content-header h1 { font-weight: 800; font-size: 1.7rem; letter-spacing: -.2px; }

    .card {
      background: var(--panel);
      border: 1px solid var(--line);
      border-radius: var(--radius);
      box-shadow: var(--shadow);
      overflow: hidden;
      margin-bottom: 1.25rem;
    }

    .card-header {
      background: transparent;
      border-bottom: 1px solid var(--line);
      font-weight: 800;
      padding: 16px 20px;
    }

    .card-body { padding: 20px; }
    .card-body.p-0 { padding: 0; }
    .card-footer { background: transparent; border-top: 1px solid var(--line); padding: 14px 20px; }

    .table {
      --bs-table-bg: transparent;
      --bs-table-border-color: var(--line);
      margin-bottom: 0;
    }

    .table thead th {
      background: var(--head);
      color: var(--bs-secondary-color);
      font-weight: 700;
      font-size: .8rem;
      text-transform: uppercase;
      letter-spacing: .4px;
      padding: 14px 16px;
      border-bottom: 1px solid var(--line);
    }

    .table tbody td { padding: 14px 16px; vertical-align: middle; }
    .table-hover > tbody > tr:hover > * { --bs-table-bg-state: var(--gym-soft); }

    .small-box {
      border-radius: var(--radius);
      border: 1px solid var(--line);
      box-shadow: var(--shadow);
      transition: transform .2s ease, box-shadow .2s ease;
    }

    .small-box:hover { transform: translateY(-3px); box-shadow: var(--shadow-hover); }
    .small-box .inner { padding: 20px; }
    .small-box .inner h3 { font-weight: 800; font-size: 2.1rem; margin-bottom: 4px; }
    .small-box .inner p { margin: 0; font-weight: 600; }
    .small-box .small-box-icon { opacity: .16; }

    .small-box-gym {
      background: linear-gradient(135deg, #22c55e, #15803d) !important;
      color: #ffffff !important;
      border-color: transparent;
      box-shadow: 0 10px 24px rgba(22, 163, 74, .30);
    }

    [data-bs-theme="light"] .text-bg-primary { background: #eef4ff !important; color: #1d4ed8 !important; }
    [data-bs-theme="light"] .text-bg-success { background: #ecfdf3 !important; color: #15803d !important; }
    [data-bs-theme="light"] .text-bg-warning { background: #fffaeb !important; color: #b45309 !important; }

    [data-bs-theme="dark"] .text-bg-primary { background: #14203a !important; color: #93c5fd !important; }
    [data-bs-theme="dark"] .text-bg-success { background: #10281b !important; color: #86efac !important; }
    [data-bs-theme="dark"] .text-bg-warning { background: #2b2410 !important; color: #fcd34d !important; }

    .badge { border-radius: 999px; padding: .45em .8em; font-weight: 700; }

    [data-bs-theme="light"] .badge.text-bg-success   { background: #dcfce7 !important; color: #166534 !important; }
    [data-bs-theme="light"] .badge.text-bg-warning   { background: #fef3c7 !important; color: #92400e !important; }
    [data-bs-theme="light"] .badge.text-bg-danger    { background: #fee2e2 !important; color: #991b1b !important; }
    [data-bs-theme="light"] .badge.text-bg-secondary { background: #eceff1 !important; color: #374151 !important; }

    [data-bs-theme="dark"] .badge.text-bg-success   { background: rgba(34, 197, 94, .16) !important; color: #4ade80 !important; }
    [data-bs-theme="dark"] .badge.text-bg-warning   { background: rgba(250, 204, 21, .16) !important; color: #facc15 !important; }
    [data-bs-theme="dark"] .badge.text-bg-danger    { background: rgba(239, 68, 68, .16) !important; color: #f87171 !important; }
    [data-bs-theme="dark"] .badge.text-bg-secondary { background: #1f252d !important; color: #cbd5e1 !important; }

    .form-label { font-weight: 700; font-size: .9rem; margin-bottom: 6px; }

    .form-control, .form-select {
      border-radius: 12px;
      border: 1px solid var(--line);
      padding: 10px 14px;
      background-color: var(--panel);
    }

    .form-control:focus, .form-select:focus {
      border-color: var(--gym);
      box-shadow: 0 0 0 4px rgba(22, 163, 74, .14);
    }

    .btn { border-radius: 12px; font-weight: 700; transition: all .15s ease; }

    .btn-warning {
      background: var(--gym);
      border-color: var(--gym);
      color: #ffffff;
      box-shadow: 0 6px 14px rgba(22, 163, 74, .25);
    }

    .btn-warning:hover, .btn-warning:focus {
      background: var(--gym-dark);
      border-color: var(--gym-dark);
      color: #ffffff;
      transform: translateY(-1px);
    }

    .btn-outline-secondary { border-color: var(--line); color: var(--bs-secondary-color); }
    .btn-outline-secondary:hover { background: var(--gym-soft); border-color: var(--gym); color: var(--gym); }

    .btn-sm.btn-outline-warning,
    .btn-sm.btn-outline-danger {
      width: 34px;
      height: 34px;
      padding: 0;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      border-radius: 10px;
    }

    .btn-outline-warning { color: #d97706; border-color: rgba(217, 119, 6, .4); }
    .btn-outline-warning:hover { background: #d97706; border-color: #d97706; color: #ffffff; }
    .btn-outline-danger { border-color: rgba(220, 38, 38, .4); }

    .alert { border-radius: 14px; border: 1px solid var(--line); font-weight: 600; }
    .alert-success { background: rgba(22, 163, 74, .10); border-color: rgba(22, 163, 74, .35); color: var(--gym); }
    .alert-danger { background: rgba(220, 38, 38, .08); border-color: rgba(220, 38, 38, .35); }

    .page-link { border-radius: 10px; margin: 0 2px; color: var(--gym); border-color: var(--line); }
    .page-item.active .page-link { background: var(--gym); border-color: var(--gym); color: #ffffff; }

    .progress { background: var(--line); border-radius: 999px; height: 8px; }
    .progress-bar { background: var(--gym); border-radius: 999px; }

    .logout-btn {
      background: none;
      border: none;
      padding: 0.5rem 1rem;
      color: inherit;
      cursor: pointer;
    }

    .logout-btn:hover { color: #dc2626; }
  </style>
  @include('partials.motion-css')
  @include('partials.theme-head')
  @include('partials.theme-transition')
@include('partials.youth')
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    @include('partials.loader')
@php
  $menu = [
    ['gym.dashboard',     'لوحة التحكم',      'bi-speedometer2',     'dashboard.view'],
    ['gym.reception',     'الاستقبال',        'bi-door-open',        'members.view'],
    ['gym.members',       'الأعضاء',          'bi-people',           'members.view'],
    ['gym.subscriptions', 'الاشتراكات',       'bi-card-checklist',   'subscriptions.view'],
    ['gym.classes',       'الحصص والجدول',    'bi-calendar-week',    'classes.view'],
    ['gym.trainers',      'المدربون',         'bi-person-badge',     'trainers.view'],
    ['gym.workouts',      'خطط التمارين',     'bi-clipboard2-pulse', 'workouts.view'],
    ['gym.equipment',     'الأجهزة والصيانة', 'bi-wrench-adjustable', 'equipment.view'],
    ['gym.payments',      'المدفوعات',        'bi-cash-coin',        'payments.view'],
    ['gym.staff',         'الموظفون',         'bi-shield-lock',      'staff.manage'],
    ['gym.activity', 'سجل النشاط', 'bi-clock-history', 'staff.manage'],
    ['gym.settings',      'الإعدادات',        'bi-gear',             'settings.manage'],
  ];
@endphp

<div class="app-wrapper">

  <nav class="app-header navbar navbar-expand">
    <div class="container-fluid">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button" aria-label="{{ __('القائمة الجانبية') }}">
            <i class="bi bi-list"></i>
          </a>
        </li>
        <li class="nav-item d-none d-md-block">
          <a href="{{ route('gym.dashboard') }}" class="nav-link">{{ __('الرئيسية') }}</a>
        </li>
      </ul>

      <ul class="navbar-nav ms-auto align-items-center">
        @include('partials.notifications')
        <li class="nav-item">
          <a class="nav-link d-flex align-items-center" href="#">
            <span class="avatar">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
            {{ auth()->user()->name }}
          </a>
        </li>
        <li class="nav-item">
          <form method="POST" action="{{ route('logout') }}" class="m-0" data-type="logout" data-confirm="{{ __('هل تريد تسجيل الخروج؟') }}">
            @csrf
            <button type="submit" class="nav-link logout-btn">
              <i class="bi bi-box-arrow-right"></i> {{ __('خروج') }}
            </button>
          </form>
        </li>
      </ul>
    </div>
  </nav>

  <aside class="app-sidebar">
    <div class="sidebar-brand">
      <a href="{{ route('gym.dashboard') }}" class="brand-link">
        <span class="brand-badge"><i class="bi bi-lightning-charge-fill"></i></span>
        <span class="brand-text">Gym Hub</span>
      </a>
    </div>

    <div class="sidebar-wrapper">
      <nav class="mt-2">
        <ul class="nav sidebar-menu flex-column" role="menu">
          @foreach ($menu as [$route, $label, $icon, $perm])
            @can($perm)
              @php $active = request()->routeIs($route . '*'); @endphp
              <li class="nav-item">
                <a href="{{ route($route) }}"
                   class="nav-link {{ $active ? 'sidebar-link-active' : '' }}"
                   @if ($active) aria-current="page" @endif>
                  <i class="nav-icon bi {{ $icon }}"></i>
                  <p>{{ __($label) }}</p>
                </a>
              </li>
            @endcan
          @endforeach
        </ul>
      </nav>
    </div>
  </aside>

  <main class="app-main">
    <div class="app-content-header">
      <div class="container-fluid">
        <h1 class="mb-0">@yield('heading')</h1>
      </div>
    </div>

    <div class="app-content">
      <div class="container-fluid">
        @yield('content')
      </div>
    </div>
  </main>

  <footer class="app-footer">
    <strong>Gym Hub</strong> — {{ __('نظام إدارة النادي') }}
  </footer>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0/dist/js/adminlte.min.js"></script>
@include('partials.motion-js')
@stack('scripts')
@include('partials.theme-toggle')
@include('partials.rain')
@include('partials.micro')
@include('partials.tabs')
</body>
</html>
