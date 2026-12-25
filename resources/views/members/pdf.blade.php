<style>
  h1 { color: #15803d; }
  table { width: 100%; border-collapse: collapse; }
  th, td { border: 1px solid #cccccc; padding: 8px; }
  th { background: #ecfdf3; }
</style>

<h1>Gym Hub</h1>
<h2>{{ __('ملف العضو') }}: {{ $member->full_name }}</h2>

<h3>{{ __('البيانات الشخصية') }}</h3>
<table>
  <tr><th>#</th><td>{{ $member->id }}</td></tr>
  <tr><th>{{ __('الهاتف') }}</th><td>{{ $member->phone }}</td></tr>
  <tr><th>{{ __('البريد الإلكتروني') }}</th><td>{{ $member->email ?: '—' }}</td></tr>
  <tr><th>{{ __('الجنس') }}</th><td>{{ $member->gender ? __($member->gender === 'male' ? 'ذكر' : 'أنثى') : '—' }}</td></tr>
  <tr><th>{{ __('تاريخ الميلاد') }}</th><td>{{ $member->birth_date?->format('Y-m-d') ?? '—' }}</td></tr>
  <tr><th>{{ __('العنوان') }}</th><td>{{ $member->address ?: '—' }}</td></tr>
  <tr><th>{{ __('الحالة') }}</th><td>{{ $member->status === 'active' ? __('نشط') : __('غير نشط') }}</td></tr>
  <tr><th>{{ __('تاريخ الانضمام') }}</th><td>{{ $member->created_at?->format('Y-m-d') }}</td></tr>
</table>

<h3>{{ __('الاشتراكات') }}</h3>
<table>
  <tr>
    <th>{{ __('الباقة') }}</th>
    <th>{{ __('البداية') }}</th>
    <th>{{ __('الانتهاء') }}</th>
    <th>{{ __('السعر') }}</th>
    <th>{{ __('الحالة') }}</th>
  </tr>
  @forelse ($member->subscriptions as $sub)
    <tr>
      <td>{{ $sub->membershipPlan?->name ?? '—' }}</td>
      <td>{{ $sub->start_date?->format('Y-m-d') }}</td>
      <td>{{ $sub->end_date?->format('Y-m-d') }}</td>
      <td>{{ number_format($sub->price, 2) }} {{ \App\Models\Setting::currency() }}</td>
      <td>{{ __(['active' => 'نشط', 'expired' => 'منتهي', 'cancelled' => 'ملغي'][$sub->status] ?? $sub->status) }}</td>
    </tr>
  @empty
    <tr><td colspan="5">{{ __('لا توجد اشتراكات') }}</td></tr>
  @endforelse
</table>
