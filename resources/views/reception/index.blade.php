@extends('layouts.app')

@section('title', __('الاستقبال'))
@section('heading', __('الاستقبال'))

@section('content')
  @if (session('success'))
    <div class="alert alert-success">{{ __(session('success')) }}</div>
  @endif
  @if (session('error'))
    <div class="alert alert-danger">{{ __(session('error')) }}</div>
  @endif

  <div class="card">
    <div class="card-body">
      <form method="GET" action="{{ route('gym.reception') }}" class="d-flex gap-2">
        <input type="search" name="q" value="{{ $search }}" class="form-control form-control-lg"
               placeholder="{{ __('بحث بالاسم أو الهاتف') }}" aria-label="{{ __('بحث بالاسم أو الهاتف') }}" autofocus>
        <button type="submit" class="btn btn-warning px-4">{{ __('بحث') }}</button>
      </form>
    </div>

    @if ($search !== '')
      <div class="table-responsive">
        <table class="table table-hover align-middle">
          <tbody>
            @forelse ($members as $member)
              <tr>
                <td>{{ $member->full_name }}</td>
                <td>{{ $member->phone }}</td>
                <td class="text-end">
                  @if (in_array($member->id, $insideIds))
                    <span class="badge text-bg-success">{{ __('داخل النادي') }}</span>
                  @elseif (in_array($member->id, $activeIds))
                    <form method="POST" action="{{ route('gym.reception.checkin', $member) }}" class="d-inline">
                      @csrf
                      <button type="submit" class="btn btn-warning">{{ __('تسجيل دخول') }}</button>
                    </form>
                  @else
                    <span class="badge text-bg-danger">{{ __('لا يوجد اشتراك فعّال') }}</span>
                  @endif
                </td>
              </tr>
            @empty
              <tr><td class="text-center text-secondary">{{ __('لا يوجد أعضاء') }}</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    @endif
  </div>

  <div class="card">
    <div class="card-header d-flex justify-content-between">
      <span>{{ __('زيارات اليوم') }}</span>
      <span class="badge text-bg-success">{{ __('داخل النادي') }}: {{ $visits->whereNull('check_out_at')->count() }}</span>
    </div>
    <div class="table-responsive">
      <table class="table table-hover align-middle">
        <thead>
          <tr>
            <th>{{ __('الاسم') }}</th>
            <th>{{ __('وقت الدخول') }}</th>
            <th>{{ __('وقت الخروج') }}</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($visits as $visit)
            <tr>
              <td>{{ $visit->member?->full_name ?? '—' }}</td>
              <td>{{ $visit->check_in_at->format('H:i') }}</td>
              <td>
                @if ($visit->check_out_at)
                  {{ $visit->check_out_at->format('H:i') }}
                @else
                  <form method="POST" action="{{ route('gym.reception.checkout', $visit) }}">
                    @csrf
                    @method('PUT')
                    <button type="submit" class="btn btn-sm btn-outline-secondary">{{ __('تسجيل خروج') }}</button>
                  </form>
                @endif
              </td>
            </tr>
          @empty
            <tr><td colspan="3" class="text-center text-secondary">{{ __('لا توجد زيارات اليوم') }}</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection
