<?php

namespace App\Http\Middleware;

use App\Models\Setting;
use Closure;
use Illuminate\Http\Request;

class ColorScheme
{
    public const GREEN = ['16a34a', '22c55e', '15803d', '86efac', '4ade80'];

    public const SCHEMES = [
        'green' => self::GREEN,
        'red' => ['dc2626', 'ef4444', 'b91c1c', 'fca5a5', 'f87171'],
        'blue' => ['2563eb', '3b82f6', '1d4ed8', '93c5fd', '60a5fa'],
        'purple' => ['7c3aed', '8b5cf6', '6d28d9', 'c4b5fd', 'a78bfa'],
        'orange' => ['ea580c', 'f97316', 'c2410c', 'fdba74', 'fb923c'],
    ];

    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        if (! str_contains((string) $response->headers->get('Content-Type'), 'text/html') || ! is_string($response->getContent())) {
            return $response;
        }

        $scheme = Setting::get('color_scheme', 'green');

        if ($scheme !== 'green' && isset(self::SCHEMES[$scheme])) {
            $response->setContent(self::recolor($response->getContent(), self::SCHEMES[$scheme]));
        }

        return $response;
    }

    public static function recolor(string $html, array $colors): string
    {
        foreach (self::GREEN as $i => $green) {
            foreach (['#', '%23', '0x'] as $prefix) {
                $html = str_ireplace($prefix . $green, $prefix . $colors[$i], $html);
            }

            $from = array_map('hexdec', str_split($green, 2));
            $to = implode(', ', array_map('hexdec', str_split($colors[$i], 2)));
            $html = preg_replace('/(?<!\d)' . implode('\s*,\s*', $from) . '(?!\d)/', $to, $html);
        }

        return $html;
    }
}
