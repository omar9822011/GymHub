@error('file')
  <div class="alert alert-danger">{{ $message }}</div>
@enderror

<div class="card">
  <div class="card-body d-flex flex-wrap gap-3 justify-content-between align-items-center">
    <a href="{{ route('gym.members.export', ['q' => $search]) }}" class="btn btn-warning">
      <i class="bi bi-download"></i> {{ __('تصدير Excel') }}
    </a>

    @can('members.edit')
      <form method="POST" action="{{ route('gym.members.import') }}" enctype="multipart/form-data" class="d-flex flex-wrap gap-2">
        @csrf
        <input type="file" name="file" class="form-control w-auto" accept=".xlsx,.xls,.csv" required>
        <button type="submit" class="btn btn-warning"><i class="bi bi-upload"></i> {{ __('استيراد') }}</button>
      </form>
    @endcan
  </div>
</div>
