@extends('layouts.app')

@php $editing = $item->exists; @endphp

@section('title', $editing ? __('تعديل جهاز') : __('إضافة جهاز'))
@section('heading', $editing ? __('تعديل بيانات الجهاز') : __('إضافة جهاز جديد'))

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
      <form method="POST" action="{{ $editing ? route('gym.equipment.update', $item) : route('gym.equipment.store') }}">
        @csrf
        @if ($editing)
          @method('PUT')
        @endif

        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label" for="name">{{ __('اسم الجهاز') }}</label>
            <input type="text" id="name" name="name" class="form-control"
                   value="{{ old('name', $item->name) }}" required>
          </div>

          <div class="col-md-6">
            <label class="form-label" for="type">{{ __('النوع') }}</label>
            <input type="text" id="type" name="type" class="form-control"
                   placeholder="{{ __('مثل: كارديو، أوزان') }}"
                   value="{{ old('type', $item->type) }}">
          </div>

          <div class="col-md-6">
            <label class="form-label" for="serial_number">{{ __('الرقم التسلسلي') }}</label>
            <input type="text" id="serial_number" name="serial_number" class="form-control"
                   value="{{ old('serial_number', $item->serial_number) }}">
          </div>

          <div class="col-md-6">
            <label class="form-label" for="status">{{ __('الحالة') }}</label>
            <select id="status" name="status" class="form-select" required>
              @foreach ($statuses as $value => $label)
                <option value="{{ $value }}" @selected(old('status', $item->status) === $value)>{{ __($label) }}</option>
              @endforeach
            </select>
          </div>

          <div class="col-md-4">
            <label class="form-label" for="purchase_date">{{ __('تاريخ الشراء') }}</label>
            <input type="date" id="purchase_date" name="purchase_date" class="form-control"
                   value="{{ old('purchase_date', $item->purchase_date?->format('Y-m-d')) }}">
          </div>

          <div class="col-md-4">
            <label class="form-label" for="last_maintenance_date">{{ __('تاريخ آخر صيانة') }}</label>
            <input type="date" id="last_maintenance_date" name="last_maintenance_date" class="form-control"
                   value="{{ old('last_maintenance_date', $item->last_maintenance_date?->format('Y-m-d')) }}">
          </div>

          <div class="col-md-4">
            <label class="form-label" for="next_maintenance_date">{{ __('تاريخ الصيانة القادمة') }}</label>
            <input type="date" id="next_maintenance_date" name="next_maintenance_date" class="form-control"
                   value="{{ old('next_maintenance_date', $item->next_maintenance_date?->format('Y-m-d')) }}">
          </div>

          <div class="col-12">
            <label class="form-label" for="notes">{{ __('ملاحظات') }}</label>
            <textarea id="notes" name="notes" class="form-control" rows="3">{{ old('notes', $item->notes) }}</textarea>
          </div>
        </div>

        <div class="mt-4 d-flex gap-2">
          <button type="submit" class="btn btn-warning">{{ $editing ? __('حفظ التعديلات') : __('إضافة الجهاز') }}</button>
          <a href="{{ route('gym.equipment') }}" class="btn btn-outline-secondary">{{ __('إلغاء') }}</a>
        </div>
      </form>
    </div>
  </div>
@endsection

