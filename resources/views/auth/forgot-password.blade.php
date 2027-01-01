@extends('partials.simple-page')

@section('body')
  <h1>{{ __('نسيت كلمة السر؟') }}</h1>
  @if (session('status'))
    <p class="note">{{ __(session('status')) }}</p>
  @endif
  @error('email')
    <p class="error">{{ $message }}</p>
  @enderror
  <form method="POST" action="{{ route('password.email') }}">
    @csrf
    <label for="email">{{ __('البريد الإلكتروني') }}</label>
    <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>
    <button type="submit">{{ __('أرسل الرابط') }}</button>
  </form>
  <p><a href="{{ route('login') }}">{{ __('رجوع لتسجيل الدخول') }}</a></p>
@endsection
