<?php

use App\Http\Middleware\RoleMiddleware;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Route;

Route::get('/gym/activity', function () {
    return view('gym.activity', ['logs' => ActivityLog::latest('id')->paginate(20)]);
})->middleware(['web', 'auth', RoleMiddleware::class . ':super_admin,sub_admin,admin', 'can:staff.manage'])->name('gym.activity');
