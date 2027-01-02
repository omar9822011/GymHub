<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}" data-bs-theme="{{ \App\Models\Setting::get('theme', 'dark') }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Gym Hub</title>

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
      --muted: #6b7280;
      --shadow: 0 1px 2px rgba(16, 24, 40, .04), 0 10px 28px rgba(16, 24, 40, .07);
    }

    [data-bs-theme="dark"] {
      --bs-body-bg: #0b0e11;
      --bs-body-color: #e5e7eb;
      --panel: #12161b;
      --line: #1f252d;
      --muted: #9ca3af;
      --shadow: 0 1px 2px rgba(0, 0, 0, .3), 0 10px 28px rgba(0, 0, 0, .3);
    }

    body { font-family: 'Tajawal', 'Inter', system-ui, sans-serif; font-weight: 500; }

    .topbar { border-bottom: 1px solid var(--line); background: var(--panel); }

    .brand { display: flex; align-items: center; gap: 10px; font-weight: 800; font-size: 1.25rem; color: var(--bs-body-color); text-decoration: none; }
    .brand-badge {
      display: inline-flex; align-items: center; justify-content: center;
      width: 36px; height: 36px; border-radius: 11px; color: #fff;
      background: linear-gradient(135deg, #22c55e, #15803d);
      box-shadow: 0 6px 14px rgba(22, 163, 74, .35);
    }

    .btn-gym {
      background: var(--gym); border-color: var(--gym); color: #fff;
      border-radius: 12px; font-weight: 700; padding: 10px 22px;
      box-shadow: 0 8px 18px rgba(22, 163, 74, .28);
    }
    .btn-gym:hover { background: var(--gym-dark); border-color: var(--gym-dark); color: #fff; }

    .btn-line { border: 1px solid var(--line); color: var(--bs-body-color); border-radius: 12px; font-weight: 700; padding: 10px 22px; background: var(--panel); }
    .btn-line:hover { border-color: var(--gym); color: var(--gym); }

    .hero {
      padding: 90px 0 80px;
      background:
        radial-gradient(600px 300px at 80% 0%, rgba(34, 197, 94, .18), transparent 70%),
        radial-gradient(500px 280px at 10% 100%, rgba(22, 163, 74, .12), transparent 70%);
    }
    .hero h1 { font-weight: 800; font-size: clamp(2rem, 5vw, 3.4rem); line-height: 1.25; }
    .hero h1 span { color: var(--gym); }
    .hero p { color: var(--muted); font-size: 1.15rem; max-width: 560px; }

    .section { padding: 70px 0; }
    .section-title { font-weight: 800; font-size: 1.9rem; }
    .section-sub { color: var(--muted); }

    .feature, .plan {
      background: var(--panel); border: 1px solid var(--line); border-radius: 18px;
      box-shadow: var(--shadow); padding: 26px; height: 100%;
      transition: transform .2s ease;
    }
    .feature:hover, .plan:hover { transform: translateY(-4px); }

    .feature .icon {
      width: 52px; height: 52px; border-radius: 14px; background: var(--gym-soft); color: var(--gym);
      display: inline-flex; align-items: center; justify-content: center; font-size: 1.5rem; margin-bottom: 16px;
    }
    .feature h5 { font-weight: 800; }
    .feature p { color: var(--muted); margin: 0; }

    .plan h5 { font-weight: 800; }
    .plan .price { font-size: 2.2rem; font-weight: 800; color: var(--gym); }
    .plan .price small { font-size: 1rem; color: var(--muted); font-weight: 600; }
    .plan .duration { color: var(--muted); margin-bottom: 20px; }

    .footer { border-top: 1px solid var(--line); padding: 26px 0; color: var(--muted); }
  /*gh-home*/ .topbar .btn, .hero .btn { display:inline-flex; align-items:center; justify-content:center; height:44px; white-space:nowrap; } .brand { white-space:nowrap; } @media (max-width:575.98px) { .topbar .btn { padding:0 12px; font-size:.85rem; } .hero .btn { width:100%; } } @media (max-width:419.98px) { .brand { font-size:0; gap:0; } .brand-badge { font-size:1.1rem; } }
  </style>
  @include('partials.motion-css')
  @include('partials.theme-head')
  @include('partials.theme-transition')
@include('partials.youth')
</head>

<body>
    @include('partials.loader')


  <header class="topbar">
    <div class="container d-flex align-items-center justify-content-between py-3">
      <a href="{{ route('home') }}" class="brand">
        <span class="brand-badge"><i class="bi bi-lightning-charge-fill"></i></span>
        Gym Hub
      </a>

      @auth
        <a href="{{ route('panel') }}" class="btn btn-gym">{{ __('حسابي') }}</a>
      @else
        <div class="d-flex gap-2">
          <a href="{{ route('login') }}" class="btn btn-line">{{ __('تسجيل الدخول') }}</a>
          <a href="{{ route('register') }}" class="btn btn-gym">{{ __('إنشاء حساب جديد') }}</a>
        </div>
      @endauth
    </div>
  </header>

  <section class="hero">
    <div class="container">
      <h1>{{ __('ابدأ رحلتك نحو لياقة أفضل') }}</h1>
      <p class="mt-3 mb-4">{{ __('تمارين ومدربون محترفون وأجهزة حديثة في مكان واحد.') }}</p>
      <div class="d-flex flex-wrap gap-2">
        <a href="#plans" class="btn btn-gym">{{ __('اطّلع على الباقات') }}</a>
      </div>
    </div>
  </section>

  <section class="section pt-0">
    <div class="container">
      <h2 class="section-title text-center mb-5">{{ __('لماذا Gym Hub؟') }}</h2>
      <div class="row g-4">
        <div class="col-md-6 col-lg-3">
          <div class="feature">
            <div class="icon"><i class="bi bi-person-badge"></i></div>
            <h5>{{ __('مدربون محترفون') }}</h5>
            <p>{{ __('فريق خبير يرافقك خطوة بخطوة.') }}</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-3">
          <div class="feature">
            <div class="icon"><i class="bi bi-calendar-week"></i></div>
            <h5>{{ __('حصص جماعية متنوعة') }}</h5>
            <p>{{ __('جدول أسبوعي يناسب وقتك.') }}</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-3">
          <div class="feature">
            <div class="icon"><i class="bi bi-clipboard2-pulse"></i></div>
            <h5>{{ __('خطط تمارين مخصصة') }}</h5>
            <p>{{ __('برامج مبنية على هدفك ومستواك.') }}</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-3">
          <div class="feature">
            <div class="icon"><i class="bi bi-wrench-adjustable"></i></div>
            <h5>{{ __('أجهزة حديثة') }}</h5>
            <p>{{ __('معدات تُصان باستمرار لتمرين آمن.') }}</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="section pt-0" id="plans">
    <div class="container">
      <div class="text-center mb-5">
        <h2 class="section-title">{{ __('باقات الاشتراك') }}</h2>
        <p class="section-sub mb-0">{{ __('اختر الباقة المناسبة لك') }}</p>
      </div>

      <div class="row g-4 justify-content-center">
        @forelse ($plans as $plan)
          <div class="col-md-6 col-lg-4">
            <div class="plan text-center">
              <h5>{{ $plan->name }}</h5>
              <div class="price my-3">
                {{ number_format($plan->price, 2) }}
                <small>{{ \App\Models\Setting::currency() }}</small>
              </div>
              <div class="duration">{{ $plan->duration_in_days }} {{ __('يوم') }}</div>
              <a href="{{ route('register') }}" class="btn btn-gym w-100">{{ __('ابدأ الآن') }}</a>
            </div>
          </div>
        @empty
          <p class="text-center section-sub">{{ __('لا توجد باقات حالياً') }}</p>
        @endforelse
      </div>
    </div>
  </section>

  <footer class="footer">
    <div class="container text-center">
      © {{ date('Y') }} Gym Hub — {{ __('جميع الحقوق محفوظة') }}
    </div>
  </footer>

@include('partials.motion-js')
@include('partials.theme-toggle')

@include('partials.arm')
@include('partials.rain')
@include('partials.micro')
</body>
</html>
