<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        return view('settings.index', [
            'currency' => Setting::currency(),
            'theme'    => Setting::get('theme', 'dark'),
            'locale'   => Setting::get('locale', 'ar'),
        ]);
    }

    public function update(Request $request)
    {
        if ($request->has('currency')) {
            Setting::updateOrCreate(
                ['key' => 'currency'],
                ['value' => trim($request->currency)]
            );
        }

        if ($request->has('theme')) {
            Setting::updateOrCreate(
                ['key' => 'theme'],
                ['value' => $request->theme]
            );
        }

        if ($request->has('locale')) {
            Setting::updateOrCreate(
                ['key' => 'locale'],
                ['value' => $request->locale]
            );
        }

        \Illuminate\Support\Facades\Cache::flush();

        return redirect()->route('gym.settings')->with('success', 'تم حفظ وتحديث الإعدادات بنجاح');
    }
}