@extends('layouts.portal')

@section('title', __('مدفوعاتي'))

@section('content')
  <h2 class="page-title">{{ __('مدفوعاتي') }}</h2>

  <div class="panel stat">
    <div class="muted">{{ __('إجمالي المدفوع') }}</div>
    <div class="num">{{ number_format($total, 2) }} <small>{{ \App\Models\Setting::currency() }}</small></div>
  </div>

  <div class="panel p-0 overflow-hidden">
    <div class="table-responsive">
      <table class="table">
        <thead>
          <tr>
            <th>{{ __('التاريخ') }}</th>
            <th>{{ __('الباقة') }}</th>
            <th>{{ __('المبلغ') }}</th>
            <th>{{ __('الطريقة') }}</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($payments as $payment)
            <tr>
              <td>{{ $payment->paid_at?->format('Y-m-d') }}</td>
              <td>{{ $payment->subscription?->membershipPlan?->name ?? '—' }}</td>
              <td>{{ number_format($payment->amount, 2) }} <small>{{ \App\Models\Setting::currency() }}</small></td>
              <td>{{ __($methodLabels[$payment->method] ?? $payment->method) }}</td>
            </tr>
          @empty
            <tr><td colspan="4" class="text-center muted py-4">{{ __('لا توجد مدفوعات بعد') }}</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection
