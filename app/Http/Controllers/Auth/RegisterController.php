<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    public function showForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required' => __('الاسم مطلوب'),
            'email.required' => __('البريد الإلكتروني مطلوب'),
            'email.email' => __('البريد الإلكتروني غير صالح'),
            'email.unique' => __('هذا البريد مستخدم لحساب آخر'),
            'password.required' => __('كلمة السر مطلوبة'),
            'password.min' => __('كلمة السر 8 أحرف على الأقل'),
            'password.confirmed' => __('تأكيد كلمة السر غير مطابق'),
        ]);

        $user = User::forceCreate([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
            'role' => 'member',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('panel');
    }
}
