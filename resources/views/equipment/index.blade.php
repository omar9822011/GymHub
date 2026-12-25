@extends('layouts.app')

@section('title', __('الأجهزة والصيانة'))
@section('heading', __('الأجهزة والصيانة'))

@section('content')
  @if (session('success'))
    <div class="alert alert-success">{{ __(session('success')) }}</div>
  @endif
  @if (session('error'))
    <div class="alert alert-danger">{{ __(session('error')) }}</div>
  @endif

  <div class="card">
    <div class="card-header d-flex flex-wrap gap-2 justify-content-between align-items-center">
      <form method="GET" action="{{ route('gym.equipment') }}" class="d-flex gap-2">
        <input type="text" name="q" value="{{ $search }}" class="form-control" placeholder="{{ __('بحث بالاسم أو النوع أو الرقم التسلسلي') }}">
        <select name="status" class="form-select">
          <option value="">{{ __('كل الحالات') }}</option>
          @foreach ($statuses as $value => $label)
            <option value="{{ $value }}" @selected($status === $value)>{{ __($label) }}</option>
          @endforeach
        </select>
        <button class="btn btn-warning" type="submit"><i class="bi bi-search"></i></button>
        @if ($search !== '' || $status !== '')
          <a href="{{ route('gym.equipment') }}" class="btn btn-outline-secondary">{{ __('مسح') }}</a>
        @endif
      </form>

      @can('equipment.edit')
      <a href="{{ route('gym.equipment.create') }}" class="btn btn-warning">
        <i class="bi bi-plus-lg"></i> {{ __('إضافة جهاز') }}
      </a>
      @endcan
    </div>

    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead>
            <tr>
              <th>#</th>
              <th>{{ __('الجهاز') }}</th>
              <th>{{ __('النوع') }}</th>
              <th>{{ __('الرقم التسلسلي') }}</th>
              <th>{{ __('آخر صيانة') }}</th>
              <th>{{ __('الصيانة القادمة') }}</th>
              <th>{{ __('الحالة') }}</th>
              <th>{{ __('إجراءات') }}</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($items as $item)
              @php
                $badge = match ($item->status) {
                    'working'     => 'text-bg-success',
                    'maintenance' => 'text-bg-warning',
                    default       => 'text-bg-danger',
                };
                $overdue = $item->next_maintenance_date && $item->next_maintenance_date->isPast();
              @endphp
              <tr>
                <td>{{ $item->id }}</td>
                <td>{{ $item->name }}</td>
                <td>{{ $item->type ?: '—' }}</td>
                <td>{{ $item->serial_number ?: '—' }}</td>
                <td>{{ $item->last_maintenance_date?->format('Y-m-d') ?: '—' }}</td>
                <td class="{{ $overdue ? 'text-danger' : '' }}">
                  {{ $item->next_maintenance_date?->format('Y-m-d') ?: '—' }}
                </td>
                <td><span class="badge {{ $badge }}">{{ __($statuses[$item->status] ?? $item->status) }}</span></td>
                <td class="text-nowrap">
                  @can('equipment.edit')
                  <a href="{{ route('gym.equipment.edit', $item) }}" class="btn btn-sm btn-outline-warning">
                    <i class="bi bi-pencil"></i>
                  </a>
                  @endcan
                  @can('equipment.delete')
                  <form method="POST" action="{{ route('gym.equipment.destroy', $item) }}" class="d-inline"
                        onsubmit="return confirm({{ Js::from(__('هل تريد حذف هذا الجهاز؟')) }});">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                  </form>
                  @endcan
                </td>
              </tr>
            @empty
              <tr><td colspan="8" class="text-center text-secondary py-4">{{ __('لا توجد أجهزة') }}</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

    @if ($items->hasPages())
      <div class="card-footer">
        {{ $items->links('pagination::bootstrap-5') }}
      </div>
    @endif
  </div>
@endsection
