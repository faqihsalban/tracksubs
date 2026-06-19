<?php

namespace App\Services;

use App\Models\CurrencyRate;
use Illuminate\Support\Facades\Http;

class CurrencyConverter
{
    const API_URL = 'https://api.exchangerate-api.com/v4/latest/';
    const SUPPORTED_CURRENCIES = ['USD', 'IDR'];

    /**
     * Fetch and cache exchange rates from API
     */
    public static function updateRates(): void
    {
        foreach (self::SUPPORTED_CURRENCIES as $from) {
            foreach (self::SUPPORTED_CURRENCIES as $to) {
                if ($from !== $to) {
                    $rate = self::fetchRate($from, $to);
                    if ($rate !== null) {
                        CurrencyRate::updateOrCreate(
                            ['from_currency' => $from, 'to_currency' => $to],
                            ['rate' => $rate, 'last_updated' => now()]
                        );
                    }
                }
            }
        }
    }

    /**
     * Fetch single exchange rate from API
     */
    private static function fetchRate(string $from, string $to): ?float
    {
        try {
            $response = Http::timeout(10)->get(self::API_URL . $from);

            if ($response->successful()) {
                return $response->json('rates.' . $to);
            }
        } catch (\Exception $e) {
            \Log::warning("Failed to fetch exchange rate: {$e->getMessage()}");
        }

        return null;
    }

    /**
     * Convert amount from one currency to another
     */
    public static function convert(float $amount, string $from, string $to): ?float
    {
        if ($from === $to) {
            return $amount;
        }

        $rate = CurrencyRate::getRate($from, $to);

        // If rate not found, try to fetch it
        if ($rate === null) {
            $rate = self::fetchRate($from, $to);
            if ($rate !== null) {
                CurrencyRate::updateOrCreate(
                    ['from_currency' => $from, 'to_currency' => $to],
                    ['rate' => $rate, 'last_updated' => now()]
                );
            }
        }

        return $rate ? $amount * $rate : null;
    }

    /**
     * Get formatted currency display
     */
    public static function format(float $amount, string $currency): string
    {
        return match ($currency) {
            'USD' => '$' . number_format($amount, 2),
            'IDR' => 'Rp ' . number_format($amount, 0, ',', '.'),
            default => $amount . ' ' . $currency,
        };
    }
}
