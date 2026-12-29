@php
  $ar = app()->getLocale() === 'ar';
  $active = \App\Models\Setting::get('color_scheme', 'green');
  $options = [
    'green' => [$ar ? 'أخضر وأسود' : 'Green & black', 142],
    'red' => [$ar ? 'أحمر وأسود' : 'Red & black', 0],
    'blue' => [$ar ? 'أزرق وأسود' : 'Blue & black', 221],
    'purple' => [$ar ? 'بنفسجي وأسود' : 'Purple & black', 262],
    'orange' => [$ar ? 'برتقالي وأسود' : 'Orange & black', 21],
  ];
@endphp
<div class="card mt-3">
  <div class="card-header">{{ $ar ? 'ألوان الموقع' : 'Site colors' }}</div>
  <div class="card-body">
    <form method="POST" action="{{ route('gym.colors.update') }}" class="row g-3">
      @csrf
      @method('PUT')
      @foreach ($options as $key => [$label, $hue])
        <div class="col-6 col-md">
          <button type="submit" name="color_scheme" value="{{ $key }}" class="btn w-100 p-3"
                  style="border: 2px solid {{ $active === $key ? "hsl($hue 75% 50%)" : 'var(--bs-border-color)' }}; color: inherit;">
            <span class="d-block mx-auto mb-2" style="width: 46px; height: 46px; border-radius: 50%; background: linear-gradient(135deg, hsl({{ $hue }} 75% 48%) 50%, #0b0d10 50%);"></span>
            {{ $label }} {{ $active === $key ? '✓' : '' }}
          </button>
        </div>
      @endforeach
    </form>
  </div>
</div>
