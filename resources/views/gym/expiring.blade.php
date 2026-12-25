@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3 class="mb-3">اشتراكات بتنتهي خلال 7 أيام ({{ $subs->count() }})</h3>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>العضو</th><th>الخطة</th><th>تاريخ الانتهاء</th><th></th></tr></thead>
            <tbody>
            @forelse ($subs as $s)
                @php
                    $phone = preg_replace(['/\D/', '/^00/', '/^0/'], ['', '', '970'], $s->member->phone);
                    $msg = 'مرحبا ' . $s->member->first_name . '، اشتراكك بالنادي بينتهي بتاريخ ' . $s->end_date->format('Y-m-d') . '. بنستناك تجدده 💪';
                @endphp
                <tr>
                    <td>{{ $s->member->full_name }}</td>
                    <td>{{ $s->membershipPlan?->name }}</td>
                    <td>{{ $s->end_date->format('Y-m-d') }}</td>
                    <td><a class="btn btn-success btn-sm" target="_blank" href="https://wa.me/{{ $phone }}?text={{ rawurlencode($msg) }}">واتساب</a></td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center">ما في اشتراكات قريبة على الانتهاء 🎉</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
