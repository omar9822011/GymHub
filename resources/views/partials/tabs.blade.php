<nav class="gh-tabs">
  @foreach ([['gym.dashboard', 'الرئيسية', 'bi-house-door', 'dashboard.view'], ['gym.reception', 'الاستقبال', 'bi-door-open', 'members.view'], ['gym.members', 'الأعضاء', 'bi-people', 'members.view'], ['gym.subscriptions', 'الاشتراكات', 'bi-card-checklist', 'subscriptions.view']] as [$route, $label, $icon, $perm])
    @can($perm)
      <a href="{{ route($route) }}" class="{{ request()->routeIs($route . '*') ? 'on' : '' }}"><i class="bi {{ $icon }}"></i>{{ __($label) }}</a>
    @endcan
  @endforeach
  <a href="#" data-lte-toggle="sidebar" role="button"><i class="bi bi-grid"></i>{{ __('المزيد') }}</a>
</nav>
