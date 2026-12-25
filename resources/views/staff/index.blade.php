@extends('layouts.app')

@section('title', __('الموظفون'))
@section('heading', __('الموظفون'))

@section('content')
  @if (session('success'))
    <div class="alert alert-success">{{ __(session('success')) }}</div>
  @endif
  @if (session('error'))
    <div class="alert alert-danger">{{ __(session('error')) }}</div>
  @endif

  @php
    $roleLabels = ['super_admin' => 'سوبر أدمن', 'admin' => 'سوبر أدمن', 'sub_admin' => 'ساب أدمن'];
    $roleClasses = ['super_admin' => 'text-bg-success', 'admin' => 'text-bg-success', 'sub_admin' => 'text-bg-warning'];
  @endphp

  <div class="card">
    <div class="card-header d-flex flex-wrap gap-2 justify-content-between align-items-center">
      <form method="GET" action="{{ route('gym.staff') }}" class="d-flex gap-2">
        <input type="text" name="q" value="{{ $search }}" class="form-control" placeholder="{{ __('بحث بالاسم أو البريد') }}">
        <button class="btn btn-warning" type="submit"><i class="bi bi-search"></i></button>
        @if ($search !== '')
          <a href="{{ route('gym.staff') }}" class="btn btn-outline-secondary">{{ __('مسح') }}</a>
        @endif
      </form>

      <a href="{{ route('gym.staff.create') }}" class="btn btn-warning">
        <i class="bi bi-plus-lg"></i> {{ __('إضافة موظف') }}
      </a>
    </div>

    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead>
            <tr>
              <th>#</th>
              <th>{{ __('الاسم') }}</th>
              <th>{{ __('البريد') }}</th>
              <th>{{ __('الصلاحية') }}</th>
              <th>{{ __('تاريخ الإنشاء') }}</th>
              <th>{{ __('إجراءات') }}</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($staff as $user)
              <tr>
                <td>{{ $user->id }}</td>
                <td>
                  {{ $user->name }}
                  @if ($user->id === auth()->id())
                    <span class="badge text-bg-secondary ms-1">{{ __('أنت') }}</span>
                  @endif
                </td>
                <td>{{ $user->email }}</td>
                <td>
                  <span class="badge {{ $roleClasses[$user->role] ?? 'text-bg-secondary' }}">
                    {{ __($roleLabels[$user->role] ?? $user->role) }}
                  </span>
                </td>
                <td>{{ $user->created_at?->format('Y-m-d') }}</td>
                <td class="text-nowrap">
                  <a href="{{ route('gym.staff.edit', $user) }}" class="btn btn-sm btn-outline-warning">
                    <i class="bi bi-pencil"></i>
                  </a>
                  @if ($user->id !== auth()->id())
                    <form method="POST" action="{{ route('gym.staff.destroy', $user) }}" class="d-inline"
                          onsubmit="return confirm({{ Js::from(__('هل تريد حذف هذا الموظف؟')) }});">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                    </form>
                  @endif
                </td>
              </tr>
            @empty
              <tr><td colspan="6" class="text-center text-secondary py-4">{{ __('لا يوجد موظفون') }}</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

    @if ($staff->hasPages())
      <div class="card-footer">
        {{ $staff->links('pagination::bootstrap-5') }}
      </div>
    @endif
  </div>
@endsection
