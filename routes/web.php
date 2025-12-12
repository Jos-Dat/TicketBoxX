<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\EventController;
use App\Http\Controllers\SeatController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\EventAdminController;
use App\Http\Controllers\Admin\RegistrationAdminController;
use App\Http\Controllers\Admin\SeatAdminController;
use App\Http\Controllers\Admin\SettingsAdminController;
use App\Http\Controllers\Admin\UserAdminController;
use App\Http\Controllers\Admin\CheckinAdminController;
use App\Http\Controllers\Admin\TicketTypeAdminController;
use App\Http\Controllers\Admin\SeatMapController;
use App\Http\Controllers\Admin\SeatTemplateController;


// Public
Route::get('/', function () {
    return view('welcome');
})->name('home');
// events listing / show are already in your project
Route::get('/events', [EventController::class, 'index'])->name('events.index');
Route::get('/events/{slug}', [EventController::class, 'show'])->name('events.show');
Route::get('/events/{id}/seatmap', [EventController::class, 'seatmap'])->name('events.seatmap');

// seat lock/unlock (AJAX)
Route::post('/seats/lock', [SeatController::class, 'lock'])->name('seats.lock');
Route::post('/seats/unlock', [SeatController::class, 'unlock'])->name('seats.unlock');
Route::get('/events/{event}/checkout', [OrderController::class, 'checkout'])->name('orders.checkout');
// Checkout (user pressed "Buy" on event page and selected tickets/seats)
Route::post('/events/{event}/checkout', [OrderController::class, 'checkout'])->name('orders.checkout');

// Create order -> redirect to payment
Route::post('/orders/create', [OrderController::class, 'create'])->name('orders.create');

// Order success (after payment or mock)
Route::get('/orders/{order}/success', [OrderController::class, 'success'])->name('orders.success');

// Payment start & callbacks
Route::post('/payment/{order}/start', [PaymentController::class, 'start'])->name('payment.start');
Route::post('/payment/momo/notify', [PaymentController::class, 'momoNotify'])->name('payment.momo_notify');
Route::get('/payment/vnpay/return', [PaymentController::class, 'vnpayReturn'])->name('payment.vnpay_return');

// download ticket file
Route::get('/tickets/{ticket}/download', function ($ticketId) {
    $ticket = \App\Models\Ticket::findOrFail($ticketId);
    if (!Storage::exists($ticket->pdf_path)) abort(404);
    return response()->download(storage_path('app/' . $ticket->pdf_path));
})->name('tickets.download');


// registration
Route::get('/events/{id}/register', [RegistrationController::class, 'create'])->name('registrations.create');
Route::post('/events/{id}/register', [RegistrationController::class, 'store'])->name('registrations.store');
Route::get('/registrations/success/{ticket}', [RegistrationController::class, 'success'])->name('registrations.success');

Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

// Admin routes
Route::middleware(['web', 'auth', 'is_admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [AdminController::class, 'dashboard'])
            ->name('dashboard');

        // Events CRUD
        Route::resource('events', EventAdminController::class);
    // template CRUD
    Route::get('templates', [SeatTemplateController::class, 'index'])->name('templates.index');
    Route::get('templates/create', [SeatTemplateController::class, 'create'])->name('templates.create');
    Route::post('templates', [SeatTemplateController::class, 'store'])->name('templates.store');
    Route::get('templates/{template}', [SeatTemplateController::class, 'show'])->name('templates.show');

    Route::get('templates/{template}/areas', [SeatTemplateController::class, 'areas'])->name('templates.areas');


    // apply template to event (POST)
    Route::post('templates/{template}/apply/{event}', [SeatTemplateController::class, 'applyToEvent'])
        ->name('templates.apply');


    // Registration
    Route::get('/registrations', [RegistrationAdminController::class, 'index'])
            ->name('registrations.index');
        Route::get('/registrations/{registration}', [RegistrationAdminController::class, 'show'])
            ->name('registrations.show');
            

    Route::prefix('events/{event}/ticket-types')->group(function () {

        Route::get('/', [TicketTypeAdminController::class, 'index'])->name('tickettypes.index');

        Route::get('/create', [TicketTypeAdminController::class, 'create']) ->name('tickettypes.create');

        Route::post('/', [TicketTypeAdminController::class, 'store'])->name('tickettypes.store');
        Route::get('/{ticketType}/edit', [TicketTypeAdminController::class, 'edit'])->name('tickettypes.edit');

        Route::put('/{ticketType}', [TicketTypeAdminController::class, 'update'])->name('tickettypes.update');

        Route::delete('/{ticketType}', [TicketTypeAdminController::class, 'destroy'])->name('tickettypes.destroy');
    });
    Route::get('/events/{event}/seats', [SeatAdminController::class, 'index'])->name('seats.index');
    Route::get('/events/{event}/seats/create', [SeatAdminController::class, 'create'])->name('seats.create');

    Route::post('/events/{event}/seats/import', [SeatAdminController::class, 'import'])->name('seats.import');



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





// seat AJAX
Route::post('/seats/lock', [SeatController::class, 'lock'])->name('seats.lock');
Route::post('/seats/unlock', [SeatController::class, 'unlock'])->name('seats.unlock');


// // staff checkin API
// Route::post('/api/checkin', function (\Illuminate\Http\Request $req) {
//     $qr = $req->get('qr');
//     $ticket = \App\Models\Ticket::where('qr_code', $qr)->first();
//     if (!$ticket) return response()->json(['ok' => false, 'msg' => 'Vé không hợp lệ'], 404);
//     if ($ticket->checked_in_at) {
//         \App\Models\StaffLog::create([
//             'staff_id' => auth()->id() ?? null,
//             'ticket_id' => $ticket->id,
//             'scanned_at' => now(),
//             'status' => 'duplicate',
//             'raw_qr' => $qr,
//         ]);
//         return response()->json(['ok' => false, 'msg' => 'Vé đã check-in'], 409);
//     }
//     $ticket->checked_in_at = now();
//     $ticket->save();
//     \App\Models\StaffLog::create([
//         'staff_id' => auth()->id() ?? null,
//         'ticket_id' => $ticket->id,
//         'scanned_at' => now(),
//         'status' => 'success',
//         'raw_qr' => $qr,
//     ]);
//     return response()->json(['ok' => true, 'msg' => 'Check-in thành công']);
// })->name('api.checkin');
// payment
Route::get('/orders/{order}/pay', [PaymentController::class, 'start'])->name('payment.start');
Route::post('/payment/momo/notify', [PaymentController::class, 'momoNotify'])->name('payment.momo_notify');
Route::get('/payment/vnpay/return', [PaymentController::class, 'vnpayReturn'])->name('payment.vnpay_return');

require __DIR__.'/auth.php';