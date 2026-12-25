@extends('layouts.app')

@php $editing = $member->exists; @endphp

@section('title', $editing ? __('تعديل عضو') : __('إضافة عضو'))
@section('heading', $editing ? __('تعديل بيانات العضو') : __('إضافة عضو جديد'))

@section('content')
  @if (session('success'))
    <div class="alert alert-success">{{ __(session('success')) }}</div>
  @endif
  @if (session('error'))
    <div class="alert alert-danger">{{ __(session('error')) }}</div>
  @endif

  @if ($errors->any())
    <div class="alert alert-danger">
      <ul class="mb-0">
        @foreach ($errors->all() as $error)
          <li>{{ __($error) }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <div class="card">
    <div class="card-body">
      <form method="POST" action="{{ $editing ? route('gym.members.update', $member) : route('gym.members.store') }}">
        @csrf
        @if ($editing)
          @method('PUT')
        @endif

        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label" for="first_name">{{ __('الاسم الأول') }}</label>
            <input type="text" id="first_name" name="first_name" class="form-control"
                   value="{{ old('first_name', $member->first_name) }}" required>
          </div>

          <div class="col-md-6">
            <label class="form-label" for="last_name">{{ __('اسم العائلة') }}</label>
            <input type="text" id="last_name" name="last_name" class="form-control"
                   value="{{ old('last_name', $member->last_name) }}" required>
          </div>

          <div class="col-md-6">
            <label class="form-label" for="phone">{{ __('الهاتف') }}</label>
            <input type="text" id="phone" name="phone" class="form-control"
                   value="{{ old('phone', $member->phone) }}" required>
          </div>

          <div class="col-md-6">
            <label class="form-label" for="email">{{ __('البريد الإلكتروني') }}</label>
            <input type="email" id="email" name="email" class="form-control"
                   value="{{ old('email', $member->email) }}">
          </div>

          <div class="col-md-4">
            <label class="form-label" for="gender">{{ __('الجنس') }}</label>
            <select id="gender" name="gender" class="form-select">
              <option value="">{{ __('— اختر —') }}</option>
              <option value="male" @selected(old('gender', $member->gender) === 'male')>{{ __('ذكر') }}</option>
              <option value="female" @selected(old('gender', $member->gender) === 'female')>{{ __('أنثى') }}</option>
            </select>
          </div>

          <div class="col-md-4">
            <label class="form-label" for="birth_date">{{ __('تاريخ الميلاد') }}</label>
            <input type="date" id="birth_date" name="birth_date" class="form-control"
                   value="{{ old('birth_date', $member->birth_date?->format('Y-m-d')) }}">
          </div>

          <div class="col-md-4">
            <label class="form-label" for="status">{{ __('الحالة') }}</label>
            <select id="status" name="status" class="form-select" required>
              <option value="active" @selected(old('status', $member->status) === 'active')>{{ __('نشط') }}</option>
              <option value="inactive" @selected(old('status', $member->status) === 'inactive')>{{ __('غير نشط') }}</option>
            </select>
          </div>

          <div class="col-12">
            <label class="form-label" for="address">{{ __('العنوان') }}</label>
            <input type="text" id="address" name="address" class="form-control"
                   value="{{ old('address', $member->address) }}">
          </div>

          <div class="col-md-6">
            <label class="form-label" for="emergency_contact_name">{{ __('اسم جهة الطوارئ') }}</label>
            <input type="text" id="emergency_contact_name" name="emergency_contact_name" class="form-control"
                   value="{{ old('emergency_contact_name', $member->emergency_contact_name) }}">
          </div>

          <div class="col-md-6">
            <label class="form-label" for="emergency_contact_phone">{{ __('هاتف جهة الطوارئ') }}</label>
            <input type="text" id="emergency_contact_phone" name="emergency_contact_phone" class="form-control"
                   value="{{ old('emergency_contact_phone', $member->emergency_contact_phone) }}">
          </div>
        </div>

        <div class="mt-4 d-flex gap-2">
          <button type="submit" class="btn btn-warning">{{ $editing ? __('حفظ التعديلات') : __('إضافة العضو') }}</button>
          <a href="{{ route('gym.members') }}" class="btn btn-outline-secondary">{{ __('إلغاء') }}</a>
        </div>
      </form>
    </div>
  </div>

  @if ($editing)
    @can('accounts.manage')
    <div class="card">
      <div class="card-header">{{ __('حساب الدخول') }}</div>
      <div class="card-body">
        @if ($member->user_id)
          <p class="text-success"><i class="bi bi-check-circle"></i> {{ __('حساب الدخول مفعّل') }}: {{ $member->email }}</p>
        @else
          <p class="text-secondary">{{ __('لا يوجد حساب دخول لهذا العضو') }}</p>
        @endif

        <form method="POST" action="{{ route('gym.members.account', $member) }}" class="row g-2 align-items-end">
          @csrf
          <div class="col-md-5">
            <label class="form-label" for="account_password">{{ $member->user_id ? __('كلمة سر جديدة') : __('كلمة السر') }}</label>
            <input type="password" id="account_password" name="password" class="form-control" minlength="8" required autocomplete="new-password">
          </div>
          <div class="col-auto">
            <button type="submit" class="btn btn-warning">{{ $member->user_id ? __('تغيير كلمة السر') : __('إنشاء حساب') }}</button>
          </div>
        </form>

        @if ($member->user_id)
          <form method="POST" action="{{ route('gym.members.account.destroy', $member) }}" class="mt-3"
                onsubmit="return confirm({{ Js::from(__('هل تريد حذف حساب الدخول؟')) }});">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-outline-danger btn-sm">{{ __('حذف الحساب') }}</button>
          </form>
        @endif
      </div>
    </div>
    @endcan
  @endif
@endsection
