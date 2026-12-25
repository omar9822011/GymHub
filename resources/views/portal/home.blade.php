@extends('layouts.portal')

@section('title', __('الرئيسية'))

@section('content')
  <h2 class="page-title">{{ __('أهلاً') }} {{ $member->first_name }}</h2>

  <div class="row g-4">
    <div class="col-lg-8">
      <div class="panel sub-card">
        @if ($subscription)
          <div class="d-flex justify-content-between align-items-start">
            <div>
              <div class="muted">{{ __('اشتراكك الحالي') }}</div>
              <h3 class="m-0 fw-bold">{{ $subscription->membershipPlan?->name ?? '—' }}</h3>
            </div>
            <span class="badge badge-ok">{{ __('نشط') }}</span>
          </div>

          <div class="my-4">
            <span class="big">{{ $daysLeft }}</span>
            <span class="fw-bold ms-1 me-1">{{ __('يوم متبقي') }}</span>
          </div>

          <div class="progress" role="progressbar" aria-valuenow="{{ $progress }}" aria-valuemin="0" aria-valuemax="100">
            
          </div>

          <div class="d-flex justify-content-between mt-3 muted">
            <span>{{ __('تاريخ البداية') }}: {{ $subscription->start_date->format('Y-m-d') }}</span>
            <span>{{ __('تاريخ الانتهاء') }}: {{ $subscription->end_date->format('Y-m-d') }}</span>
          </div>
        @else
          <div class="text-center py-4">
            <i class="bi bi-exclamation-circle" style="font-size: 2.5rem; color: #d97706;"></i>
            <h5 class="mt-3">{{ __('ما عندك اشتراك فعّال حالياً') }}</h5>
            <p class="muted mb-0">{{ __('تواصل مع الإدارة لتجديد اشتراكك.') }}</p>
          </div>
        @endif
      </div>

      <div class="row g-4">
        <div class="col-4">
          <div class="panel stat mb-0">
            <div class="num">{{ $visits }}</div>
            <div class="muted">{{ __('إجمالي الزيارات') }}</div>
          </div>
        </div>
        <div class="col-4">
          <div class="panel stat mb-0">
            <div class="num">{{ $monthVisits }}</div>
            <div class="muted">{{ __('زيارات هذا الشهر') }}</div>
          </div>
        </div>
        <div class="col-4">
          <div class="panel stat mb-0">
            <div class="num">{{ $myClasses->count() }}</div>
            <div class="muted">{{ __('حصصي المحجوزة') }}</div>
          </div>
        </div>
      </div>

      <div class="panel mt-4">
        <div class="panel-title">{{ __('آخر زياراتي') }}</div>
        @forelse ($recentVisits as $visit)
          <div class="list-row">
            <span><i class="bi bi-box-arrow-in-right text-success"></i> {{ $visit->check_in_at->format('Y-m-d H:i') }}</span>
            <span class="muted">
              @if ($visit->check_out_at)
                <i class="bi bi-box-arrow-right"></i> {{ $visit->check_out_at->format('H:i') }}
              @endif
            </span>
          </div>
        @empty
          <p class="muted mb-0">{{ __('لا توجد زيارات بعد') }}</p>
        @endforelse
      </div>
    </div>

    <div class="col-lg-4">
      <div class="panel">
        <div class="panel-title">{{ __('حصصي المحجوزة') }}</div>
        @forelse ($myClasses as $class)
          <div class="list-row">
            <div>
              <div class="fw-bold">{{ $class->name }}</div>
              <small class="muted">{{ __($dayLabels[$class->day_of_week] ?? $class->day_of_week) }}</small>
            </div>
            <span class="muted">{{ \Carbon\Carbon::parse($class->start_time)->format('H:i') }}</span>
          </div>
        @empty
          <p class="muted">{{ __('ما حجزت أي حصة بعد') }}</p>
        @endforelse
        <a href="{{ route('portal.classes') }}" class="btn btn-gym w-100 mt-3">{{ __('احجز حصة') }}</a>
      </div>
    </div>
  </div>
@endsection
