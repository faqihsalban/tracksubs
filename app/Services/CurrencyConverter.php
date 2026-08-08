<?php

namespace App\Services;

use App\Models\CurrencyRate;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class CurrencyConverter
{
    /**
     * ExchangeRate-API v6 standard endpoint.
     *
     * @see https://www.exchangerate-api.com/docs/standard-requests
     */
    private const API_URL = 'https://v6.exchangerate-api.com/v6/';

    public const SUPPORTED_CURRENCIES = ['USD', 'IDR'];

    /**
     * Fetch and cache exchange rates for all supported base currencies.
     *
     * The v6 standard endpoint returns the conversion rates from a base
     * currency to every supported currency in a single request, so one
     * request per base currency is enough to refresh all stored pairs.
     */
    public static function updateRates(): void
    {
        foreach (self::SUPPORTED_CURRENCIES as $base) {
            $rates = self::fetchRates($base);

            if ($rates === null) {
                continue;
            }

            foreach ($rates as $to => $rate) {
                if ($to === $base || ! in_array($to, self::SUPPORTED_CURRENCIES, true)) {
                    continue;
                }

                CurrencyRate::updateOrCreate(
                    ['from_currency' => $base, 'to_currency' => $to],
                    ['rate' => $rate, 'last_updated' => now()]
                );
            }
        }
    }

    /**
     * Fetch conversion rates from the ExchangeRate-API v6 standard endpoint.
     *
     * @return array<string, float>|null Map of currency code => rate relative to the base.
     */
    private static function fetchRates(string $base): ?array
    {
        $apiKey = config('services.exchangerate.key');

        if (blank($apiKey)) {
            Log::warning('ExchangeRate-API key is not configured. Skipping rate fetch.');

            return null;
        }

        try {
            $response = Http::timeout(10)->get(self::API_URL.$apiKey.'/latest/'.$base);

            if (! $response->successful() || $response->json('result') !== 'success') {
                Log::warning('ExchangeRate-API request failed', [
                    'base' => $base,
                    'status' => $response->status(),
                    'error' => $response->json('error-type'),
                ]);

                return null;
            }

            $rates = $response->json('conversion_rates');

            return is_array($rates) ? $rates : null;
        } catch (\Exception $e) {
            Log::warning("Failed to fetch exchange rates: {$e->getMessage()}");

            return null;
        }
    }

    /**
     * Convert amount from one currency to another.
     */
    public static function convert(float $amount, string $from, string $to): ?float
    {
        if ($from === $to) {
            return $amount;
        }

        $rate = CurrencyRate::getRate($from, $to);

        // If the rate is not stored yet, try to fetch it.
        if ($rate === null) {
            $rates = self::fetchRates($from);

            if ($rates !== null && isset($rates[$to])) {
                CurrencyRate::updateOrCreate(
                    ['from_currency' => $from, 'to_currency' => $to],
                    ['rate' => $rates[$to], 'last_updated' => now()]
                );

                $rate = (float) $rates[$to];
            }
        }

        return $rate ? $amount * $rate : null;
    }

    /**
     * Get formatted currency display.
     */
    public static function format(float $amount, string $currency): string
    {
        return match ($currency) {
            'USD' => '$'.number_format($amount, 2),
            'IDR' => 'Rp '.number_format($amount, 0, ',', '.'),
            default => $amount.' '.$currency,
        };
    }
}
