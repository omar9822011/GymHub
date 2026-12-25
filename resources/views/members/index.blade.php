@extends('layouts.app')

@section('title', __('الأعضاء'))
@section('heading', __('الأعضاء'))

@section('content')
  @if (session('success'))
    <div class="alert alert-success">{{ __(session('success')) }}</div>
  @endif
  @if (session('error'))
    <div class="alert alert-danger">{{ __(session('error')) }}</div>
  @endif

  @include('members._excel')

  <div class="card">
    <div class="card-header d-flex flex-wrap gap-2 justify-content-between align-items-center">
      <form method="GET" action="{{ route('gym.members') }}" class="d-flex gap-2">
        <input type="text" name="q" value="{{ $search }}" class="form-control" placeholder="{{ __('بحث بالاسم أو الهاتف') }}">
        <button class="btn btn-warning" type="submit"><i class="bi bi-search"></i></button>
        @if ($search !== '')
          <a href="{{ route('gym.members') }}" class="btn btn-outline-secondary">{{ __('مسح') }}</a>
        @endif
      </form>

      @can('members.edit')
      <a href="{{ route('gym.members.create') }}" class="btn btn-warning">
        <i class="bi bi-plus-lg"></i> {{ __('إضافة عضو') }}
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
              <th>{{ __('البريد') }}</th>
              <th>{{ __('تاريخ الانضمام') }}</th>
              <th>{{ __('الحالة') }}</th>
              <th>{{ __('إجراءات') }}</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($members as $member)
              <tr>
                <td>{{ $member->id }}</td>
                <td>
                  {{ $member->full_name }}
                  @if ($member->user_id)
                    <i class="bi bi-person-check-fill text-success ms-1" title="{{ __('حساب الدخول مفعّل') }}"></i>
                  @endif
                </td>
                <td>{{ $member->phone }}</td>
                <td>{{ $member->email ?: '—' }}</td>
                <td>{{ $member->created_at?->format('Y-m-d') }}</td>
                <td>
                  <span class="badge {{ $member->status === 'active' ? 'text-bg-success' : 'text-bg-secondary' }}">
                    {{ $member->status === 'active' ? __('نشط') : __('غير نشط') }}
                  </span>
                </td>
                <td class="text-nowrap">
                  <a href="{{ route('gym.members.pdf', $member) }}" target="_blank" class="btn btn-sm btn-outline-secondary" title="{{ __('عرض PDF') }}">
                    <i class="bi bi-file-earmark-pdf"></i>
                  </a>
                  <a href="{{ route('gym.members.pdf', [$member, 'download' => 1]) }}" class="btn btn-sm btn-outline-secondary" title="{{ __('تنزيل PDF') }}">
                    <i class="bi bi-download"></i>
                  </a>
                  @can('members.edit')
                  <a href="{{ route('gym.members.edit', $member) }}" class="btn btn-sm btn-outline-warning">
                    <i class="bi bi-pencil"></i>
                  </a>
                  @endcan
                  @can('members.delete')
                  <form method="POST" action="{{ route('gym.members.destroy', $member) }}" class="d-inline"
                        onsubmit="return confirm({{ Js::from(__('هل تريد حذف هذا العضو؟')) }});">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                  </form>
                  @endcan
                </td>
              </tr>
            @empty
              <tr><td colspan="7" class="text-center text-secondary py-4">{{ __('لا يوجد أعضاء') }}</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

    @if ($members->hasPages())
      <div class="card-footer">
        {{ $members->links('pagination::bootstrap-5') }}
      </div>
    @endif
  </div>
@endsection
