@extends('layouts.app')

@php
  $editing = $user->exists;
  $self = $editing && $user->id === auth()->id();
  $currentRole = old('role', $user->role === 'admin' ? 'super_admin' : $user->role);
@endphp

@section('title', $editing ? __('تعديل موظف') : __('إضافة موظف'))
@section('heading', $editing ? __('تعديل بيانات الموظف') : __('إضافة موظف جديد'))

@section('content')
  @if (session('error'))
    <div class="alert alert-danger">{{ __(session('error')) }}</div>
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

  <div class="row g-4">
    <div class="col-lg-7">
      <div class="card">
        <div class="card-body">
          <form method="POST" action="{{ $editing ? route('gym.staff.update', $user) : route('gym.staff.store') }}">
            @csrf
            @if ($editing)
              @method('PUT')
            @endif

            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label" for="name">{{ __('الاسم الكامل') }}</label>
                <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
              </div>

              <div class="col-md-6">
                <label class="form-label" for="email">{{ __('البريد الإلكتروني') }}</label>
                <input type="email" id="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
              </div>

              <div class="col-md-6">
                <label class="form-label" for="role">{{ __('الصلاحية') }}</label>
                @if ($self)
                  <input type="hidden" name="role" value="{{ $user->role === 'admin' ? 'super_admin' : $user->role }}">
                @endif
                <select id="role" name="role" class="form-select" required @disabled($self)>
                  <option value="sub_admin" @selected($currentRole === 'sub_admin')>{{ __('ساب أدمن') }}</option>
                  <option value="super_admin" @selected($currentRole === 'super_admin')>{{ __('سوبر أدمن') }}</option>
                </select>
              </div>

              <div class="col-md-6">
                <label class="form-label" for="password">{{ __('كلمة السر') }}</label>
                <input type="password" id="password" name="password" class="form-control" minlength="8"
                       autocomplete="new-password" @required(! $editing)>
                @if ($editing)
                  <div class="form-text">{{ __('اترك كلمة السر فارغة إذا لا تريد تغييرها') }}</div>
                @endif
              </div>
            </div>

            <div class="mt-4 d-flex gap-2">
              <button type="submit" class="btn btn-warning">{{ $editing ? __('حفظ التعديلات') : __('إضافة الموظف') }}</button>
              <a href="{{ route('gym.staff') }}" class="btn btn-outline-secondary">{{ __('إلغاء') }}</a>
            </div>
          </form>
        </div>
      </div>
    </div>

    <div class="col-lg-5">
      <div class="card">
        <div class="card-header">{{ __('صلاحيات الأدوار') }}</div>
        <div class="card-body">
          <p class="mb-3">
            <span class="badge text-bg-success">{{ __('سوبر أدمن') }}</span><br>
            <span class="text-secondary">{{ __('صلاحيات كاملة: حذف، إعدادات النظام، إدارة الموظفين وحسابات الأعضاء.') }}</span>
          </p>
          <p class="mb-0">
            <span class="badge text-bg-warning">{{ __('ساب أدمن') }}</span><br>
            <span class="text-secondary">{{ __('يشوف ويضيف ويعدّل بيانات النادي، بدون حذف أو إعدادات أو إدارة موظفين.') }}</span>
          </p>
        </div>
      </div>
    </div>
  </div>
@endsection
