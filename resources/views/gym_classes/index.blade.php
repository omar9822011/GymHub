@extends('layouts.app')

@section('title', __('الحصص والجدول'))
@section('heading', __('الحصص والجدول'))

@section('content')
  @if (session('success'))
    <div class="alert alert-success">{{ __(session('success')) }}</div>
  @endif
  @if (session('error'))
    <div class="alert alert-danger">{{ __(session('error')) }}</div>
  @endif

  <div class="card">
    <div class="card-header d-flex flex-wrap gap-2 justify-content-between align-items-center">
      <form method="GET" action="{{ route('gym.classes') }}" class="d-flex gap-2">
        <input type="text" name="q" value="{{ $search }}" class="form-control" placeholder="{{ __('بحث باسم الحصة') }}">
        <button class="btn btn-warning" type="submit"><i class="bi bi-search"></i></button>
        @if ($search !== '')
          <a href="{{ route('gym.classes') }}" class="btn btn-outline-secondary">{{ __('مسح') }}</a>
        @endif
      </form>

      @can('classes.edit')
      <a href="{{ route('gym.classes.create') }}" class="btn btn-warning">
        <i class="bi bi-plus-lg"></i> {{ __('إضافة حصة') }}
      </a>
      @endcan
    </div>

    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead>
            <tr>
              <th>#</th>
              <th>{{ __('الحصة') }}</th>
              <th>{{ __('المدرب') }}</th>
              <th>{{ __('اليوم') }}</th>
              <th>{{ __('الوقت') }}</th>
              <th>{{ __('المسجلون / السعة') }}</th>
              <th>{{ __('الحالة') }}</th>
              <th>{{ __('إجراءات') }}</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($classes as $class)
              <tr>
                <td>{{ $class->id }}</td>
                <td>{{ $class->name }}</td>
                <td>{{ $class->trainer?->name ?: '—' }}</td>
                <td>{{ __($days[$class->day_of_week] ?? $class->day_of_week) }}</td>
                <td>{{ substr($class->start_time, 0, 5) }} - {{ substr($class->end_time, 0, 5) }}</td>
                <td>{{ $class->members_count }} / {{ $class->capacity }}</td>
                <td>
                  <span class="badge {{ $class->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">
                    {{ $class->is_active ? __('فعّالة') : __('موقوفة') }}
                  </span>
                </td>
                <td class="text-nowrap">
                  @can('classes.edit')
                  <a href="{{ route('gym.classes.edit', $class) }}" class="btn btn-sm btn-outline-warning">
                    <i class="bi bi-pencil"></i>
                  </a>
                  @endcan
                  @can('classes.delete')
                  <form method="POST" action="{{ route('gym.classes.destroy', $class) }}" class="d-inline"
                        onsubmit="return confirm({{ Js::from(__('هل تريد حذف هذه الحصة؟')) }});">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                  </form>
                  @endcan
                </td>
              </tr>
            @empty
              <tr><td colspan="8" class="text-center text-secondary py-4">{{ __('لا توجد حصص') }}</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

    @if ($classes->hasPages())
      <div class="card-footer">
        {{ $classes->links('pagination::bootstrap-5') }}
      </div>
    @endif
  </div>
@endsection
