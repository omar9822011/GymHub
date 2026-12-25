<?php

use App\Http\Controllers\ThemeSettingsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::get('/gym/settings/appearance', [ThemeSettingsController::class, 'edit'])->name('gym.settings.appearance');
    Route::get('/settings/theme', [ThemeSettingsController::class, 'edit'])->name('settings.theme.edit');
    Route::post('/settings/theme', [ThemeSettingsController::class, 'update'])->name('settings.theme.update');
    Route::post('/settings/theme/reset', [ThemeSettingsController::class, 'reset'])->name('settings.theme.reset');
});
