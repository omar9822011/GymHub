<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EquipmentController;
use App\Http\Controllers\GymClassController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MemberAccountController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\MemberPortalController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\TrainerController;
use App\Http\Controllers\WorkoutPlanController;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:5,1');
    Route::get('/register', [RegisterController::class, 'showForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register'])->middleware('throttle:10,1');
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::middleware('auth')->get('/panel', function () {
    return redirect(match (auth()->user()->role) {
        'member' => '/me',
        'receptionist' => '/reception',
        default => '/gym',
    });
})->name('panel');

Route::middleware(['auth', RoleMiddleware::class . ':member'])->prefix('me')->name('portal.')->group(function () {
    Route::get('/', [MemberPortalController::class, 'home'])->name('home');
    Route::get('/classes', [MemberPortalController::class, 'classes'])->name('classes');
    Route::post('/classes/{class}/book', [MemberPortalController::class, 'book'])->name('classes.book');
    Route::delete('/classes/{class}', [MemberPortalController::class, 'cancel'])->name('classes.cancel');
    Route::get('/workouts', [MemberPortalController::class, 'workouts'])->name('workouts');
    Route::get('/payments', [MemberPortalController::class, 'payments'])->name('payments');
    Route::post('/profile', [MemberPortalController::class, 'completeProfile'])->name('profile');
});

