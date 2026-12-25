@extends('layouts.app')

@php
  $editing = $plan->exists;
  $rows = old('exercises');
  if ($rows === null) {
      $rows = $exercises->map(fn ($e) => [
          'name'  => $e->name,
          'day'   => $e->day,
          'sets'  => $e->sets,
          'reps'  => $e->reps,
          'notes' => $e->notes,
      ])->values()->all();
  }
  $rows = array_values($rows);
@endphp

@section('title', $editing ? __('تعديل خطة') : __('إضافة خطة'))
@section('heading', $editing ? __('تعديل الخطة') : __('إضافة خطة جديدة'))

@section('content')
  @if ($errors->any())
    <div class="alert alert-danger">
      <ul class="mb-0">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form method="POST" action="{{ $editing ? route('gym.workouts.update', $plan) : route('gym.workouts.store') }}">
    @csrf
    @if ($editing)
      @method('PUT')
    @endif

    <div class="card mb-3">
      <div class="card-body">
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label" for="name">{{ __('اسم الخطة') }}</label>
            <input type="text" id="name" name="name" class="form-control"
                   value="{{ old('name', $plan->name) }}" required>
          </div>

          <div class="col-md-6">
            <label class="form-label" for="trainer_id">{{ __('المدرب') }}</label>
            <select id="trainer_id" name="trainer_id" class="form-select">
              <option value="">{{ __('— بدون مدرب —') }}</option>
              @foreach ($trainers as $trainer)
                <option value="{{ $trainer->id }}" @selected((string) old('trainer_id', $plan->trainer_id) === (string) $trainer->id)>
                  {{ $trainer->name }}
                </option>
              @endforeach
            </select>
          </div>

          <div class="col-md-4">
            <label class="form-label" for="level">{{ __('المستوى') }}</label>
            <select id="level" name="level" class="form-select" required>
              @foreach ($levels as $value => $label)
                <option value="{{ $value }}" @selected(old('level', $plan->level) === $value)>{{ __($label) }}</option>
              @endforeach
            </select>
          </div>

          <div class="col-md-4">
            <label class="form-label" for="goal">{{ __('الهدف') }}</label>
            <input type="text" id="goal" name="goal" class="form-control"
                   placeholder="{{ __('مثل: تضخيم، تنشيف، لياقة') }}"
                   value="{{ old('goal', $plan->goal) }}">
          </div>

          <div class="col-md-4">
            <label class="form-label" for="is_active">{{ __('الحالة') }}</label>
            <select id="is_active" name="is_active" class="form-select" required>
              <option value="1" @selected((string) old('is_active', (int) $plan->is_active) === '1')>{{ __('فعّالة') }}</option>
              <option value="0" @selected((string) old('is_active', (int) $plan->is_active) === '0')>{{ __('موقوفة') }}</option>
            </select>
          </div>

          <div class="col-12">
            <label class="form-label" for="description">{{ __('الوصف') }}</label>
            <textarea id="description" name="description" class="form-control" rows="3">{{ old('description', $plan->description) }}</textarea>
          </div>
        </div>
      </div>
    </div>

    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <span>{{ __('تمارين الخطة') }}</span>
        <button type="button" class="btn btn-sm btn-warning" id="add-exercise">
          <i class="bi bi-plus-lg"></i> {{ __('إضافة تمرين') }}
        </button>
      </div>
      <div class="card-body">
        <div id="exercises-list" class="d-flex flex-column gap-3"></div>
        <p id="no-exercises" class="text-secondary text-center mb-0">{{ __('لا توجد تمارين بعد. اضغط "إضافة تمرين".') }}</p>
      </div>
    </div>

    <div class="mt-4 d-flex gap-2">
      <button type="submit" class="btn btn-warning">{{ $editing ? __('حفظ التعديلات') : __('إضافة الخطة') }}</button>
      <a href="{{ route('gym.workouts') }}" class="btn btn-outline-secondary">{{ __('إلغاء') }}</a>
    </div>
  </form>

  <script>
    (function () {
      var days = {{ Js::from(collect($days)->map(fn ($d) => __($d))) }};
      var t = {{ Js::from([
        'selectDay' => __('— اليوم —'),
        'exerciseName' => __('اسم التمرين'),
        'day' => __('اليوم'),
        'sets' => __('المجموعات'),
        'reps' => __('التكرارات'),
        'notes' => __('ملاحظات'),
      ]) }};
      var existing = @json($rows);
      var list = document.getElementById('exercises-list');
      var empty = document.getElementById('no-exercises');
      var index = 0;

      function esc(v) {
        return String(v == null ? '' : v)
          .replace(/&/g, '&amp;').replace(/</g, '&lt;')
          .replace(/>/g, '&gt;').replace(/"/g, '&quot;');
      }

      function toggleEmpty() {
        empty.style.display = list.children.length ? 'none' : '';
      }

      function addRow(data) {
        data = data || {};
        var i = index++;
        var dayOptions = '<option value="">' + t.selectDay + '</option>';
        Object.keys(days).forEach(function (key) {
          dayOptions += '<option value="' + key + '"' + (data.day === key ? ' selected' : '') + '>' + days[key] + '</option>';
        });

        var row = document.createElement('div');
        row.className = 'border rounded p-3';
        row.innerHTML =
          '<div class="row g-2 align-items-end">' +
            '<div class="col-md-4"><label class="form-label">' + t.exerciseName + '</label>' +
              '<input type="text" name="exercises[' + i + '][name]" class="form-control" value="' + esc(data.name) + '"></div>' +
            '<div class="col-md-3"><label class="form-label">' + t.day + '</label>' +
              '<select name="exercises[' + i + '][day]" class="form-select">' + dayOptions + '</select></div>' +
            '<div class="col-md-2 col-6"><label class="form-label">' + t.sets + '</label>' +
              '<input type="number" min="1" name="exercises[' + i + '][sets]" class="form-control" value="' + esc(data.sets != null ? data.sets : 3) + '"></div>' +
            '<div class="col-md-2 col-6"><label class="form-label">' + t.reps + '</label>' +
              '<input type="number" min="1" name="exercises[' + i + '][reps]" class="form-control" value="' + esc(data.reps != null ? data.reps : 10) + '"></div>' +
            '<div class="col-md-1 text-end">' +
              '<button type="button" class="btn btn-outline-danger remove-exercise"><i class="bi bi-trash"></i></button></div>' +
            '<div class="col-12"><label class="form-label">' + t.notes + '</label>' +
              '<input type="text" name="exercises[' + i + '][notes]" class="form-control" value="' + esc(data.notes) + '"></div>' +
          '</div>';

        list.appendChild(row);
        toggleEmpty();
      }

      document.getElementById('add-exercise').addEventListener('click', function () { addRow(); });

      list.addEventListener('click', function (e) {
        var btn = e.target.closest('.remove-exercise');
        if (btn) {
          btn.closest('.border').remove();
          toggleEmpty();
        }
      });

      existing.forEach(addRow);
      toggleEmpty();
    })();
  </script>
@endsection
