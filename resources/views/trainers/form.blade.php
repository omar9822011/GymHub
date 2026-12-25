@extends('layouts.app')

@php $editing = $trainer->exists; @endphp

@section('title', $editing ? __('تعديل مدرب') : __('إضافة مدرب'))
@section('heading', $editing ? __('تعديل بيانات المدرب') : __('إضافة مدرب جديد'))

@section('content')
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
    <div class="card-body">
      <form method="POST" action="{{ $editing ? route('gym.trainers.update', $trainer) : route('gym.trainers.store') }}">
        @csrf
        @if ($editing)
          @method('PUT')
        @endif

        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label" for="name">{{ __('الاسم') }}</label>
            <input type="text" id="name" name="name" class="form-control"
                   value="{{ old('name', $trainer->name) }}" required>
          </div>

          <div class="col-md-6">
            <label class="form-label" for="specialty">{{ __('التخصص') }}</label>
            <input type="text" id="specialty" name="specialty" class="form-control"
                   value="{{ old('specialty', $trainer->specialty) }}">
          </div>

          <div class="col-md-6">
            <label class="form-label" for="phone">{{ __('الهاتف') }}</label>
            <input type="text" id="phone" name="phone" class="form-control"
                   value="{{ old('phone', $trainer->phone) }}">
          </div>

          <div class="col-md-6">
            <label class="form-label" for="email">{{ __('البريد الإلكتروني') }}</label>
            <input type="email" id="email" name="email" class="form-control"
                   value="{{ old('email', $trainer->email) }}">
          </div>

          <div class="col-md-4">
            <label class="form-label" for="hire_date">{{ __('تاريخ التعيين') }}</label>
            <input type="date" id="hire_date" name="hire_date" class="form-control"
                   value="{{ old('hire_date', $trainer->hire_date?->format('Y-m-d')) }}">
          </div>

          <div class="col-md-4">
            <label class="form-label" for="salary">{{ __('الراتب') }}</label>
            <input type="number" id="salary" name="salary" class="form-control" min="0" step="0.01"
                   value="{{ old('salary', $trainer->salary) }}">
          </div>

          <div class="col-md-4">
            <label class="form-label" for="is_active">{{ __('الحالة') }}</label>
            <select id="is_active" name="is_active" class="form-select" required>
              <option value="1" @selected((string) old('is_active', (int) $trainer->is_active) === '1')>{{ __('نشط') }}</option>
              <option value="0" @selected((string) old('is_active', (int) $trainer->is_active) === '0')>{{ __('غير نشط') }}</option>
            </select>
          </div>
        </div>

        <div class="mt-4 d-flex gap-2">
          <button type="submit" class="btn btn-warning">{{ $editing ? __('حفظ التعديلات') : __('إضافة المدرب') }}</button>
          <a href="{{ route('gym.trainers') }}" class="btn btn-outline-secondary">{{ __('إلغاء') }}</a>
        </div>
      </form>
    </div>
  </div>
@endsection
