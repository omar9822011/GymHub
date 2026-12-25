@extends('layouts.app')

@section('title', __('الإعدادات'))
@section('heading', __('الإعدادات'))

@section('content')
  @if (session('success'))
    <div class="alert alert-success">{{ __(session('success')) }}</div>
  @endif

  @if ($errors->any())
    <div class="alert alert-danger">
      <ul class="mb-0">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <div class="card">
    <div class="card-header">{{ __('الإعدادات العامة') }}</div>
    <div class="card-body">
      <form method="POST" action="{{ route('gym.settings.update') }}">
        @csrf
        @method('PUT')

        <div class="row g-3">
          <div class="col-md-4">
            <label class="form-label" for="currency">{{ __('رمز العملة') }}</label>
            <input type="text" id="currency" name="currency" class="form-control" maxlength="10"
                   placeholder="{{ __('مثل: ₪ أو $ أو د.أ') }}"
                   value="{{ old('currency', $currency) }}" required>
            <div class="form-text">{{ __('بيظهر بعد كل سعر في النظام.') }}</div>
          </div>

          

          <div class="col-md-4">
            <label class="form-label" for="locale">{{ __('لغة النظام') }}</label>
            <select id="locale" name="locale" class="form-select" required>
              <option value="ar" @selected(old('locale', $locale ?? 'ar') === 'ar')>العربية (Arabic)</option>
              <option value="en" @selected(old('locale', $locale ?? 'ar') === 'en')>English (الإنجليزية)</option>
            </select>
          </div>
        </div>

        <div class="mt-4">
          <button type="submit" class="btn btn-warning">{{ __('حفظ الإعدادات') }}</button>
        </div>
      </form>
    </div>
  </div>
@include('settings.partials_appearance')
@endsection

</div>




