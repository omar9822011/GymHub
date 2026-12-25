@extends('layouts.app')

@section('title', __('المدفوعات'))
@section('heading', __('المدفوعات'))

@section('content')
  @if (session('success'))
    <div class="alert alert-success">{{ __(session('success')) }}</div>
  @endif
  @if (session('error'))
    <div class="alert alert-danger">{{ __(session('error')) }}</div>
  @endif

  <div class="card">
    <div class="card-header d-flex flex-wrap gap-2 justify-content-between align-items-center">
      <form method="GET" action="{{ route('gym.payments') }}" class="d-flex gap-2">
        <input type="text" name="q" value="{{ $search }}" class="form-control" placeholder="{{ __('بحث باسم العضو أو الهاتف') }}">
        <select name="method" class="form-select">
          <option value="">{{ __('كل الطرق') }}</option>
          @foreach ($methods as $value => $label)
            <option value="{{ $value }}" @selected($method === $value)>{{ __($label) }}</option>
          @endforeach
        </select>
        <button class="btn btn-warning" type="submit"><i class="bi bi-search"></i></button>
        @if ($search !== '' || $method !== '')
          <a href="{{ route('gym.payments') }}" class="btn btn-outline-secondary">{{ __('مسح') }}</a>
        @endif
      </form>

      @can('payments.edit')
      <a href="{{ route('gym.payments.create') }}" class="btn btn-warning">
        <i class="bi bi-plus-lg"></i> {{ __('إضافة دفعة') }}
      </a>
      @endcan
    </div>

    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead>
            <tr>
              <th>#</th>
              <th>{{ __('العضو') }}</th>
              <th>{{ __('الباقة') }}</th>
              <th>{{ __('المبلغ') }}</th>
              <th>{{ __('الطريقة') }}</th>
              <th>{{ __('التاريخ') }}</th>
              <th>{{ __('إجراءات') }}</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($payments as $payment)
              <tr>
                <td>{{ $payment->id }}</td>
                <td>{{ $payment->subscription?->member?->full_name ?: '—' }}</td>
                <td>{{ $payment->subscription?->membershipPlan?->name ?: '—' }}</td>
                <td>{{ number_format($payment->amount, 2) }}</td>
                <td>{{ __($methods[$payment->method] ?? $payment->method) }}</td>
                <td>{{ $payment->paid_at?->format('Y-m-d H:i') }}</td>
                <td class="text-nowrap">
                  @can('payments.edit')
                  <a href="{{ route('gym.payments.edit', $payment) }}" class="btn btn-sm btn-outline-warning">
                    <i class="bi bi-pencil"></i>
                  </a>
                  @endcan
                  @can('payments.delete')
                  <form method="POST" action="{{ route('gym.payments.destroy', $payment) }}" class="d-inline"
                        onsubmit="return confirm({{ Js::from(__('هل تريد حذف هذه الدفعة؟')) }});">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                  </form>
                  @endcan
                </td>
              </tr>
            @empty
              <tr><td colspan="7" class="text-center text-secondary py-4">{{ __('لا توجد مدفوعات') }}</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

    @if ($payments->hasPages())
      <div class="card-footer">
        {{ $payments->links('pagination::bootstrap-5') }}
      </div>
    @endif
  </div>
@endsection
