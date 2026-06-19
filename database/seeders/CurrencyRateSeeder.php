<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\CurrencyRate;

class CurrencyRateSeeder extends Seeder
{
    public function run(): void
    {
        // USD to IDR (approximate rate as of now)
        CurrencyRate::create([
            'from_currency' => 'USD',
            'to_currency' => 'IDR',
            'rate' => 16400,
            'last_updated' => now(),
        ]);

        // IDR to USD
        CurrencyRate::create([
            'from_currency' => 'IDR',
            'to_currency' => 'USD',
            'rate' => 0.000061,
            'last_updated' => now(),
        ]);
    }
}
