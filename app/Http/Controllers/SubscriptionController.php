<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\MembershipPlan;
use App\Models\Subscription;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class SubscriptionController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q'));
        $status = (string) $request->query('status');

        $subscriptions = Subscription::with(['member', 'membershipPlan'])
            ->when($search !== '', function ($query) use ($search) {
                $query->whereHas('member', function ($query) use ($search) {
                    $query->where('first_name', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->when(
                in_array($status, ['active', 'expired', 'cancelled'], true),
                fn ($query) => $query->where('status', $status)
            )
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('subscriptions.index', compact('subscriptions', 'search', 'status'));
    }

    public function create()
    {
        $subscription = new Subscription([
            'status' => 'active',
            'start_date' => today(),
        ]);

        return view('subscriptions.form', $this->formData($subscription));
    }

    public function store(Request $request)
    {
        Subscription::create($this->validated($request));

        return redirect()->route('gym.subscriptions')->with('success', 'تمت إضافة الاشتراك بنجاح');
    }

    public function edit(Subscription $subscription)
    {
        return view('subscriptions.form', $this->formData($subscription));
    }

    public function update(Request $request, Subscription $subscription)
    {
        $subscription->update($this->validated($request));

        return redirect()->route('gym.subscriptions')->with('success', 'تم تحديث الاشتراك');
    }

    public function destroy(Subscription $subscription)
    {
        try {
            $subscription->delete();
        } catch (QueryException $e) {
            return redirect()->route('gym.subscriptions')
                ->with('error', 'لا يمكن حذف هذا الاشتراك لأنه مرتبط بدفعات');
        }

        return redirect()->route('gym.subscriptions')->with('success', 'تم حذف الاشتراك');
    }

    public function renew(Subscription $subscription)
    {
        $plan = $subscription->membershipPlan;

        if (! $plan || ! $plan->is_active || $subscription->status === 'cancelled') {
            return redirect()->route('gym.subscriptions')->with('error', 'لا يمكن تجديد هذا الاشتراك');
        }

        $lastEnd = Subscription::where('member_id', $subscription->member_id)
            ->where('status', '!=', 'cancelled')
            ->max('end_date');

        $start = $lastEnd && Carbon::parse($lastEnd)->gte(today())
            ? Carbon::parse($lastEnd)->addDay()
            : today();

        Subscription::create([
            'member_id' => $subscription->member_id,
            'membership_plan_id' => $plan->id,
            'start_date' => $start->toDateString(),
            'end_date' => $start->copy()->addDays($plan->duration_in_days)->toDateString(),
            'price' => $plan->price,
            'status' => 'active',
        ]);

        return redirect()->route('gym.subscriptions')->with('success', 'تم تجديد الاشتراك');
    }

    private function formData(Subscription $subscription): array
    {
        return [
            'subscription' => $subscription,
            'members' => Member::orderBy('first_name')->get(),
            'plans' => MembershipPlan::query()
                ->where(function ($query) use ($subscription) {
                    $query->where('is_active', true)
                        ->orWhere('id', $subscription->membership_plan_id);
                })
                ->orderBy('name')
                ->get(),
        ];
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'member_id'          => ['required', 'exists:members,id'],
            'membership_plan_id' => ['required', 'exists:membership_plans,id'],
            'start_date'         => ['required', 'date'],
            'end_date'           => ['nullable', 'date', 'after_or_equal:start_date'],
            'price'              => ['nullable', 'numeric', 'min:0'],
            'status'             => ['required', 'in:active,expired,cancelled'],
        ]);

        $plan = MembershipPlan::findOrFail($data['membership_plan_id']);

        $data['end_date'] = $data['end_date']
            ?? Carbon::parse($data['start_date'])->addDays($plan->duration_in_days)->toDateString();

        $data['price'] = $data['price'] ?? $plan->price;

        return $data;
    }
}
