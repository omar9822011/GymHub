@extends('layouts.portal')

@section('title', __('الحصص'))

@section('content')
  <h2 class="page-title">{{ __('جدول الحصص') }}</h2>

  @unless ($hasActive)
    <div class="alert alert-warning">{{ __('اشتراكك غير فعّال، لا يمكنك حجز الحصص') }}</div>
  @endunless

  @php $any = false; @endphp

  @foreach ($days as $key)
    @if ($grouped->has($key))
      @php $any = true; @endphp
      <div class="panel">
        <div class="panel-title">{{ __($dayLabels[$key]) }}</div>

        @foreach ($grouped[$key] as $class)
          @php
            $booked = in_array($class->id, $bookedIds, true);
            $spots = max(0, $class->capacity - $class->members_count);
          @endphp
          <div class="list-row">
            <div>
              <div class="fw-bold">{{ $class->name }}</div>
              <small class="muted">
                {{ \Carbon\Carbon::parse($class->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($class->end_time)->format('H:i') }}
                @if ($class->trainer)
                  · {{ __('المدرب') }}: {{ $class->trainer->name }}
                @endif
              </small>
            </div>

            <div class="d-flex align-items-center gap-3">
              <small class="muted d-none d-sm-inline">{{ $spots }} {{ __('مكان متاح') }}</small>

              @if ($booked)
                <form method="POST" action="{{ route('portal.classes.cancel', $class) }}" class="m-0">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-sm btn-outline-danger">{{ __('إلغاء الحجز') }}</button>
                </form>
              @elseif ($spots === 0)
                <button type="button" class="btn btn-sm btn-line" disabled>{{ __('مكتملة') }}</button>
              @else
                <form method="POST" action="{{ route('portal.classes.book', $class) }}" class="m-0">
                  @csrf
                  <button type="submit" class="btn btn-sm btn-gym" @disabled(! $hasActive)>{{ __('احجز') }}</button>
                </form>
              @endif
            </div>
          </div>
        @endforeach
      </div>
    @endif
  @endforeach

  @unless ($any)
    <div class="panel text-center muted">{{ __('لا توجد حصص متاحة حالياً') }}</div>
  @endunless
@endsection
