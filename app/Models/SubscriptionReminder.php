<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SubscriptionReminder extends Model
{
    protected $fillable = ['subscription_id', 'days_before', 'is_notified', 'notified_at'];

    protected $casts = [
        'is_notified' => 'boolean',
        'notified_at' => 'datetime',
    ];

    public function subscription(): BelongsTo
    {
        return $this->belongsTo(Subscription::class);
    }

    /**
     * Monitoring status of this reminder.
     *
     * @return string one of: sent, due, pending, missed, paused, no-date
     */
    public function getStatus(): string
    {
        if ($this->is_notified) {
            return 'sent';
        }

        $subscription = $this->subscription;

        if (! $subscription->is_active) {
            return 'paused';
        }

        $daysUntil = $subscription->getDaysUntilBilling();

        if ($daysUntil === null) {
            return 'no-date';
        }

        if ($daysUntil < 0 || $daysUntil < $this->days_before) {
            return 'missed';
        }

        return $daysUntil === $this->days_before ? 'due' : 'pending';
    }

    /**
     * Re-arm the reminder so it fires again for the current billing cycle.
     */
    public function rearm(): void
    {
        $this->update([
            'is_notified' => false,
            'notified_at' => null,
        ]);
    }
}
