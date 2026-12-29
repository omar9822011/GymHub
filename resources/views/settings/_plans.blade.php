@php $ar = app()->getLocale() === 'ar'; @endphp
<div class="card mt-3">
  <div class="card-header">{{ $ar ? 'أسعار الباقات' : 'Plan prices' }}</div>
  <div class="card-body">
    <form method="POST" action="{{ route('gym.plans.update') }}">
      @csrf
      @method('PUT')
      @forelse (\App\Models\MembershipPlan::orderBy('duration_in_days')->get() as $plan)
        <div class="row g-2 mb-3 pb-3 border-bottom">
          <div class="col-12 col-md-5">
            <label class="form-label">{{ $ar ? 'اسم الباقة' : 'Name' }}</label>
            @php
              $names = ['اشتراك أسبوعي' => 7, 'اشتراك شهري' => 30, 'اشتراك 3 أشهر' => 90, 'اشتراك 6 أشهر' => 180, 'اشتراك سنوي' => 365];
              $current = old("plans.$plan->id.name", $plan->name);
            @endphp
            <select name="plans[{{ $plan->id }}][name]" class="form-select" required
                    onchange="const d = this.options[this.selectedIndex].dataset.days; if (d) this.closest('.row').querySelector('[name$=\'[duration_in_days]\']').value = d;">
              @unless (isset($names[$current]))
                <option value="{{ $current }}" selected>{{ $current }}</option>
              @endunless
              @foreach ($names as $name => $days)
                <option value="{{ $name }}" data-days="{{ $days }}" @selected($current === $name)>{{ $name }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-6 col-md-3">
            <label class="form-label">{{ $ar ? 'السعر' : 'Price' }} ({{ $currency }})</label>
            <input type="number" step="0.01" min="0" name="plans[{{ $plan->id }}][price]" class="form-control" value="{{ old("plans.$plan->id.price", $plan->price) }}" required>
          </div>
          <div class="col-6 col-md-2">
            <label class="form-label">{{ $ar ? 'المدة (يوم)' : 'Days' }}</label>
            <input type="number" min="1" name="plans[{{ $plan->id }}][duration_in_days]" class="form-control" value="{{ old("plans.$plan->id.duration_in_days", $plan->duration_in_days) }}" required>
          </div>
          <div class="col-12 col-md-2">
            <label class="form-label">{{ $ar ? 'الحالة' : 'Status' }}</label>
            <select name="plans[{{ $plan->id }}][is_active]" class="form-select">
              <option value="1" @selected($plan->is_active)>{{ $ar ? 'ظاهرة' : 'Visible' }}</option>
              <option value="0" @selected(! $plan->is_active)>{{ $ar ? 'مخفية' : 'Hidden' }}</option>
            </select>
          </div>
        </div>
      @empty
        <p class="text-secondary">{{ $ar ? 'لا توجد باقات' : 'No plans' }}</p>
      @endforelse
      <button type="submit" class="btn btn-warning">{{ $ar ? 'حفظ الأسعار' : 'Save prices' }}</button>
    </form>
  </div>
</div>
