<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
        then: function () {
            $themeRoutes = base_path('routes/theme.php');

            if (is_file($themeRoutes)) {
                Route::middleware('web')->group($themeRoutes);
            }

            if (! Route::has('settings.theme.reset')) {
                Route::middleware('web')
                    ->post('/gym/settings/theme/reset', function () {
                        session()->forget(['theme', 'theme_colors', 'font', 'background']);

                        return back()->with('status', 'Theme reset.');
                    })
                    ->name('settings.theme.reset');
            }
        },
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->trustProxies(at: '*');
        $middleware->web(append: [\App\Http\Middleware\ColorScheme::class]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn(Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
