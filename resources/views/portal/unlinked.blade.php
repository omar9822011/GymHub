@extends('layouts.portal')

@section('title', __('أكمل ملفك الشخصي'))

@php
  $parts = explode(' ', trim(auth()->user()->name), 2);
@endphp

@section('content')
  <div class="row justify-content-center">
    <div class="col-lg-6">
      <div class="panel">
        <h4 class="fw-bold mb-1">{{ __('أكمل ملفك الشخصي') }}</h4>
        <p class="muted mb-4">{{ __('عبّي بياناتك لنربط حسابك بسجل عضو في النادي.') }}</p>

        @if ($errors->any())
          <div class="alert alert-danger">
            <ul class="mb-0">
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <form method="POST" action="{{ route('portal.profile') }}">
          @csrf

          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label fw-bold" for="first_name">{{ __('الاسم الأول') }}</label>
              <input type="text" id="first_name" name="first_name" class="form-control" value="{{ old('first_name', $parts[0] ?? '') }}" required>
            </div>

            <div class="col-md-6">
              <label class="form-label fw-bold" for="last_name">{{ __('اسم العائلة') }}</label>
              <input type="text" id="last_name" name="last_name" class="form-control" value="{{ old('last_name', $parts[1] ?? '') }}" required>
            </div>

            <div class="col-md-6">
              <label class="form-label fw-bold" for="phone">{{ __('الهاتف') }}</label>
              <input type="text" id="phone" name="phone" class="form-control" value="{{ old('phone') }}" required>
            </div>

            <div class="col-md-6">
              <label class="form-label fw-bold" for="gender">{{ __('الجنس') }}</label>
              <select id="gender" name="gender" class="form-select" required>
                <option value="">{{ __('— اختر —') }}</option>
                <option value="male" @selected(old('gender') === 'male')>{{ __('ذكر') }}</option>
                <option value="female" @selected(old('gender') === 'female')>{{ __('أنثى') }}</option>
              </select>
            </div>
          </div>

          <button type="submit" class="btn btn-gym w-100 mt-4">{{ __('حفظ') }}</button>
        </form>
      </div>
    </div>
  </div>
@endsection
