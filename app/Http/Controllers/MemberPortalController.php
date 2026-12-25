<?php

namespace App\Http\Controllers;

use App\Models\GymClass;
use App\Models\Member;
use App\Models\Payment;
use App\Models\WorkoutPlan;
use Illuminate\Http\Request;

class MemberPortalController extends Controller
{
    private const DAYS = [
        'saturday' => 'السبت',
        'sunday' => 'الأحد',
        'monday' => 'الاثنين',
        'tuesday' => 'الثلاثاء',
        'wednesday' => 'الأربعاء',
        'thursday' => 'الخميس',
        'friday' => 'الجمعة',
    ];

    private const LEVELS = [
        'beginner' => 'مبتدئ',
        'intermediate' => 'متوسط',
        'advanced' => 'متقدم',
    ];

    private const METHODS = [
        'cash' => 'نقداً',
        'card' => 'بطاقة',
        'bank_transfer' => 'حوالة بنكية',
    ];

    private function member(): ?Member
    {
        return Member::where('user_id', auth()->id())->first();
    }

    private function activeSubscription(Member $member)
    {
        return $member->subscriptions()
            ->with('membershipPlan')
            ->where('status', 'active')
            ->whereDate('end_date', '>=', today())
            ->orderByDesc('end_date')
            ->first();
    }

    public function home()
    {
        $member = $this->member();

        if (! $member) {
            return view('portal.unlinked');
        }

        $subscription = $this->activeSubscription($member);
        $daysLeft = null;
        $progress = 0;

        if ($subscription) {
            $end = $subscription->end_date->copy()->startOfDay();
            $start = $subscription->start_date->copy()->startOfDay();

            $daysLeft = (int) now()->startOfDay()->diffInDays($end, false);
            $total = max(1, (int) $start->diffInDays($end));
            $progress = (int) round(min(100, max(0, (1 - $daysLeft / $total) * 100)));
        }

        return view('portal.home', [
            'member' => $member,
            'subscription' => $subscription,
            'daysLeft' => $daysLeft,
            'progress' => $progress,
            'visits' => $member->attendances()->count(),
            'monthVisits' => $member->attendances()->where('check_in_at', '>=', now()->startOfMonth())->count(),
            'recentVisits' => $member->attendances()->latest('check_in_at')->limit(5)->get(),
            'myClasses' => $member->gymClasses()->with('trainer')->orderBy('start_time')->get(),
            'dayLabels' => self::DAYS,
        ]);
    }

    public function classes()
    {
        $member = $this->member();

        if (! $member) {
            return view('portal.unlinked');
        }

        $grouped = GymClass::with('trainer')
            ->withCount('members')
            ->where('is_active', true)
            ->orderBy('start_time')
            ->get()
            ->groupBy('day_of_week');

        return view('portal.classes', [
            'grouped' => $grouped,
            'days' => array_keys(self::DAYS),
            'dayLabels' => self::DAYS,
            'bookedIds' => $member->gymClasses()->pluck('gym_classes.id')->all(),
            'hasActive' => (bool) $this->activeSubscription($member),
        ]);
    }

    public function book(GymClass $class)
    {
        $member = $this->member();
        abort_unless($member, 403);
        abort_unless($class->is_active, 404);

        if (! $this->activeSubscription($member)) {
            return back()->with('error', 'اشتراكك غير فعّال، لا يمكنك حجز الحصص');
        }

        if ($member->gymClasses()->where('gym_classes.id', $class->id)->exists()) {
            return back()->with('error', 'أنت مسجّل بهذه الحصة مسبقاً');
        }

        if ($class->members()->count() >= $class->capacity) {
            return back()->with('error', 'هذه الحصة مكتملة');
        }

        $member->gymClasses()->attach($class->id);

        return back()->with('success', 'تم حجز الحصة بنجاح');
    }

    public function cancel(GymClass $class)
    {
        $member = $this->member();
        abort_unless($member, 403);

        $member->gymClasses()->detach($class->id);

        return back()->with('success', 'تم إلغاء الحجز');
    }

    public function workouts()
    {
        $member = $this->member();

        if (! $member) {
            return view('portal.unlinked');
        }

        return view('portal.workouts', [
            'plans' => WorkoutPlan::with(['trainer', 'exercises'])->where('is_active', true)->orderBy('name')->get(),
            'levelLabels' => self::LEVELS,
            'dayLabels' => self::DAYS,
        ]);
    }

    public function payments()
    {
        $member = $this->member();

        if (! $member) {
            return view('portal.unlinked');
        }

        $payments = Payment::whereHas('subscription', fn ($q) => $q->where('member_id', $member->id))
            ->with('subscription.membershipPlan')
            ->latest('paid_at')
            ->get();

        return view('portal.payments', [
            'payments' => $payments,
            'total' => $payments->sum('amount'),
            'methodLabels' => self::METHODS,
        ]);
    }

    public function completeProfile(Request $request)
    {
        abort_if($this->member(), 403);

        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30', 'unique:members,phone'],
            'gender' => ['required', 'in:male,female'],
        ], [
            'required' => __('هذا الحقل مطلوب'),
            'max' => __('قيمة غير صالحة'),
            'in' => __('قيمة غير صالحة'),
            'phone.unique' => __('رقم الهاتف هذا مسجل مسبقاً لعضو آخر.'),
        ]);

        $user = auth()->user();

        Member::create([
            'user_id' => $user->id,
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'phone' => $data['phone'],
            'gender' => $data['gender'],
            'email' => Member::where('email', $user->email)->exists() ? null : $user->email,
            'status' => 'inactive',
        ]);

        return redirect()->route('portal.home')->with('success', 'تم إكمال ملفك الشخصي');
    }
}
