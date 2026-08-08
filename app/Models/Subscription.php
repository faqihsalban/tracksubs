<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Subscription extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'vendor_id', 'name', 'description', 'amount', 'currency', 'billing_period', 'start_date', 'end_date', 'next_billing_date', 'is_active'];

    protected $casts = [
        'amount' => 'decimal:2',
        'start_date' => 'date',
        'end_date' => 'date',
        'next_billing_date' => 'date',
        'is_active' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    public function reminder(): HasOne
    {
        return $this->hasOne(SubscriptionReminder::class);
    }

    /**
     * Calculate annual cost for this subscription
     */
    public function getAnnualCost(): float
    {
        $amount = (float) $this->amount;

        return match ($this->billing_period) {
            'one-time' => $amount,
            'monthly' => $amount * 12,
            'yearly' => $amount,
            default => 0,
        };
    }

    /**
     * Get days until next billing
     */
    public function getDaysUntilBilling(): ?int
    {
        if (! $this->next_billing_date) {
            return null;
        }

        return now()->diffInDays($this->next_billing_date, false);
    }
}
