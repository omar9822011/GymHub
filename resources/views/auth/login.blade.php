<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}" data-theme="{{ \App\Models\Setting::get('theme', 'dark') }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('تسجيل الدخول') }} | Gym Hub</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    @include('partials.auth-style')
  @include('partials.theme-head')
  @include('partials.theme-transition')
@include('partials.youth')
</head>
<body>
    @include('partials.loader')
@include('partials.auth-bg')

<div class="card">
    <a href="{{ route('home') }}" class="logo stagger" style="--d: .15s"><span class="logo-badge"><i class="bi bi-lightning-charge-fill"></i></span> Gym Hub</a>
    <div class="subtitle stagger" style="--d: .25s">{{ __('سجّل دخولك للمتابعة') }}</div>

    @if ($errors->any())
        <div class="error">{{ __($errors->first()) }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="field stagger" style="--d: .35s">
            <label for="email">{{ __('البريد الإلكتروني') }}</label>
            <div class="control">
                <i class="bi bi-envelope icon"></i>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>
            </div>
        </div>

        <div class="field stagger" style="--d: .45s">
            <label for="password">{{ __('كلمة السر') }}</label>
            <div class="control">
                <i class="bi bi-lock icon"></i>
                <input type="password" id="password" name="password" required>
                <button type="button" class="eye" tabindex="-1" aria-label="{{ __('كلمة السر') }}"><i class="bi bi-eye"></i></button>
            </div>
        </div>

        <label class="remember stagger" style="--d: .52s">
            <input type="checkbox" name="remember" value="1">
            {{ __('تذكرني') }}
        </label>

        <button type="submit" class="primary stagger" style="--d: .6s"><span class="spinner"></span>{{ __('دخول') }}</button>
      @if (session('status'))
    <p style="text-align:center;color:#22c55e">{{ __(session('status')) }}</p>
  @endif
  <p style="text-align:center;margin:12px 0 0">
    <a href="{{ route('password.request') }}" style="color:#22c55e">{{ __('نسيت كلمة السر؟') }}</a>
  </p>
</form>

    <div class="switch stagger" style="--d: .7s">
        {{ __('ليس لديك حساب؟') }}
        <a href="{{ route('register') }}">{{ __('إنشاء حساب جديد') }}</a>
    </div>
</div>

@include('partials.auth-js')
@include('partials.theme-toggle')
@include('partials.rain')
</body>
</html>
