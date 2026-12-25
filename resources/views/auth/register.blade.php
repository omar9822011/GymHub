<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}" data-theme="{{ \App\Models\Setting::get('theme', 'dark') }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('إنشاء حساب جديد') }} | Gym Hub</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    @include('partials.auth-style')
  @include('partials.theme-head')
  @include('partials.theme-transition')
</head>
<body>
    @include('partials.loader')
@include('partials.preloader')
@include('partials.auth-bg')

<div class="card">
    <a href="{{ route('home') }}" class="logo stagger" style="--d: .15s"><span class="logo-badge"><i class="bi bi-lightning-charge-fill"></i></span> Gym Hub</a>
    <div class="subtitle stagger" style="--d: .25s">{{ __('أنشئ حسابك وابدأ رحلتك مع Gym Hub') }}</div>

    @if ($errors->any())
        <div class="error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="field stagger" style="--d: .32s">
            <label for="name">{{ __('الاسم الكامل') }}</label>
            <div class="control">
                <i class="bi bi-person icon"></i>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus>
            </div>
        </div>

        <div class="field stagger" style="--d: .4s">
            <label for="email">{{ __('البريد الإلكتروني') }}</label>
            <div class="control">
                <i class="bi bi-envelope icon"></i>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required>
            </div>
        </div>

        <div class="field stagger" style="--d: .48s">
            <label for="password">{{ __('كلمة السر') }}</label>
            <div class="control">
                <i class="bi bi-lock icon"></i>
                <input type="password" id="password" name="password" minlength="8" required autocomplete="new-password">
                <button type="button" class="eye" tabindex="-1" aria-label="{{ __('كلمة السر') }}"><i class="bi bi-eye"></i></button>
            </div>
        </div>

        <div class="field stagger" style="--d: .56s">
            <label for="password_confirmation">{{ __('تأكيد كلمة السر') }}</label>
            <div class="control">
                <i class="bi bi-shield-lock icon"></i>
                <input type="password" id="password_confirmation" name="password_confirmation" minlength="8" required autocomplete="new-password">
                <button type="button" class="eye" tabindex="-1" aria-label="{{ __('تأكيد كلمة السر') }}"><i class="bi bi-eye"></i></button>
            </div>
        </div>

        <button type="submit" class="primary stagger" style="--d: .66s"><span class="spinner"></span>{{ __('إنشاء حساب جديد') }}</button>
    </form>

    <div class="switch stagger" style="--d: .76s">
        {{ __('لديك حساب؟') }}
        <a href="{{ route('login') }}">{{ __('تسجيل الدخول') }}</a>
    </div>
</div>

@include('partials.auth-js')
@include('partials.theme-toggle')
@include('partials.rain')
</body>
</html>
