@extends('layouts.app')

@section('title', __('سجل النشاط'))
@section('heading', __('سجل النشاط'))

@section('content')
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>{{ __('المستخدم') }}</th>
                        <th>{{ __('العملية') }}</th>
                        <th>{{ __('العنصر') }}</th>
                        <th>{{ __('الحقول المعدلة') }}</th>
                        <th>{{ __('الوقت') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($logs as $log)
                        <tr>
                            <td>{{ $log->user_name }}</td>
                            <td>{{ __(['created' => 'إضافة', 'updated' => 'تعديل', 'deleted' => 'حذف'][$log->action] ?? $log->action) }}</td>
                            <td>{{ $log->model }} #{{ $log->model_id }}</td>
                            <td>{{ $log->fields ?: '-' }}</td>
                            <td>{{ $log->created_at->format('Y-m-d H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-secondary">{{ __('لا يوجد نشاط بعد') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if ($logs->hasPages())
        <div class="card-footer">{{ $logs->links('pagination::bootstrap-5') }}</div>
    @endif
</div>
@endsection