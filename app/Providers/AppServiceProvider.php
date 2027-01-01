<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
    }

    public function boot(): void
    {
        app()->setFallbackLocale('ar');
        \App\Support\ActivityRecorder::register();

        try {
            app()->setLocale(Setting::get('locale', 'ar'));
        } catch (\Throwable $e) {
        }

        Gate::before(function ($user, $ability) {
            $allowed = config('permissions.roles.' . $user->role, []);

            if (in_array('*', $allowed, true)) {
                return true;
            }

            return in_array($ability, $allowed, true) ? true : null;
        });
    }
}
