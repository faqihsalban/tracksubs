<?php

namespace Tests\Unit\Services;

use App\Models\CurrencyRate;
use App\Services\CurrencyConverter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class CurrencyConverterTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['services.exchangerate.key' => 'test-key']);
    }

    public function test_update_rates_fetches_from_v6_endpoint_and_stores_supported_pairs(): void
    {
        Http::fake([
            'https://v6.exchangerate-api.com/v6/test-key/latest/USD' => Http::response([
                'result' => 'success',
                'base_code' => 'USD',
                'conversion_rates' => ['USD' => 1, 'IDR' => 16400, 'EUR' => 0.9],
            ]),
            'https://v6.exchangerate-api.com/v6/test-key/latest/IDR' => Http::response([
                'result' => 'success',
                'base_code' => 'IDR',
                'conversion_rates' => ['IDR' => 1, 'USD' => 0.000061, 'EUR' => 0.00005],
            ]),
        ]);

        CurrencyConverter::updateRates();

        $usdToIdr = CurrencyRate::where('from_currency', 'USD')->where('to_currency', 'IDR')->first();
        $idrToUsd = CurrencyRate::where('from_currency', 'IDR')->where('to_currency', 'USD')->first();

        $this->assertNotNull($usdToIdr);
        $this->assertSame(16400.0, (float) $usdToIdr->rate);
        $this->assertNotNull($idrToUsd);
        $this->assertSame(0.000061, (float) $idrToUsd->rate);
        // Unsupported currencies are not persisted.
        $this->assertSame(2, CurrencyRate::count());
    }

    public function test_convert_fetches_missing_rate_from_api_and_stores_it(): void
    {
        Http::fake([
            'https://v6.exchangerate-api.com/v6/test-key/latest/USD' => Http::response([
                'result' => 'success',
                'base_code' => 'USD',
                'conversion_rates' => ['USD' => 1, 'IDR' => 16400],
            ]),
        ]);

        $result = CurrencyConverter::convert(2.5, 'USD', 'IDR');

        $this->assertSame(41000.0, $result);
        $this->assertDatabaseHas('currency_rates', [
            'from_currency' => 'USD',
            'to_currency' => 'IDR',
        ]);
    }

    public function test_convert_uses_stored_rate_without_calling_the_api(): void
    {
        CurrencyRate::create([
            'from_currency' => 'USD',
            'to_currency' => 'IDR',
            'rate' => 16400,
            'last_updated' => now(),
        ]);

        Http::fake();

        $result = CurrencyConverter::convert(2, 'USD', 'IDR');

        $this->assertSame(32800.0, $result);
        $this->assertCount(0, Http::recorded());
    }

    public function test_convert_returns_null_when_the_api_reports_an_error(): void
    {
        Http::fake([
            'https://v6.exchangerate-api.com/v6/test-key/latest/USD' => Http::response([
                'result' => 'error',
                'error-type' => 'invalid-key',
            ]),
        ]);

        $this->assertNull(CurrencyConverter::convert(10, 'USD', 'IDR'));
        $this->assertSame(0, CurrencyRate::count());
    }

    public function test_update_rates_skips_the_api_when_no_key_is_configured(): void
    {
        config(['services.exchangerate.key' => null]);

        Http::fake();

        CurrencyConverter::updateRates();

        $this->assertCount(0, Http::recorded());
        $this->assertSame(0, CurrencyRate::count());
    }
}
