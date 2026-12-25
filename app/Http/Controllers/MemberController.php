<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q'));

        $members = Member::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('first_name', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('members.index', compact('members', 'search'));
    }

    public function create()
    {
        return view('members.form', [
            'member' => new Member(['status' => 'active']),
        ]);
    }

    public function store(Request $request)
    {
        Member::create($this->validated($request));

        return redirect()->route('gym.members')->with('success', 'تمت إضافة العضو بنجاح');
    }

    public function edit(Member $member)
    {
        return view('members.form', compact('member'));
    }

    public function update(Request $request, Member $member)
    {
        $member->update($this->validated($request, $member));

        return redirect()->route('gym.members')->with('success', 'تم تحديث بيانات العضو');
    }

    public function destroy(Member $member)
    {
        try {
            $member->delete();
        } catch (QueryException $e) {
            return redirect()->route('gym.members')
                ->with('error', 'لا يمكن حذف هذا العضو لأنه مرتبط باشتراكات أو سجلات أخرى');
        }

        return redirect()->route('gym.members')->with('success', 'تم حذف العضو');
    }

    private function validated(Request $request, ?Member $member = null): array
    {
        return $request->validate([
            'first_name'              => ['required', 'string', 'max:100'],
            'last_name'               => ['required', 'string', 'max:100'],
            'phone'                   => ['required', 'string', 'max:20', Rule::unique('members', 'phone')->ignore($member?->id)],
            'email'                   => ['nullable', 'email', 'max:255', Rule::unique('members', 'email')->ignore($member?->id)],
            'gender'                  => ['nullable', 'in:male,female'],
            'birth_date'              => ['nullable', 'date', 'before:today'],
            'address'                 => ['nullable', 'string', 'max:255'],
            'emergency_contact_name'  => ['nullable', 'string', 'max:100'],
            'emergency_contact_phone' => ['nullable', 'string', 'max:20'],
            'status'                  => ['required', 'in:active,inactive'],
        ], [
            'phone.unique' => 'رقم الهاتف هذا مسجل مسبقاً لعضو آخر.',
            'email.unique' => 'البريد الإلكتروني هذا مستخدم مسبقاً.',
        ]);
    }
}
