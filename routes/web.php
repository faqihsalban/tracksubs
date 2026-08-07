<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\SubscriptionReminderController;
use App\Http\Controllers\VendorController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile
    Route::prefix('profile')->controller(ProfileController::class)->group(function () {
        Route::get('/', 'edit')->name('profile.edit');
        Route::patch('/', 'update')->name('profile.update');
        Route::delete('/', 'destroy')->name('profile.destroy');
    });

    // Subscriptions
    Route::resource('subscriptions', SubscriptionController::class);

    // Vendors
    Route::resource('vendors', VendorController::class);

    // Reminders
    Route::post('/subscriptions/{subscription}/reminder', [SubscriptionReminderController::class, 'storeForSubscription'])
        ->name('reminders.subscription.store');
    Route::prefix('reminders')->controller(SubscriptionReminderController::class)->group(function () {
        Route::get('/', 'index')->name('reminders.index');
        Route::get('/create', 'create')->name('reminders.create');
        Route::post('/', 'store')->name('reminders.store');
        Route::get('/{reminder}/edit', 'edit')->name('reminders.edit');
        Route::put('/{reminder}', 'update')->name('reminders.update');
        Route::delete('/{reminder}', 'destroy')->name('reminders.destroy');
    });
});

require __DIR__.'/auth.php';
