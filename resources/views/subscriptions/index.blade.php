@extends('layouts.app')

@section('title', __('الاشتراكات'))
@section('heading', __('الاشتراكات'))

@section('content')
  @if (session('success'))
    <div class="alert alert-success">{{ __(session('success')) }}</div>
  @endif
  @if (session('error'))
    <div class="alert alert-danger">{{ __(session('error')) }}</div>
  @endif

  @php
    $statusLabels = ['active' => 'نشط', 'expired' => 'منتهي', 'cancelled' => 'ملغي'];
    $statusClasses = ['active' => 'text-bg-success', 'expired' => 'text-bg-warning', 'cancelled' => 'text-bg-danger'];
  @endphp

  <div class="card">
    <div class="card-header d-flex flex-wrap gap-2 justify-content-between align-items-center">
      <form method="GET" action="{{ route('gym.subscriptions') }}" class="d-flex flex-wrap gap-2">
        <input type="text" name="q" value="{{ $search }}" class="form-control w-auto" placeholder="{{ __('بحث باسم العضو أو الهاتف') }}">

        <select name="status" class="form-select w-auto">
          <option value="">{{ __('كل الحالات') }}</option>
          @foreach ($statusLabels as $value => $label)
            <option value="{{ $value }}" @selected($status === $value)>{{ __($label) }}</option>
          @endforeach
        </select>

        <button class="btn btn-warning" type="submit"><i class="bi bi-search"></i></button>

        @if ($search !== '' || $status !== '')
          <a href="{{ route('gym.subscriptions') }}" class="btn btn-outline-secondary">{{ __('مسح') }}</a>
        @endif
      </form>

      @can('subscriptions.edit')
      <a href="{{ route('gym.subscriptions.create') }}" class="btn btn-warning">
        <i class="bi bi-plus-lg"></i> {{ __('إضافة اشتراك') }}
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
              <th>{{ __('البداية') }}</th>
              <th>{{ __('الانتهاء') }}</th>
              <th>{{ __('السعر') }}</th>
              <th>{{ __('الحالة') }}</th>
              <th>{{ __('إجراءات') }}</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($subscriptions as $subscription)
              <tr>
                <td>{{ $subscription->id }}</td>
                <td>{{ $subscription->member?->full_name ?? '—' }}</td>
                <td>{{ $subscription->membershipPlan?->name ?? '—' }}</td>
                <td>{{ $subscription->start_date?->format('Y-m-d') }}</td>
                <td>{{ $subscription->end_date?->format('Y-m-d') }}</td>
                <td>{{ number_format($subscription->price, 2) }} <small>{{ \App\Models\Setting::currency() }}</small></td>
                <td>
                  <span class="badge {{ $statusClasses[$subscription->status] ?? 'text-bg-secondary' }}">
                    {{ __($statusLabels[$subscription->status] ?? $subscription->status) }}
                  </span>
                </td>
                <td class="text-nowrap">
                  @can('subscriptions.edit')
                  <a href="{{ route('gym.subscriptions.edit', $subscription) }}" class="btn btn-sm btn-outline-warning">
                    <i class="bi bi-pencil"></i>
                  </a>
                  @endcan
                  @can('subscriptions.edit')
                  @if ($subscription->status !== 'cancelled' && ! $subscription->member?->subscriptions()->where('status', '!=', 'cancelled')->whereDate('end_date', '>', $subscription->end_date)->exists())
                  <form method="POST" action="{{ route('gym.subscriptions.renew', $subscription) }}" class="d-inline"
                        data-type="renew" data-confirm="{{ __('هل تريد تجديد هذا الاشتراك؟') }}">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-secondary" title="{{ __('تجديد') }}"><i class="bi bi-arrow-repeat"></i></button>
                  </form>
                  @endif
                  @endcan
                  @can('subscriptions.delete')
                  <form method="POST" action="{{ route('gym.subscriptions.destroy', $subscription) }}" class="d-inline"
                        data-confirm="{{ __('هل تريد حذف هذا الاشتراك؟') }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                  </form>
                  @endcan
                </td>
              </tr>
            @empty
              <tr><td colspan="8" class="text-center text-secondary py-4">{{ __('لا توجد اشتراكات') }}</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

    @if ($subscriptions->hasPages())
      <div class="card-footer">
        {{ $subscriptions->links('pagination::bootstrap-5') }}
      </div>
    @endif
  </div>
@endsection
