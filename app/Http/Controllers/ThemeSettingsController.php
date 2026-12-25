<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Services\ThemeService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ThemeSettingsController extends Controller
{
    public function edit()
    {
        return redirect()->to('/gym/settings');
    }

    public function update(Request $request)
    {
        $fontKeys = array_keys(ThemeService::availableFonts());

        $validated = $request->validate([
            'theme_font'            => ['required', 'string', Rule::in($fontKeys)],
            'theme_primary_color'   => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'theme_secondary_color' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'theme_accent_color'    => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'theme_bg_style'        => ['required', 'string', Rule::in(['mesh', 'gradient', 'soft', 'solid'])],
        ]);

        foreach ($validated as $key => $value) {
            Setting::set($key, $value);
        }

        return redirect()->to('/gym/settings')->with('success', 'تم حفظ إعدادات الألوان ونوع الخط والخلفية المتناسقة بنجاح.');
    }

    public function reset()
    {
        Setting::set('theme_font', 'cairo');
        Setting::set('theme_primary_color', '#16a34a');
        Setting::set('theme_secondary_color', '#0d9488');
        Setting::set('theme_accent_color', '#22c55e');
        Setting::set('theme_bg_style', 'mesh');

        return redirect()->to('/gym/settings')->with('success', 'تمت استعادة الألوان والخط والخلفية الافتراضية.');
    }
}