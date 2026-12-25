@extends('layouts.app')

@section('title', __('المدربون'))
@section('heading', __('المدربون'))

@section('content')
  @if (session('success'))
    <div class="alert alert-success">{{ __(session('success')) }}</div>
  @endif
  @if (session('error'))
    <div class="alert alert-danger">{{ __(session('error')) }}</div>
  @endif

  <div class="card">
    <div class="card-header d-flex flex-wrap gap-2 justify-content-between align-items-center">
      <form method="GET" action="{{ route('gym.trainers') }}" class="d-flex gap-2">
        <input type="text" name="q" value="{{ $search }}" class="form-control" placeholder="{{ __('بحث بالاسم أو الهاتف أو التخصص') }}">
        <button class="btn btn-warning" type="submit"><i class="bi bi-search"></i></button>
        @if ($search !== '')
          <a href="{{ route('gym.trainers') }}" class="btn btn-outline-secondary">{{ __('مسح') }}</a>
        @endif
      </form>

      @can('trainers.edit')
      <a href="{{ route('gym.trainers.create') }}" class="btn btn-warning">
        <i class="bi bi-plus-lg"></i> {{ __('إضافة مدرب') }}
      </a>
      @endcan
    </div>

    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead>
            <tr>
              <th>#</th>
              <th>{{ __('الاسم') }}</th>
              <th>{{ __('الهاتف') }}</th>
              <th>{{ __('التخصص') }}</th>
              <th>{{ __('تاريخ التعيين') }}</th>
              <th>{{ __('عدد الحصص') }}</th>
              <th>{{ __('الحالة') }}</th>
              <th>{{ __('إجراءات') }}</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($trainers as $trainer)
              <tr>
                <td>{{ $trainer->id }}</td>
                <td>{{ $trainer->name }}</td>
                <td>{{ $trainer->phone ?: '—' }}</td>
                <td>{{ $trainer->specialty ?: '—' }}</td>
                <td>{{ $trainer->hire_date?->format('Y-m-d') ?: '—' }}</td>
                <td>{{ $trainer->gym_classes_count }}</td>
                <td>
                  <span class="badge {{ $trainer->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">
                    {{ $trainer->is_active ? __('نشط') : __('غير نشط') }}
                  </span>
                </td>
                <td class="text-nowrap">
                  @can('trainers.edit')
                  <a href="{{ route('gym.trainers.edit', $trainer) }}" class="btn btn-sm btn-outline-warning">
                    <i class="bi bi-pencil"></i>
                  </a>
                  @endcan
                  @can('trainers.delete')
                  <form method="POST" action="{{ route('gym.trainers.destroy', $trainer) }}" class="d-inline"
                        onsubmit="return confirm({{ Js::from(__('هل تريد حذف هذا المدرب؟')) }});">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                  </form>
                  @endcan
                </td>
              </tr>
            @empty
              <tr><td colspan="8" class="text-center text-secondary py-4">{{ __('لا يوجد مدربون') }}</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

    @if ($trainers->hasPages())
      <div class="card-footer">
        {{ $trainers->links('pagination::bootstrap-5') }}
      </div>
    @endif
  </div>
@endsection
