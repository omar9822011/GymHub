<?php

namespace App\Services;

use App\Models\Setting;

class ThemeService
{
    public static function availableFonts(): array
    {
        return [
            'cairo' => [
                'label' => 'Cairo (عصري ومتوازن)',
                'family' => "'Cairo', 'Poppins', sans-serif",
                'google_url' => 'https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&family=Poppins:wght@400;500;600;700&display=swap',
            ],
            'tajawal' => [
                'label' => 'Tajawal (نظيف وواضح)',
                'family' => "'Tajawal', 'Inter', sans-serif",
                'google_url' => 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Tajawal:wght@400;500;700;800&display=swap',
            ],
            'ibm_plex' => [
                'label' => 'IBM Plex Sans Arabic (تقني واحترافي)',
                'family' => "'IBM Plex Sans Arabic', 'IBM Plex Sans', sans-serif",
                'google_url' => 'https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&family=IBM+Plex+Sans:wght@400;500;600;700&display=swap',
            ],
            'almarai' => [
                'label' => 'Almarai (حديث وجريء)',
                'family' => "'Almarai', 'Inter', sans-serif",
                'google_url' => 'https://fonts.googleapis.com/css2?family=Almarai:wght@400;700;800&family=Inter:wght@400;500;600;700&display=swap',
            ],
            'alexandria' => [
                'label' => 'Alexandria (هندسي مرن)',
                'family' => "'Alexandria', 'Inter', sans-serif",
                'google_url' => 'https://fonts.googleapis.com/css2?family=Alexandria:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap',
            ],
            'noto_kufi' => [
                'label' => 'Noto Kufi Arabic (كوفي رياضي)',
                'family' => "'Noto Kufi Arabic', 'Space Grotesk', sans-serif",
                'google_url' => 'https://fonts.googleapis.com/css2?family=Noto+Kufi+Arabic:wght@400;500;600;700;800&family=Space+Grotesk:wght@400;500;600;700&display=swap',
            ],
        ];
    }

    public static function presets(): array
    {
        return [
            'gym_emerald' => [
                'name' => 'أخضر النادي الرياضي',
                'primary' => '#16a34a',
                'secondary' => '#0d9488',
                'accent' => '#22c55e',
                'bg_style' => 'mesh',
            ],
            'electric_indigo' => [
                'name' => 'أزرق حديث',
                'primary' => '#4f46e5',
                'secondary' => '#06b6d4',
                'accent' => '#f59e0b',
                'bg_style' => 'mesh',
            ],
            'power_crimson' => [
                'name' => 'أحمر القوة',
                'primary' => '#dc2626',
                'secondary' => '#f97316',
                'accent' => '#eab308',
                'bg_style' => 'mesh',
            ],
            'royal_gold' => [
                'name' => 'ذهبي فاخر',
                'primary' => '#d97706',
                'secondary' => '#b45309',
                'accent' => '#38bdf8',
                'bg_style' => 'gradient',
            ],
            'neon_volt' => [
                'name' => 'نيون رياضي',
                'primary' => '#7c3aed',
                'secondary' => '#ec4899',
                'accent' => '#22c55e',
                'bg_style' => 'mesh',
            ],
        ];
    }

    public static function current(): array
    {
        $fonts = self::availableFonts();
        $fontKey = Setting::get('theme_font', 'cairo');
        if (!isset($fonts[$fontKey])) {
            $fontKey = 'cairo';
        }

        $primary = self::sanitizeHex(Setting::get('theme_primary_color', '#16a34a'), '#16a34a');
        $secondary = self::sanitizeHex(Setting::get('theme_secondary_color', '#0d9488'), '#0d9488');
        $accent = self::sanitizeHex(Setting::get('theme_accent_color', '#22c55e'), '#22c55e');
        $bgStyle = Setting::get('theme_bg_style', 'mesh');

        return [
            'font_key' => $fontKey,
            'font_family' => $fonts[$fontKey]['family'],
            'font_url' => $fonts[$fontKey]['google_url'],
            'primary' => $primary,
            'primary_rgb' => self::hexToRgb($primary),
            'primary_dark' => self::adjustBrightness($primary, -22),
            'primary_light' => self::adjustBrightness($primary, 32),
            'secondary' => $secondary,
            'secondary_rgb' => self::hexToRgb($secondary),
            'accent' => $accent,
            'accent_rgb' => self::hexToRgb($accent),
            'bg_style' => in_array($bgStyle, ['mesh', 'gradient', 'soft', 'solid'], true) ? $bgStyle : 'mesh',
        ];
    }

    public static function sanitizeHex(?string $hex, string $fallback): string
    {
        if (!$hex) {
            return $fallback;
        }
        $hex = trim($hex);
        if (preg_match('/^#[0-9a-fA-F]{6}$/', $hex)) {
            return strtolower($hex);
        }
        return $fallback;
    }

