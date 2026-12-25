<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Subscription;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public const METHODS = [
        'cash'          => 'نقداً',
        'card'          => 'بطاقة',
        'bank_transfer' => 'حوالة بنكية',
    ];

    public function index(Request $request)
    {
        $search = trim((string) $request->query('q'));
        $method = (string) $request->query('method');

        $payments = Payment::query()
            ->with('subscription.member', 'subscription.membershipPlan')
            ->when($search !== '', function ($query) use ($search) {
                $query->whereHas('subscription.member', function ($query) use ($search) {
                    $query->where('first_name', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->when(array_key_exists($method, self::METHODS), function ($query) use ($method) {
                $query->where('method', $method);
            })
            ->latest('paid_at')
            ->paginate(10)
            ->withQueryString();

        return view('payments.index', [
            'payments' => $payments,
            'search'   => $search,
            'method'   => $method,
            'methods'  => self::METHODS,
        ]);
    }

    public function create()
    {
        return view('payments.form', [
            'payment'       => new Payment(['method' => 'cash', 'paid_at' => now()]),
            'subscriptions' => $this->subscriptions(),
            'methods'       => self::METHODS,
        ]);
    }

    public function store(Request $request)
    {
        Payment::create($this->validated($request));

        return redirect()->route('gym.payments')->with('success', 'تمت إضافة الدفعة بنجاح');
    }

    public function edit(Payment $payment)
    {
        return view('payments.form', [
            'payment'       => $payment,
            'subscriptions' => $this->subscriptions(),
            'methods'       => self::METHODS,
        ]);
    }

    public function update(Request $request, Payment $payment)
    {
        $payment->update($this->validated($request));

        return redirect()->route('gym.payments')->with('success', 'تم تحديث الدفعة');
    }

    public function destroy(Payment $payment)
    {
        $payment->delete();

        return redirect()->route('gym.payments')->with('success', 'تم حذف الدفعة');
    }

    private function subscriptions()
    {
        return Subscription::with('member', 'membershipPlan')->latest()->get();
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'subscription_id' => ['required', 'exists:subscriptions,id'],
            'amount'          => ['required', 'numeric', 'min:0.01', 'max:999999.99'],
            'method'          => ['required', 'in:' . implode(',', array_keys(self::METHODS))],
            'paid_at'         => ['required', 'date'],
            'notes'           => ['nullable', 'string'],
        ]);
    }
}