Route::middleware(['auth', RoleMiddleware::class . ':super_admin,sub_admin,admin'])->group(function () {
    Route::redirect('/dashboard', '/gym');

    Route::get('/reception', [\App\Http\Controllers\ReceptionController::class, 'index'])->middleware('can:members.view')->name('gym.reception');
    Route::post('/reception/{member}/check-in', [\App\Http\Controllers\ReceptionController::class, 'checkIn'])->middleware('can:members.view')->name('gym.reception.checkin');
    Route::put('/reception/{attendance}/check-out', [\App\Http\Controllers\ReceptionController::class, 'checkOut'])->middleware('can:members.view')->name('gym.reception.checkout');

    Route::get('/gym', [DashboardController::class, 'index'])->middleware('can:dashboard.view')->name('gym.dashboard');

    Route::get('/gym/members', [MemberController::class, 'index'])->middleware('can:members.view')->name('gym.members');
    Route::get('/gym/members/{member}/pdf', \App\Http\Controllers\MemberPdfController::class)->middleware('can:members.view')->name('gym.members.pdf');
    Route::get('/gym/members/export', [\App\Http\Controllers\MemberExcelController::class, 'export'])->middleware('can:members.view')->name('gym.members.export');
    Route::post('/gym/members/import', [\App\Http\Controllers\MemberExcelController::class, 'import'])->middleware('can:members.edit')->name('gym.members.import');
    Route::post('/gym/notifications/read', function () {
        auth()->user()->unreadNotifications->markAsRead();
        return back();
    })->name('gym.notifications.read');
    Route::get('/gym/members/create', [MemberController::class, 'create'])->middleware('can:members.edit')->name('gym.members.create');
    Route::post('/gym/members', [MemberController::class, 'store'])->middleware('can:members.edit')->name('gym.members.store');
    Route::get('/gym/members/{member}/edit', [MemberController::class, 'edit'])->middleware('can:members.edit')->name('gym.members.edit');
    Route::put('/gym/members/{member}', [MemberController::class, 'update'])->middleware('can:members.edit')->name('gym.members.update');
    Route::delete('/gym/members/{member}', [MemberController::class, 'destroy'])->middleware('can:members.delete')->name('gym.members.destroy');
    Route::post('/gym/members/{member}/account', [MemberAccountController::class, 'save'])->middleware('can:accounts.manage')->name('gym.members.account');
    Route::delete('/gym/members/{member}/account', [MemberAccountController::class, 'destroy'])->middleware('can:accounts.manage')->name('gym.members.account.destroy');

    Route::get('/gym/subscriptions', [SubscriptionController::class, 'index'])->middleware('can:subscriptions.view')->name('gym.subscriptions');
    Route::get('/gym/subscriptions/create', [SubscriptionController::class, 'create'])->middleware('can:subscriptions.edit')->name('gym.subscriptions.create');
    Route::post('/gym/subscriptions', [SubscriptionController::class, 'store'])->middleware('can:subscriptions.edit')->name('gym.subscriptions.store');
    Route::get('/gym/subscriptions/{subscription}/edit', [SubscriptionController::class, 'edit'])->middleware('can:subscriptions.edit')->name('gym.subscriptions.edit');
    Route::put('/gym/subscriptions/{subscription}', [SubscriptionController::class, 'update'])->middleware('can:subscriptions.edit')->name('gym.subscriptions.update');
    Route::delete('/gym/subscriptions/{subscription}', [SubscriptionController::class, 'destroy'])->middleware('can:subscriptions.delete')->name('gym.subscriptions.destroy');
    Route::post('/gym/subscriptions/{subscription}/renew', [SubscriptionController::class, 'renew'])->middleware('can:subscriptions.edit')->name('gym.subscriptions.renew');

    Route::get('/gym/classes', [GymClassController::class, 'index'])->middleware('can:classes.view')->name('gym.classes');
    Route::get('/gym/classes/create', [GymClassController::class, 'create'])->middleware('can:classes.edit')->name('gym.classes.create');
    Route::post('/gym/classes', [GymClassController::class, 'store'])->middleware('can:classes.edit')->name('gym.classes.store');
    Route::get('/gym/classes/{class}/edit', [GymClassController::class, 'edit'])->middleware('can:classes.edit')->name('gym.classes.edit');
    Route::put('/gym/classes/{class}', [GymClassController::class, 'update'])->middleware('can:classes.edit')->name('gym.classes.update');
    Route::delete('/gym/classes/{class}', [GymClassController::class, 'destroy'])->middleware('can:classes.delete')->name('gym.classes.destroy');

    Route::get('/gym/trainers', [TrainerController::class, 'index'])->middleware('can:trainers.view')->name('gym.trainers');
    Route::get('/gym/trainers/create', [TrainerController::class, 'create'])->middleware('can:trainers.edit')->name('gym.trainers.create');
    Route::post('/gym/trainers', [TrainerController::class, 'store'])->middleware('can:trainers.edit')->name('gym.trainers.store');
    Route::get('/gym/trainers/{trainer}/edit', [TrainerController::class, 'edit'])->middleware('can:trainers.edit')->name('gym.trainers.edit');
    Route::put('/gym/trainers/{trainer}', [TrainerController::class, 'update'])->middleware('can:trainers.edit')->name('gym.trainers.update');
    Route::delete('/gym/trainers/{trainer}', [TrainerController::class, 'destroy'])->middleware('can:trainers.delete')->name('gym.trainers.destroy');

    Route::get('/gym/workouts', [WorkoutPlanController::class, 'index'])->middleware('can:workouts.view')->name('gym.workouts');
    Route::get('/gym/workouts/create', [WorkoutPlanController::class, 'create'])->middleware('can:workouts.edit')->name('gym.workouts.create');
    Route::post('/gym/workouts', [WorkoutPlanController::class, 'store'])->middleware('can:workouts.edit')->name('gym.workouts.store');
    Route::get('/gym/workouts/{plan}/edit', [WorkoutPlanController::class, 'edit'])->middleware('can:workouts.edit')->name('gym.workouts.edit');
    Route::put('/gym/workouts/{plan}', [WorkoutPlanController::class, 'update'])->middleware('can:workouts.edit')->name('gym.workouts.update');
    Route::delete('/gym/workouts/{plan}', [WorkoutPlanController::class, 'destroy'])->middleware('can:workouts.delete')->name('gym.workouts.destroy');

    Route::get('/gym/equipment', [EquipmentController::class, 'index'])->middleware('can:equipment.view')->name('gym.equipment');
    Route::get('/gym/equipment/create', [EquipmentController::class, 'create'])->middleware('can:equipment.edit')->name('gym.equipment.create');
    Route::post('/gym/equipment', [EquipmentController::class, 'store'])->middleware('can:equipment.edit')->name('gym.equipment.store');
    Route::get('/gym/equipment/{item}/edit', [EquipmentController::class, 'edit'])->middleware('can:equipment.edit')->name('gym.equipment.edit');
    Route::put('/gym/equipment/{item}', [EquipmentController::class, 'update'])->middleware('can:equipment.edit')->name('gym.equipment.update');
    Route::delete('/gym/equipment/{item}', [EquipmentController::class, 'destroy'])->middleware('can:equipment.delete')->name('gym.equipment.destroy');

    Route::get('/gym/payments', [PaymentController::class, 'index'])->middleware('can:payments.view')->name('gym.payments');
    Route::get('/gym/payments/create', [PaymentController::class, 'create'])->middleware('can:payments.edit')->name('gym.payments.create');
    Route::post('/gym/payments', [PaymentController::class, 'store'])->middleware('can:payments.edit')->name('gym.payments.store');
    Route::get('/gym/payments/{payment}/edit', [PaymentController::class, 'edit'])->middleware('can:payments.edit')->name('gym.payments.edit');
    Route::put('/gym/payments/{payment}', [PaymentController::class, 'update'])->middleware('can:payments.edit')->name('gym.payments.update');
    Route::delete('/gym/payments/{payment}', [PaymentController::class, 'destroy'])->middleware('can:payments.delete')->name('gym.payments.destroy');

    Route::get('/gym/staff', [StaffController::class, 'index'])->middleware('can:staff.manage')->name('gym.staff');
    Route::get('/gym/staff/create', [StaffController::class, 'create'])->middleware('can:staff.manage')->name('gym.staff.create');
    Route::post('/gym/staff', [StaffController::class, 'store'])->middleware('can:staff.manage')->name('gym.staff.store');
    Route::get('/gym/staff/{user}/edit', [StaffController::class, 'edit'])->middleware('can:staff.manage')->name('gym.staff.edit');
    Route::put('/gym/staff/{user}', [StaffController::class, 'update'])->middleware('can:staff.manage')->name('gym.staff.update');
    Route::delete('/gym/staff/{user}', [StaffController::class, 'destroy'])->middleware('can:staff.manage')->name('gym.staff.destroy');

    Route::get('/gym/settings', [SettingController::class, 'index'])->middleware('can:settings.manage')->name('gym.settings');
    Route::put('/gym/settings', [SettingController::class, 'update'])->middleware('can:settings.manage')->name('gym.settings.update');
    Route::put('/gym/appearance', function (\Illuminate\Http\Request $request) {
        $data = $request->validate(['color_scheme' => ['required', 'in:green,red,blue,purple,orange']]);
        \App\Models\Setting::set('color_scheme', $data['color_scheme']);

        return redirect()->route('gym.settings');
    })->middleware('can:settings.manage')->name('gym.colors.update');
    Route::put('/gym/plans', [\App\Http\Controllers\PlanController::class, 'update'])->middleware('can:settings.manage')->name('gym.plans.update');
});


Route::get('/gym/expiring', function () {
    $limit = today()->addDays(7);
    $subs = \App\Models\Subscription::with(['member', 'membershipPlan'])
        ->whereDate('end_date', '>=', today())
        ->whereDate('end_date', '<=', $limit)
        ->where('status', '!=', 'cancelled')
        ->whereDoesntHave('member.subscriptions', fn ($q) => $q->whereDate('end_date', '>', $limit)->where('status', '!=', 'cancelled'))
        ->orderBy('end_date')
        ->get();

    return view('gym.expiring', compact('subs'));
})->middleware(['auth', \App\Http\Middleware\RoleMiddleware::class . ':super_admin,sub_admin,admin', 'can:subscriptions.view'])->name('gym.expiring');

require __DIR__ . '/password.php';

require __DIR__ . '/activity.php';
