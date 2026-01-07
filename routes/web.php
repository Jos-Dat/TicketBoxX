<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EventController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EventAdminController;
use App\Http\Controllers\Admin\RegistrationAdminController;
use App\Http\Controllers\Admin\SettingsAdminController;
use App\Http\Controllers\Admin\UserAdminController;
use App\Http\Controllers\Admin\CheckinAdminController;
use App\Http\Controllers\Admin\SeatMapController; 
use App\Http\Controllers\Api\SeatApiController;
use App\Http\Controllers\Api\CheckoutController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\CheckinController;



Route::middleware('auth', 'verified')->group(function () {
    Route::post('/events/{event}/seats/{seatId}/hold', [SeatApiController::class, 'hold']);
    Route::post('/events/{event}/seats/{seatId}/release', [SeatApiController::class, 'release']);
    
    Route::post('/events/{event}/checkout', [CheckoutController::class, 'checkout'])->name('checkout.api');
    Route::get('/orders/{order}/confirm', [OrderController::class, 'confirm'])->name('orders.confirm');
 
    Route::post('/orders/{order}/confirm', [OrderController::class, 'confirmSubmit'])->name('orders.confirm.submit');

    Route::get('/orders/{order}/pay', [OrderController::class, 'pay'])->name('orders.pay');

    Route::get('/', [EventController::class, 'index'])->name('events.index');
    

    Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/');
})->middleware('auth');
});
Route::get('/vnpay-return', [PaymentController::class, 'vnpayReturn']);
Route::get('/orders/{order}/success', [OrderController::class, 'success'])->name('orders.success');
Route::get('/orders/{order}', [OrderController::class, 'show']) ->name('orders.show');

Route::get('/', [EventController::class, 'index']) ->name('events.index');

Route::get('/events', [EventController::class, 'index'])->name('events.index');
Route::get('/events/{slug}', [EventController::class, 'show'])->name('events.show');
Route::get('/events/{slug}/seatmap', [EventController::class, 'seatmap'])->name('events.seatmap');

// Seat realtime
Route::post('/seats/lock', [SeatApiController::class, 'lock'])->name('seats.lock');
Route::post('/seats/unlock', [SeatApiController::class, 'unlock'])->name('seats.unlock');

Route::middleware(['auth', 'staff_or_admin'])
    ->prefix('staff')
    ->group(function () {
        Route::get('/checkin', [CheckinController::class, 'index'])->name('staff.checkin');
        Route::post('/checkin/verify', [CheckinController::class, 'verify'])->name('staff.checkin.verify');
    });

// Admin routes
Route::middleware(['web', 'auth', 'staff_or_admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');
        Route::resource('events', EventAdminController::class);
        Route::get('/events/{event}/dashboard',[DashboardController::class, 'event'])->name('events.dashboard');

    // Route::get('/registrations', [RegistrationAdminController::class, 'index'])
    //         ->name('registrations.index');
    //     Route::get('/registrations/{registration}', [RegistrationAdminController::class, 'show'])
    //         ->name('registrations.show');
    // upload SVG
    Route::prefix('events/{event}')->group(function () {
        Route::get('/seatmap', [SeatMapController::class, 'index'])
            ->name('seatmap.index');

        Route::get('/seatmap/upload', [SeatMapController::class, 'uploadForm'])
            ->name('seatmap.uploadForm');

        Route::post('/seatmap/upload', [SeatMapController::class, 'upload'])
            ->name('seatmap.upload');

        Route::post('/seatmap/parse', [SeatMapController::class, 'parse'])
            ->name('seatmap.parse');

        Route::post('/seatmap/sections/{section}/price',[SeatMapController::class, 'updateSectionPrice'])->name('seatmap.updateSectionPrice');
    });

        // Users
        Route::get('/users', [UserAdminController::class, 'index'])->name('users.index');
        Route::get('/users/create', [UserAdminController::class, 'create'])->name('users.create');
        Route::post('/users', [UserAdminController::class, 'store'])->name('users.store');
        Route::get('/users/{user}/edit', [UserAdminController::class, 'edit'])->name('users.edit');
        Route::put('/users/{user}', [UserAdminController::class, 'update'])->name('users.update');
        Route::put('/users/{user}/role', [UserAdminController::class, 'updateRole'])->name('users.updateRole');
        Route::delete('/users/{user}', [UserAdminController::class, 'destroy'])->name('users.destroy');

        // Settings
        Route::get('/settings', [SettingsAdminController::class, 'settings'])->name('settings');
        Route::post('/settings', [SettingsAdminController::class, 'settings']);

        // Checkin
        Route::get('/checkin', [CheckinAdminController::class, 'index'])->name('checkin.index');
        Route::post('/checkin/{ticket}', [CheckinAdminController::class, 'xacnhanCheckin'])->name('checkin.xacnhan');
    });
    
// payment
Route::get('/orders/{order}/pay', [PaymentController::class, 'start'])->name('payment.start');
Route::get('/payment/vnpay/return', [PaymentController::class, 'vnpayReturn'])->name('payment.vnpay_return');

require __DIR__.'/auth.php';