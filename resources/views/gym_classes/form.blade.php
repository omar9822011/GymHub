@extends('layouts.app')

@php $editing = $class->exists; @endphp

@section('title', $editing ? __('تعديل حصة') : __('إضافة حصة'))
@section('heading', $editing ? __('تعديل الحصة') : __('إضافة حصة جديدة'))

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
      <form method="POST" action="{{ $editing ? route('gym.classes.update', $class) : route('gym.classes.store') }}">
        @csrf
        @if ($editing)
          @method('PUT')
        @endif

        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label" for="name">{{ __('اسم الحصة') }}</label>
            <input type="text" id="name" name="name" class="form-control"
                   value="{{ old('name', $class->name) }}" required>
          </div>

          <div class="col-md-6">
            <label class="form-label" for="trainer_id">{{ __('المدرب') }}</label>
            <select id="trainer_id" name="trainer_id" class="form-select">
              <option value="">{{ __('— بدون مدرب —') }}</option>
              @foreach ($trainers as $trainer)
                <option value="{{ $trainer->id }}" @selected((string) old('trainer_id', $class->trainer_id) === (string) $trainer->id)>
                  {{ $trainer->name }}
                </option>
              @endforeach
            </select>
          </div>

          <div class="col-md-4">
            <label class="form-label" for="day_of_week">{{ __('اليوم') }}</label>
            <select id="day_of_week" name="day_of_week" class="form-select" required>
              @foreach ($days as $value => $label)
                <option value="{{ $value }}" @selected(old('day_of_week', $class->day_of_week) === $value)>{{ __($label) }}</option>
              @endforeach
            </select>
          </div>

          <div class="col-md-4">
            <label class="form-label" for="start_time">{{ __('وقت البداية') }}</label>
            <input type="time" id="start_time" name="start_time" class="form-control"
                   value="{{ old('start_time', $class->start_time ? substr($class->start_time, 0, 5) : '') }}" required>
          </div>

          <div class="col-md-4">
            <label class="form-label" for="end_time">{{ __('وقت النهاية') }}</label>
            <input type="time" id="end_time" name="end_time" class="form-control"
                   value="{{ old('end_time', $class->end_time ? substr($class->end_time, 0, 5) : '') }}" required>
          </div>

          <div class="col-md-6">
            <label class="form-label" for="capacity">{{ __('السعة (عدد الأماكن)') }}</label>
            <input type="number" id="capacity" name="capacity" class="form-control" min="1" max="1000"
                   value="{{ old('capacity', $class->capacity) }}" required>
          </div>

          <div class="col-md-6">
            <label class="form-label" for="is_active">{{ __('الحالة') }}</label>
            <select id="is_active" name="is_active" class="form-select" required>
              <option value="1" @selected((string) old('is_active', (int) $class->is_active) === '1')>{{ __('فعّالة') }}</option>
              <option value="0" @selected((string) old('is_active', (int) $class->is_active) === '0')>{{ __('موقوفة') }}</option>
            </select>
          </div>

          <div class="col-12">
            <label class="form-label" for="description">{{ __('الوصف') }}</label>
            <textarea id="description" name="description" class="form-control" rows="3">{{ old('description', $class->description) }}</textarea>
          </div>
        </div>

        <div class="mt-4 d-flex gap-2">
          <button type="submit" class="btn btn-warning">{{ $editing ? __('حفظ التعديلات') : __('إضافة الحصة') }}</button>
          <a href="{{ route('gym.classes') }}" class="btn btn-outline-secondary">{{ __('إلغاء') }}</a>
        </div>
      </form>
    </div>
  </div>
@endsection
