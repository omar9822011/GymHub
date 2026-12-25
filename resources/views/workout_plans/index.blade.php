@extends('layouts.app')

@section('title', __('خطط التمارين'))
@section('heading', __('خطط التمارين'))

@section('content')
  @if (session('success'))
    <div class="alert alert-success">{{ __(session('success')) }}</div>
  @endif
  @if (session('error'))
    <div class="alert alert-danger">{{ __(session('error')) }}</div>
  @endif

  <div class="card">
    <div class="card-header d-flex flex-wrap gap-2 justify-content-between align-items-center">
      <form method="GET" action="{{ route('gym.workouts') }}" class="d-flex gap-2">
        <input type="text" name="q" value="{{ $search }}" class="form-control" placeholder="{{ __('بحث باسم الخطة أو الهدف') }}">
        <button class="btn btn-warning" type="submit"><i class="bi bi-search"></i></button>
        @if ($search !== '')
          <a href="{{ route('gym.workouts') }}" class="btn btn-outline-secondary">{{ __('مسح') }}</a>
        @endif
      </form>

      @can('workouts.edit')
      <a href="{{ route('gym.workouts.create') }}" class="btn btn-warning">
        <i class="bi bi-plus-lg"></i> {{ __('إضافة خطة') }}
      </a>
      @endcan
    </div>

    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead>
            <tr>
              <th>#</th>
              <th>{{ __('الخطة') }}</th>
              <th>{{ __('المستوى') }}</th>
              <th>{{ __('الهدف') }}</th>
              <th>{{ __('المدرب') }}</th>
              <th>{{ __('عدد التمارين') }}</th>
              <th>{{ __('الحالة') }}</th>
              <th>{{ __('إجراءات') }}</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($plans as $plan)
              <tr>
                <td>{{ $plan->id }}</td>
                <td>{{ $plan->name }}</td>
                <td>{{ __($levels[$plan->level] ?? $plan->level) }}</td>
                <td>{{ $plan->goal ?: '—' }}</td>
                <td>{{ $plan->trainer?->name ?: '—' }}</td>
                <td>{{ $plan->exercises_count }}</td>
                <td>
                  <span class="badge {{ $plan->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">
                    {{ $plan->is_active ? __('فعّالة') : __('موقوفة') }}
                  </span>
                </td>
                <td class="text-nowrap">
                  @can('workouts.edit')
                  <a href="{{ route('gym.workouts.edit', $plan) }}" class="btn btn-sm btn-outline-warning">
                    <i class="bi bi-pencil"></i>
                  </a>
                  @endcan
                  @can('workouts.delete')
                  <form method="POST" action="{{ route('gym.workouts.destroy', $plan) }}" class="d-inline"
                        onsubmit="return confirm({{ Js::from(__('هل تريد حذف هذه الخطة؟')) }});">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                  </form>
                  @endcan
                </td>
              </tr>
            @empty
              <tr><td colspan="8" class="text-center text-secondary py-4">{{ __('لا توجد خطط') }}</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

    @if ($plans->hasPages())
      <div class="card-footer">
        {{ $plans->links('pagination::bootstrap-5') }}
      </div>
    @endif
  </div>
@endsection
