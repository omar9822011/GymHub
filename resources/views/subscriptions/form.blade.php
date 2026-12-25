@extends('layouts.app')

@php $editing = $subscription->exists; @endphp

@section('title', $editing ? __('تعديل اشتراك') : __('إضافة اشتراك'))
@section('heading', $editing ? __('تعديل الاشتراك') : __('إضافة اشتراك جديد'))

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
      <form method="POST" action="{{ $editing ? route('gym.subscriptions.update', $subscription) : route('gym.subscriptions.store') }}">
        @csrf
        @if ($editing)
          @method('PUT')
        @endif

        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label" for="member_id">{{ __('العضو') }}</label>
            <select id="member_id" name="member_id" class="form-select" required>
              <option value="">{{ __('— اختر العضو —') }}</option>
              @foreach ($members as $member)
                <option value="{{ $member->id }}" @selected((int) old('member_id', $subscription->member_id) === $member->id)>
                  {{ $member->full_name }} — {{ $member->phone }}
                </option>
              @endforeach
            </select>
          </div>

          <div class="col-md-6">
            <label class="form-label" for="membership_plan_id">{{ __('الباقة') }}</label>
            <select id="membership_plan_id" name="membership_plan_id" class="form-select" required>
              <option value="">{{ __('— اختر الباقة —') }}</option>
              @foreach ($plans as $plan)
                <option value="{{ $plan->id }}" @selected((int) old('membership_plan_id', $subscription->membership_plan_id) === $plan->id)>
                  {{ $plan->name }} — {{ $plan->duration_in_days }} {{ __('يوم') }} — {{ number_format($plan->price, 2) }}
                </option>
              @endforeach
            </select>
          </div>

          <div class="col-md-4">
            <label class="form-label" for="start_date">{{ __('تاريخ البداية') }}</label>
            <input type="date" id="start_date" name="start_date" class="form-control"
                   value="{{ old('start_date', $subscription->start_date?->format('Y-m-d')) }}" required>
          </div>

          <div class="col-md-4">
            <label class="form-label" for="end_date">{{ __('تاريخ الانتهاء') }}</label>
            <input type="date" id="end_date" name="end_date" class="form-control"
                   value="{{ old('end_date', $subscription->end_date?->format('Y-m-d')) }}">
            <div class="form-text">{{ __('اتركه فارغاً ليُحسب تلقائياً من مدة الباقة') }}</div>
          </div>

          <div class="col-md-4">
            <label class="form-label" for="price">{{ __('السعر') }}</label>
            <input type="number" step="0.01" min="0" id="price" name="price" class="form-control"
                   value="{{ old('price', $subscription->price) }}">
            <div class="form-text">{{ __('اتركه فارغاً ليُؤخذ سعر الباقة') }}</div>
          </div>

          <div class="col-md-4">
            <label class="form-label" for="status">{{ __('الحالة') }}</label>
            <select id="status" name="status" class="form-select" required>
              <option value="active" @selected(old('status', $subscription->status) === 'active')>{{ __('نشط') }}</option>
              <option value="expired" @selected(old('status', $subscription->status) === 'expired')>{{ __('منتهي') }}</option>
              <option value="cancelled" @selected(old('status', $subscription->status) === 'cancelled')>{{ __('ملغي') }}</option>
            </select>
          </div>
        </div>

        <div class="mt-4 d-flex gap-2">
          <button type="submit" class="btn btn-warning">{{ $editing ? __('حفظ التعديلات') : __('إضافة الاشتراك') }}</button>
          <a href="{{ route('gym.subscriptions') }}" class="btn btn-outline-secondary">{{ __('إلغاء') }}</a>
        </div>
      </form>
    </div>
  </div>
@endsection
