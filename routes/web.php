<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\SubscriptionReminderController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Subscriptions
    Route::resource('subscriptions', SubscriptionController::class);

    // Vendors
    Route::resource('vendors', VendorController::class);

    // Reminders
    Route::post('/subscriptions/{subscription}/reminder', [SubscriptionReminderController::class, 'store'])
        ->name('reminders.store');
    Route::delete('/reminders/{reminder}', [SubscriptionReminderController::class, 'destroy'])
        ->name('reminders.destroy');
});

require __DIR__.'/auth.php';
