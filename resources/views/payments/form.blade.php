@extends('layouts.app')

@php $editing = $payment->exists; @endphp

@section('title', $editing ? __('تعديل دفعة') : __('إضافة دفعة'))
@section('heading', $editing ? __('تعديل الدفعة') : __('إضافة دفعة جديدة'))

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
      <form method="POST" action="{{ $editing ? route('gym.payments.update', $payment) : route('gym.payments.store') }}">
        @csrf
        @if ($editing)
          @method('PUT')
        @endif

        <div class="row g-3">
          <div class="col-12">
            <label class="form-label" for="subscription_id">{{ __('الاشتراك') }}</label>
            <select id="subscription_id" name="subscription_id" class="form-select" required>
              <option value="">{{ __('— اختر الاشتراك —') }}</option>
              @foreach ($subscriptions as $subscription)
                <option value="{{ $subscription->id }}"
                  @selected((string) old('subscription_id', $payment->subscription_id) === (string) $subscription->id)>
                  #{{ $subscription->id }} - {{ $subscription->member?->full_name ?: '—' }}
                  - {{ $subscription->membershipPlan?->name ?: '—' }}
                </option>
              @endforeach
            </select>
          </div>

          <div class="col-md-4">
            <label class="form-label" for="amount">{{ __('المبلغ') }}</label>
            <input type="number" id="amount" name="amount" class="form-control" min="0.01" step="0.01"
                   value="{{ old('amount', $payment->amount) }}" required>
          </div>

          <div class="col-md-4">
            <label class="form-label" for="method">{{ __('طريقة الدفع') }}</label>
            <select id="method" name="method" class="form-select" required>
              @foreach ($methods as $value => $label)
                <option value="{{ $value }}" @selected(old('method', $payment->method) === $value)>{{ __($label) }}</option>
              @endforeach
            </select>
          </div>

          <div class="col-md-4">
            <label class="form-label" for="paid_at">{{ __('تاريخ الدفع') }}</label>
            <input type="datetime-local" id="paid_at" name="paid_at" class="form-control"
                   value="{{ old('paid_at', $payment->paid_at?->format('Y-m-d\TH:i')) }}" required>
          </div>

          <div class="col-12">
            <label class="form-label" for="notes">{{ __('ملاحظات') }}</label>
            <textarea id="notes" name="notes" class="form-control" rows="3">{{ old('notes', $payment->notes) }}</textarea>
          </div>
        </div>

        <div class="mt-4 d-flex gap-2">
          <button type="submit" class="btn btn-warning">{{ $editing ? __('حفظ التعديلات') : __('إضافة الدفعة') }}</button>
          <a href="{{ route('gym.payments') }}" class="btn btn-outline-secondary">{{ __('إلغاء') }}</a>
        </div>
      </form>
    </div>
  </div>
@endsection
