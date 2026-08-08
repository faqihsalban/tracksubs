<?php

use App\Services\CurrencyConverter;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withSchedule(function (Schedule $schedule): void {
        // Send subscription renewal reminders once a day.
        $schedule->command('subscriptions:send-reminders')
            ->dailyAt('09:00')
            ->withoutOverlapping();

        // Refresh exchange rates once a day (the API updates rates daily).
        $schedule->call(fn () => CurrencyConverter::updateRates())
            ->name('currency-rates-refresh')
            ->dailyAt('01:00')
            ->withoutOverlapping();
    })
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
