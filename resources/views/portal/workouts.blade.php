@extends('layouts.portal')

@section('title', __('خطط التمارين'))

@section('content')
  <h2 class="page-title">{{ __('خطط التمارين') }}</h2>

  @forelse ($plans as $plan)
    <details class="panel plan-item">
      <summary>
        <span>
          {{ $plan->name }}
          <span class="badge badge-ok ms-2 me-2">{{ __($levelLabels[$plan->level] ?? $plan->level) }}</span>
          @if ($plan->goal)
            <small class="muted fw-normal">{{ $plan->goal }}</small>
          @endif
        </span>
        <i class="bi bi-chevron-down muted"></i>
      </summary>

      <div class="mt-3">
        @if ($plan->description)
          <p class="muted">{{ $plan->description }}</p>
        @endif

        @if ($plan->trainer)
          <p class="mb-3"><i class="bi bi-person-badge text-success"></i> {{ __('المدرب') }}: {{ $plan->trainer->name }}</p>
        @endif

        @if ($plan->exercises->isNotEmpty())
          <div class="table-responsive">
            <table class="table">
              <thead>
                <tr>
                  <th>{{ __('اليوم') }}</th>
                  <th>{{ __('اسم التمرين') }}</th>
                  <th>{{ __('المجموعات') }}</th>
                  <th>{{ __('التكرارات') }}</th>
                  <th>{{ __('ملاحظات') }}</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($plan->exercises as $exercise)
                  <tr>
                    <td>{{ __($dayLabels[$exercise->day] ?? $exercise->day) }}</td>
                    <td>{{ $exercise->name }}</td>
                    <td>{{ $exercise->sets }}</td>
                    <td>{{ $exercise->reps }}</td>
                    <td>{{ $exercise->notes ?: '—' }}</td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        @else
          <p class="muted mb-0">{{ __('لا توجد تمارين في هذه الخطة') }}</p>
        @endif
      </div>
    </details>
  @empty
    <div class="panel text-center muted">{{ __('لا توجد خطط تمارين متاحة حالياً') }}</div>
  @endforelse
@endsection
