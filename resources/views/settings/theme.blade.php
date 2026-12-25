<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تخصيص الألوان والخط والخلفية - Gym Hub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    {!! \App\Services\ThemeService::renderHeadTags() !!}
  @include('partials.theme-head')
  @include('partials.theme-transition')
</head>
<body class="text-slate-900 dark:text-slate-100 antialiased">
    @include('partials.loader')
    <div class="max-w-5xl mx-auto px-4 py-8">
        <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-extrabold">تخصيص الألوان والخط والخلفية المتناسقة</h1>
                <p class="text-sm opacity-75 mt-1">أي تعديل تحفظه هنا يُطبّق تلقائياً على الموقع ويُحدّث الخلفية بما يتناسب مع ألوانك.</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ url('/gym/settings') }}" class="px-4 py-2 rounded-xl border border-slate-300/40 bg-white/80 text-slate-800 text-sm font-bold">
                    إعدادات النظام العامة
                </a>
                <form action="{{ route('settings.theme.reset') }}" method="POST">
                    @csrf
                    <button type="submit" class="px-4 py-2 rounded-xl bg-rose-600 text-white text-sm font-bold">
                        استعادة الافتراضي
                    </button>
                </form>
            </div>
        </div>

        @if(session('success'))
            <div class="mb-6 p-4 rounded-2xl bg-emerald-500/15 border border-emerald-500/40 text-emerald-700 font-bold text-sm">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('settings.theme.update') }}" method="POST" class="space-y-6 bg-white/85 backdrop-blur-md p-6 rounded-2xl border border-slate-200/80 shadow-sm text-slate-900">
            @csrf

            <div>
                <h2 class="text-base font-extrabold mb-3">قوالب ألوان جاهزة</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
                    @foreach($presets as $preset)
                        <button type="button"
                            onclick="applyPreset('{{ $preset['primary'] }}', '{{ $preset['secondary'] }}', '{{ $preset['accent'] }}', '{{ $preset['bg_style'] }}')"
                            class="flex items-center justify-between p-3 rounded-xl border border-slate-200 hover:border-slate-400 bg-white text-right transition">
                            <span class="text-xs font-bold">{{ $preset['name'] }}</span>
                            <span class="flex gap-1">
                                <span class="w-4 h-4 rounded-full" style="background:{{ $preset['primary'] }}"></span>
                                <span class="w-4 h-4 rounded-full" style="background:{{ $preset['secondary'] }}"></span>
                                <span class="w-4 h-4 rounded-full" style="background:{{ $preset['accent'] }}"></span>
                            </span>
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="p-3 rounded-xl border border-slate-200 bg-slate-50">
                    <label class="block text-xs font-bold mb-2">اللون الأساسي</label>
                    <div class="flex items-center gap-2">
                        <input type="color" id="primaryPicker" name="theme_primary_color" value="{{ old('theme_primary_color', $current['primary']) }}" oninput="syncPreview()" class="w-10 h-10 cursor-pointer bg-transparent border-0">
                        <input type="text" id="primaryHex" value="{{ old('theme_primary_color', $current['primary']) }}" oninput="syncHex('primary')" class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 text-xs font-mono" dir="ltr">
                    </div>
                </div>

                <div class="p-3 rounded-xl border border-slate-200 bg-slate-50">
                    <label class="block text-xs font-bold mb-2">اللون الثانوي</label>
                    <div class="flex items-center gap-2">
                        <input type="color" id="secondaryPicker" name="theme_secondary_color" value="{{ old('theme_secondary_color', $current['secondary']) }}" oninput="syncPreview()" class="w-10 h-10 cursor-pointer bg-transparent border-0">
                        <input type="text" id="secondaryHex" value="{{ old('theme_secondary_color', $current['secondary']) }}" oninput="syncHex('secondary')" class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 text-xs font-mono" dir="ltr">
                    </div>
                </div>

                <div class="p-3 rounded-xl border border-slate-200 bg-slate-50">
                    <label class="block text-xs font-bold mb-2">لون التمييز</label>
                    <div class="flex items-center gap-2">
                        <input type="color" id="accentPicker" name="theme_accent_color" value="{{ old('theme_accent_color', $current['accent']) }}" oninput="syncPreview()" class="w-10 h-10 cursor-pointer bg-transparent border-0">
                        <input type="text" id="accentHex" value="{{ old('theme_accent_color', $current['accent']) }}" oninput="syncHex('accent')" class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 text-xs font-mono" dir="ltr">
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold mb-2">نوع الخط</label>
                    <select id="fontSelector" name="theme_font" onchange="syncPreview()" class="w-full px-3 py-2.5 rounded-xl border border-slate-300 text-sm font-bold bg-white">
                        @foreach($fonts as $key => $font)
                            <option value="{{ $key }}" data-family="{{ $font['family'] }}" data-url="{{ $font['google_url'] }}" {{ old('theme_font', $current['font_key']) === $key ? 'selected' : '' }}>
                                {{ $font['label'] }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold mb-2">ستايل الخلفية المتناسقة مع الألوان</label>
                    <select id="bgStyleSelector" name="theme_bg_style" onchange="syncPreview()" class="w-full px-3 py-2.5 rounded-xl border border-slate-300 text-sm font-bold bg-white">
                        <option value="mesh" {{ old('theme_bg_style', $current['bg_style']) === 'mesh' ? 'selected' : '' }}>تدرج ضبابي متناسق (Mesh)</option>
                        <option value="gradient" {{ old('theme_bg_style', $current['bg_style']) === 'gradient' ? 'selected' : '' }}>تدرج قطري ناعم</option>
                        <option value="soft" {{ old('theme_bg_style', $current['bg_style']) === 'soft' ? 'selected' : '' }}>لون هادئ مدمج</option>
                        <option value="solid" {{ old('theme_bg_style', $current['bg_style']) === 'solid' ? 'selected' : '' }}>خلفية صافية بسيطة</option>
                    </select>
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="px-6 py-3 rounded-xl text-white font-bold text-sm shadow" style="background: var(--theme-primary);">
                    حفظ التعديلات
                </button>
            </div>
        </form>
    </div>

    <script>
        function hexToRgb(hex) {
            hex = hex.replace('#', '');
            if (hex.length !== 6) return '22, 163, 74';
            return `${parseInt(hex.slice(0,2),16)}, ${parseInt(hex.slice(2,4),16)}, ${parseInt(hex.slice(4,6),16)}`;
        }
        function applyPreset(p, s, a, bg) {
            primaryPicker.value = p; primaryHex.value = p;
            secondaryPicker.value = s; secondaryHex.value = s;
            accentPicker.value = a; accentHex.value = a;
            bgStyleSelector.value = bg;
            syncPreview();
        }
        function syncHex(k) {
            const hexEl = document.getElementById(k + 'Hex');
            const pickEl = document.getElementById(k + 'Picker');
            if (/^#[0-9a-fA-F]{6}$/.test(hexEl.value.trim())) {
                pickEl.value = hexEl.value.trim();
                syncPreview();
            }
        }
        function syncPreview() {
            const p = primaryPicker.value, s = secondaryPicker.value, a = accentPicker.value;
            primaryHex.value = p; secondaryHex.value = s; accentHex.value = a;
            const pRgb = hexToRgb(p), sRgb = hexToRgb(s), aRgb = hexToRgb(a);
            document.documentElement.style.setProperty('--theme-primary', p);
            document.documentElement.style.setProperty('--theme-secondary', s);
            document.documentElement.style.setProperty('--theme-accent', a);
            const bg = bgStyleSelector.value;
            let bgCss = '#f8fafc';
            if (bg === 'mesh') bgCss = `radial-gradient(at 0% 0%, rgba(${pRgb}, 0.14) 0px, transparent 52%), radial-gradient(at 100% 0%, rgba(${sRgb}, 0.14) 0px, transparent 52%), radial-gradient(at 100% 100%, rgba(${aRgb}, 0.10) 0px, transparent 50%), #f8fafc`;
            else if (bg === 'gradient') bgCss = `linear-gradient(135deg, rgba(${pRgb}, 0.11) 0%, #f8fafc 48%, rgba(${sRgb}, 0.12) 100%)`;
            else if (bg === 'soft') bgCss = `color-mix(in srgb, ${p} 6%, #f8fafc)`;
            document.body.style.setProperty('background', bgCss, 'important');

            const opt = fontSelector.options[fontSelector.selectedIndex];
            let link = document.getElementById('live-font-css');
            if (!link) { link = document.createElement('link'); link.id = 'live-font-css'; link.rel = 'stylesheet'; document.head.appendChild(link); }
            link.href = opt.dataset.url;
            document.body.style.setProperty('font-family', opt.dataset.family, 'important');
        }
    </script>
@include('partials.theme-toggle')
@include('partials.rain')
</body>
</html>
