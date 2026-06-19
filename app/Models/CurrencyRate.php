<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CurrencyRate extends Model
{
    protected $fillable = ['from_currency', 'to_currency', 'rate', 'last_updated'];

    protected $casts = [
        'rate' => 'decimal:6',
        'last_updated' => 'datetime',
    ];

    /**
     * Get or create exchange rate
     */
    public static function getRate($from, $to): ?float
    {
        $rate = self::where('from_currency', $from)
            ->where('to_currency', $to)
            ->first();

        return $rate ? (float) $rate->rate : null;
    }

    /**
     * Convert amount from one currency to another
     */
    public static function convert($amount, $from, $to): ?float
    {
        if ($from === $to) return $amount;

        $rate = self::getRate($from, $to);
        return $rate ? $amount * $rate : null;
    }
}
