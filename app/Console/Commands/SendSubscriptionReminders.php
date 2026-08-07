<?php

namespace App\Console\Commands;

use App\Models\SubscriptionReminder;
use App\Notifications\SubscriptionRenewalReminder;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;

class SendSubscriptionReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'subscriptions:send-reminders';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send renewal reminders for subscriptions whose billing date is days_before away';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $reminders = SubscriptionReminder::with(['subscription.vendor', 'subscription.user'])
            ->where('is_notified', false)
            ->get();

        $sent = 0;
        $skipped = 0;

        foreach ($reminders as $reminder) {
            $subscription = $reminder->subscription;

            // Only remind for active subscriptions with an upcoming billing date.
            if (! $subscription->is_active || ! $subscription->next_billing_date) {
                $skipped++;

                continue;
            }

            $daysUntil = (int) now()->startOfDay()
                ->diffInDays($subscription->next_billing_date->startOfDay());

            if ($daysUntil !== $reminder->days_before) {
                $skipped++;

                continue;
            }

            $subscription->user->notify(new SubscriptionRenewalReminder($subscription, $reminder->days_before));

            $reminder->update([
                'is_notified' => true,
                'notified_at' => now(),
            ]);

            $sent++;

            $this->info("Reminder sent: {$subscription->name} renews in {$daysUntil} day(s).");
        }

        $this->info("Done — sent: {$sent}, skipped: {$skipped}.");

        Cache::put('reminders:last_run', now()->format('Y-m-d H:i:s'));
        Cache::put('reminders:last_sent', $sent);

        return self::SUCCESS;
    }
}
