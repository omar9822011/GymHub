@extends('layouts.app')

@section('title', __('لوحة التحكم'))
@section('heading', __('لوحة التحكم'))

@section('content')
  <div class="row">
    <div class="col-lg-3 col-6">
      <div class="small-box text-bg-primary">
        <div class="inner">
          <h3>{{ number_format($stats['members']) }}</h3>
          <p>{{ __('الأعضاء النشطون') }}</p>
        </div>
        <i class="bi bi-people small-box-icon"></i>
      </div>
    </div>

    <div class="col-lg-3 col-6">
      <div class="small-box text-bg-success">
        <div class="inner">
          <h3>{{ number_format($stats['attendance_today']) }}</h3>
          <p>{{ __('الحضور اليوم') }}</p>
        </div>
        <i class="bi bi-door-open small-box-icon"></i>
      </div>
    </div>

    <div class="col-lg-3 col-6">
      <div class="small-box small-box-gym">
        <div class="inner">
          <h3>{{ number_format($stats['revenue_month']) }} <small>{{ \App\Models\Setting::currency() }}</small></h3>
          <p>{{ __('إيرادات هذا الشهر') }}</p>
        </div>
        <i class="bi bi-cash-coin small-box-icon"></i>
      </div>
    </div>

    <div class="col-lg-3 col-6">
      <div class="small-box text-bg-warning">
        <div class="inner">
          <h3>{{ number_format($stats['expiring']) }}</h3>
          <p>{{ __('اشتراكات تنتهي خلال 7 أيام') }}</p>
        </div>
        <i class="bi bi-hourglass-split small-box-icon"></i>
      </div>
    </div>
  </div>

  <div class="card">
    <div class="card-header">{{ __('اشتراكات قاربت على الانتهاء') }}</div>
    <div class="card-body p-0">
      <table class="table table-hover mb-0">
        <thead>
          <tr>
            <th>{{ __('الاسم') }}</th>
            <th>{{ __('الباقة') }}</th>
            <th>{{ __('متبقي') }}</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($expiringSoon as $row)
            @php $left = (int) now()->startOfDay()->diffInDays(\Carbon\Carbon::parse($row->ends_at)->startOfDay(), false); @endphp
            <tr>
              <td>{{ $row->name }}</td>
              <td>{{ $row->plan }}</td>
              <td>
                <span class="badge {{ $left <= 2 ? 'text-bg-danger' : 'text-bg-warning' }}">
                  {{ __(':n يوم', ['n' => $left]) }}
                </span>
              </td>
            </tr>
          @empty
            <tr><td colspan="3" class="text-center text-secondary">{{ __('لا توجد اشتراكات تنتهي قريباً') }}</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@include('partials.revenue')
@include('partials.expiring')
@endsection