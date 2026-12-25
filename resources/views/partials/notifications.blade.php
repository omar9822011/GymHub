@php $unread = auth()->user()->unreadNotifications; @endphp
<li class="nav-item dropdown">
  <a class="nav-link" href="#" data-bs-toggle="dropdown" aria-label="{{ __('الإشعارات') }}">
    <i class="bi bi-bell-fill"></i>
    @if ($unread->count())
      <span class="navbar-badge badge text-bg-danger">{{ $unread->count() }}</span>
    @endif
  </a>
  <div class="dropdown-menu dropdown-menu-end p-2" style="min-width: 280px;">
    @forelse ($unread->take(5) as $note)
      <div class="dropdown-item-text small">
        {{ __('تم استيراد :count سجل، ورُفض :failed', ['count' => $note->data['count'] ?? 0, 'failed' => $note->data['failed'] ?? 0]) }}
        <div class="text-secondary">{{ $note->created_at->diffForHumans() }}</div>
      </div>
    @empty
      <div class="dropdown-item-text small text-secondary">{{ __('لا توجد إشعارات') }}</div>
    @endforelse
    @if ($unread->count())
      <form method="POST" action="{{ route('gym.notifications.read') }}">
        @csrf
        <button type="submit" class="dropdown-item text-center">{{ __('تعليم الكل كمقروء') }}</button>
      </form>
    @endif
  </div>
</li>
