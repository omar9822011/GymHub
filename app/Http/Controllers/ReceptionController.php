<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Member;
use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReceptionController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $members = collect();
        $activeIds = [];
        $insideIds = [];

        if ($search !== '') {
            $members = Member::query()
                ->where(function ($query) use ($search) {
                    foreach (preg_split('/\s+/u', $search) as $word) {
                        $query->where(fn ($q) => $q
                            ->where('first_name', 'like', "%{$word}%")
                            ->orWhere('last_name', 'like', "%{$word}%")
                            ->orWhere('phone', 'like', "%{$word}%"));
                    }
                })
                ->orderBy('first_name')
                ->limit(10)
                ->get();

            $activeIds = $this->activeSubscriptions()
                ->whereIn('member_id', $members->modelKeys())
                ->pluck('member_id')
                ->all();

            $insideIds = $this->openVisits()
                ->whereIn('member_id', $members->modelKeys())
                ->pluck('member_id')
                ->all();
        }

        $visits = Attendance::with('member')
            ->whereDate('check_in_at', today())
            ->latest('check_in_at')
            ->get();

        return view('reception.index', compact('search', 'members', 'activeIds', 'insideIds', 'visits'));
    }

    public function checkIn(Member $member)
    {
        return DB::transaction(function () use ($member) {
            Member::whereKey($member->getKey())->lockForUpdate()->first();

            if (! $this->activeSubscriptions()->where('member_id', $member->id)->exists()) {
                return back()->with('error', 'لا يوجد اشتراك فعّال لهذا العضو');
            }

            if ($this->openVisits()->where('member_id', $member->id)->exists()) {
                return back()->with('error', 'العضو مسجّل دخوله بالفعل');
            }

            Attendance::create(['member_id' => $member->id, 'check_in_at' => now()]);

            return redirect()->route('gym.reception')->with('success', 'تم تسجيل الدخول');
        });
    }

    public function checkOut(Attendance $attendance)
    {
        if ($attendance->check_out_at === null) {
            $attendance->update(['check_out_at' => now()]);
        }

        return back()->with('success', 'تم تسجيل الخروج');
    }

    private function activeSubscriptions()
    {
        return Subscription::query()
            ->where('status', 'active')
            ->whereDate('start_date', '<=', today())
            ->whereDate('end_date', '>=', today());
    }

    private function openVisits()
    {
        return Attendance::query()
            ->whereDate('check_in_at', today())
            ->whereNull('check_out_at');
    }
}
