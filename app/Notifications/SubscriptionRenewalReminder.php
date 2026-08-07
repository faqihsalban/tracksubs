<?php

namespace App\Notifications;

use App\Models\Subscription;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SubscriptionRenewalReminder extends Notification
{
    public function __construct(
        public Subscription $subscription,
        public int $daysBefore,
    ) {}

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $subscription = $this->subscription;
        $amount = $subscription->currency === 'USD'
            ? '$'.number_format($subscription->amount, 2)
            : 'Rp'.number_format($subscription->amount, 0);

        return (new MailMessage)
            ->subject("Renewal reminder: {$subscription->name} in {$this->daysBefore} day(s)")
            ->greeting("Hi {$notifiable->name},")
            ->line("Your **{$subscription->name}** subscription from **{$subscription->vendor->name}** is set to renew in **{$this->daysBefore} day(s)**.")
            ->line("Amount: **{$amount}** · Billing: **".ucfirst(str_replace('-', ' ', $subscription->billing_period)).'**')
            ->line('Next billing date: **'.$subscription->next_billing_date?->format('F j, Y').'**')
            ->action('View Subscription', url(route('subscriptions.show', $subscription)))
            ->line('Review it now — renew it, cancel it, or just relax knowing you are in control.');
    }
}