    public static function hexToRgb(string $hex): string
    {
        $hex = ltrim($hex, '#');
        if (strlen($hex) !== 6) {
            return '22, 163, 74';
        }
        return sprintf(
            '%d, %d, %d',
            hexdec(substr($hex, 0, 2)),
            hexdec(substr($hex, 2, 2)),
            hexdec(substr($hex, 4, 2))
        );
    }

    public static function adjustBrightness(string $hex, int $steps): string
    {
        $steps = max(-255, min(255, $steps));
        $hex = ltrim($hex, '#');
        $r = max(0, min(255, hexdec(substr($hex, 0, 2)) + $steps));
        $g = max(0, min(255, hexdec(substr($hex, 2, 2)) + $steps));
        $b = max(0, min(255, hexdec(substr($hex, 4, 2)) + $steps));
        return sprintf('#%02x%02x%02x', $r, $g, $b);
    }

    public static function renderHeadTags(): string
    {
        $t = self::current();

        $lightBgCss = match ($t['bg_style']) {
            'gradient' => "linear-gradient(135deg, rgba({$t['primary_rgb']}, 0.11) 0%, #f8fafc 48%, rgba({$t['secondary_rgb']}, 0.12) 100%)",
            'soft' => "color-mix(in srgb, {$t['primary']} 6%, #f8fafc)",
            'solid' => "#f8fafc",
            default => "radial-gradient(at 0% 0%, rgba({$t['primary_rgb']}, 0.14) 0px, transparent 52%),
                        radial-gradient(at 100% 0%, rgba({$t['secondary_rgb']}, 0.14) 0px, transparent 52%),
                        radial-gradient(at 100% 100%, rgba({$t['accent_rgb']}, 0.10) 0px, transparent 50%),
                        #f8fafc",
        };

        $darkBgCss = match ($t['bg_style']) {
            'gradient' => "linear-gradient(135deg, rgba({$t['primary_rgb']}, 0.22) 0%, #090d16 50%, rgba({$t['secondary_rgb']}, 0.18) 100%)",
            'soft' => "#0b1120",
            'solid' => "#090d16",
            default => "radial-gradient(at 0% 0%, rgba({$t['primary_rgb']}, 0.25) 0px, transparent 55%),
                        radial-gradient(at 100% 0%, rgba({$t['secondary_rgb']}, 0.20) 0px, transparent 55%),
                        radial-gradient(at 50% 100%, rgba({$t['accent_rgb']}, 0.13) 0px, transparent 55%),
                        #090d16",
        };

        $fontUrl = htmlspecialchars($t['font_url'], ENT_QUOTES, 'UTF-8');

        return <<<HTML
<!-- GymHub Dynamic Theme, Font & Harmonized Background -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="{$fontUrl}" rel="stylesheet">
<style id="gymhub-dynamic-theme">
    :root {
        --theme-primary: {$t['primary']};
        --theme-primary-rgb: {$t['primary_rgb']};
        --theme-primary-dark: {$t['primary_dark']};
        --theme-primary-light: {$t['primary_light']};
        --theme-secondary: {$t['secondary']};
        --theme-secondary-rgb: {$t['secondary_rgb']};
        --theme-accent: {$t['accent']};
        --theme-accent-rgb: {$t['accent_rgb']};
        --theme-font: {$t['font_family']};
        --theme-bg-light: {$lightBgCss};
        --theme-bg-dark: {$darkBgCss};

        --bs-primary: {$t['primary']};
        --bs-primary-rgb: {$t['primary_rgb']};
        --bs-secondary: {$t['secondary']};
        --bs-secondary-rgb: {$t['secondary_rgb']};
        --bs-font-sans-serif: {$t['font_family']};
        --bs-body-font-family: {$t['font_family']};
    }

    html, body {
        font-family: var(--theme-font) !important;
    }

    body {
        background: var(--theme-bg-light) !important;
        background-attachment: fixed !important;
        min-height: 100vh;
    }

    html.dark body,
    body.dark,
    [data-bs-theme="dark"] body,
    [data-theme="dark"] body {
        background: var(--theme-bg-dark) !important;
        background-attachment: fixed !important;
    }

    .btn-primary,
    .bg-emerald-600,
    .bg-indigo-600,
    .bg-blue-600 {
        background-color: var(--theme-primary) !important;
        border-color: var(--theme-primary) !important;
    }
    .btn-primary:hover,
    .hover\:bg-emerald-700:hover,
    .hover\:bg-indigo-700:hover,
    .hover\:bg-blue-700:hover {
        background-color: var(--theme-primary-dark) !important;
        border-color: var(--theme-primary-dark) !important;
    }
    .text-primary,
    .text-emerald-500,
    .text-emerald-600,
    .text-indigo-600,
    .text-blue-600 {
        color: var(--theme-primary) !important;
    }
    .border-primary,
    .border-emerald-600,
    .border-indigo-600,
    .border-blue-600 {
        border-color: var(--theme-primary) !important;
    }
</style>
HTML;
    }
}
