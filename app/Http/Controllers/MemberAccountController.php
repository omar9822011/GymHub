<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\User;
use Illuminate\Http\Request;

class MemberAccountController extends Controller
{
    public function save(Request $request, Member $member)
    {
        $data = $request->validate([
            'password' => ['required', 'string', 'min:8'],
        ], [
            'password.required' => __('كلمة السر مطلوبة'),
            'password.min' => __('كلمة السر 8 أحرف على الأقل'),
        ]);

        if ($member->user_id && $member->user) {
            $member->user->forceFill(['password' => $data['password']])->save();

            return back()->with('success', 'تم تحديث كلمة السر');
        }

        if (! $member->email) {
            return back()->with('error', 'لازم يكون للعضو بريد إلكتروني لإنشاء حساب');
        }

        if (User::where('email', $member->email)->exists()) {
            return back()->with('error', 'هذا البريد مستخدم لحساب آخر');
        }

        $user = User::forceCreate([
            'name' => $member->full_name,
            'email' => $member->email,
            'password' => $data['password'],
            'role' => 'member',
        ]);

        $member->update(['user_id' => $user->id]);

        return back()->with('success', 'تم إنشاء حساب الدخول');
    }

    public function destroy(Member $member)
    {
        if ($member->user) {
            $member->user->delete();
        }

        $member->update(['user_id' => null]);

        return back()->with('success', 'تم حذف حساب الدخول');
    }
}
