<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $nextWeek = $today->copy()->addDays(7);

        $hasPlans = Schema::hasTable('membership_plans') && Schema::hasColumn('membership_plans', 'name');
        $planNames = $hasPlans ? DB::table('membership_plans')->pluck('name', 'id') : collect();
        $planName = fn ($id) => $planNames[$id] ?? 'باقة ' . $id;

        $stats = [
            'members' => DB::table('members')
                ->where('status', 'active')
                ->count(),

            'attendance_today' => DB::table('attendances')
                ->whereDate('check_in_at', $today)
                ->count(),

            'revenue_month' => DB::table('payments')
                ->whereDate('paid_at', '>=', $today->copy()->startOfMonth())
                ->whereDate('paid_at', '<=', $today->copy()->endOfMonth())
                ->sum('amount'),

            'expiring' => DB::table('subscriptions')
                ->where('status', 'active')
                ->whereDate('end_date', '>=', $today)
                ->whereDate('end_date', '<=', $nextWeek)
                ->count(),
        ];

        $days = collect(range(6, 0))->map(fn ($i) => Carbon::today()->subDays($i));

        $perDay = DB::table('attendances')
            ->whereDate('check_in_at', '>=', $days->first())
            ->pluck('check_in_at')
            ->groupBy(fn ($value) => Carbon::parse($value)->toDateString())
            ->map->count();

        $attendanceChart = [
            'labels' => $days->map(fn ($d) => $d->locale('ar')->translatedFormat('l'))->all(),
            'data'   => $days->map(fn ($d) => $perDay[$d->toDateString()] ?? 0)->all(),
        ];

        $planCounts = DB::table('subscriptions')
            ->where('status', 'active')
            ->select('membership_plan_id', DB::raw('count(*) as total'))
            ->groupBy('membership_plan_id')
            ->pluck('total', 'membership_plan_id');

        $plansChart = [
            'labels' => $planCounts->keys()->map($planName)->values()->all(),
            'data'   => $planCounts->values()->all(),
        ];

        $latestMembers = DB::table('members')
            ->selectRaw("members.*, concat_ws(' ', first_name, last_name) as name")
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        $expiringSoon = DB::table('subscriptions')
            ->join('members', 'members.id', '=', 'subscriptions.member_id')
            ->where('subscriptions.status', 'active')
            ->whereDate('subscriptions.end_date', '>=', $today)
            ->whereDate('subscriptions.end_date', '<=', $nextWeek)
            ->orderBy('subscriptions.end_date')
            ->limit(5)
            ->selectRaw("concat_ws(' ', members.first_name, members.last_name) as name, members.phone, subscriptions.membership_plan_id, subscriptions.end_date as ends_at")
            ->get()
            ->map(function ($row) use ($planName) {
                $row->plan = $planName($row->membership_plan_id);
                return $row;
            });

        $todayClasses = DB::table('gym_classes')
            ->leftJoin('gym_class_member', 'gym_class_member.gym_class_id', '=', 'gym_classes.id')
            ->where('gym_classes.is_active', true)
            ->groupBy('gym_classes.id', 'gym_classes.name', 'gym_classes.start_time', 'gym_classes.capacity')
            ->orderBy('gym_classes.start_time')
            ->get([
                'gym_classes.name',
                'gym_classes.start_time as starts_at',
                'gym_classes.capacity',
                DB::raw('count(gym_class_member.id) as booked'),
            ]);

        return view('dashboard', compact(
            'stats',
            'attendanceChart',
            'plansChart',
            'latestMembers',
            'expiringSoon',
            'todayClasses'
        ));
    }
}