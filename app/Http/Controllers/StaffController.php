<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StaffController extends Controller
{
    private const STAFF_ROLES = ['super_admin', 'admin', 'sub_admin'];

    private function messages(): array
    {
        return [
            'name.required' => __('الاسم مطلوب'),
            'email.required' => __('البريد الإلكتروني مطلوب'),
            'email.email' => __('البريد الإلكتروني غير صالح'),
            'email.unique' => __('هذا البريد مستخدم لحساب آخر'),
            'role.required' => __('الصلاحية غير صالحة'),
            'role.in' => __('الصلاحية غير صالحة'),
            'password.required' => __('كلمة السر مطلوبة'),
            'password.min' => __('كلمة السر 8 أحرف على الأقل'),
        ];
    }

    private function superAdminCount(): int
    {
        return User::whereIn('role', ['super_admin', 'admin'])->count();
    }

    private function isSuper(User $user): bool
    {
        return in_array($user->role, ['super_admin', 'admin'], true);
    }

    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));

        $staff = User::whereIn('role', self::STAFF_ROLES)
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    $inner->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->orderBy('id')
            ->paginate(15)
            ->withQueryString();

        return view('staff.index', compact('staff', 'search'));
    }

    public function create()
    {
        return view('staff.form', ['user' => new User(['role' => 'sub_admin'])]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', Rule::in(['super_admin', 'sub_admin'])],
            'password' => ['required', 'string', 'min:8'],
        ], $this->messages());

        User::forceCreate([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
            'role' => $data['role'],
        ]);

        return redirect()->route('gym.staff')->with('success', 'تمت إضافة الموظف بنجاح');
    }

    public function edit(User $user)
    {
        abort_unless(in_array($user->role, self::STAFF_ROLES, true), 404);

        return view('staff.form', ['user' => $user]);
    }

    public function update(Request $request, User $user)
    {
        abort_unless(in_array($user->role, self::STAFF_ROLES, true), 404);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'role' => ['required', Rule::in(['super_admin', 'sub_admin'])],
            'password' => ['nullable', 'string', 'min:8'],
        ], $this->messages());

        if ($user->id === auth()->id()) {
            $data['role'] = $user->role;
        }

        if ($this->isSuper($user) && $data['role'] === 'sub_admin' && $this->superAdminCount() <= 1) {
            return back()->withInput()->with('error', 'لا يمكن تغيير أو حذف آخر سوبر أدمن');
        }

        $user->forceFill([
            'name' => $data['name'],
            'email' => $data['email'],
            'role' => $data['role'],
        ]);

        if (! empty($data['password'])) {
            $user->forceFill(['password' => $data['password']]);
        }

        $user->save();

        return redirect()->route('gym.staff')->with('success', 'تم تحديث بيانات الموظف');
    }

    public function destroy(User $user)
    {
        abort_unless(in_array($user->role, self::STAFF_ROLES, true), 404);

        if ($user->id === auth()->id()) {
            return back()->with('error', 'لا يمكنك حذف حسابك الحالي');
        }

        if ($this->isSuper($user) && $this->superAdminCount() <= 1) {
            return back()->with('error', 'لا يمكن تغيير أو حذف آخر سوبر أدمن');
        }

        $user->delete();

        return redirect()->route('gym.staff')->with('success', 'تم حذف الموظف');
    }
}
