@extends('partials.simple-page')

@section('body')
  <h1>{{ __('كلمة سر جديدة') }}</h1>
  @if ($errors->any())
    <p class="error">{{ $errors->first() }}</p>
  @endif
  <form method="POST" action="{{ route('password.update') }}">
    @csrf
    <input type="hidden" name="token" value="{{ $token }}">
    <label for="email">{{ __('البريد الإلكتروني') }}</label>
    <input type="email" id="email" name="email" value="{{ old('email', $email) }}" required>
    <label for="password">{{ __('كلمة السر الجديدة') }}</label>
    <input type="password" id="password" name="password" minlength="8" required autofocus>
    <label for="password_confirmation">{{ __('تأكيد كلمة السر') }}</label>
    <input type="password" id="password_confirmation" name="password_confirmation" minlength="8" required>
    <button type="submit">{{ __('حفظ') }}</button>
  </form>
@endsection
