<?php

namespace App\Http\Controllers;

use App\Models\CurrencyRate;
use App\Models\Subscription;
use App\Services\CurrencyConverter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    private const SUPPORTED_DISPLAY_CURRENCIES = ['USD', 'IDR'];

    private string $displayCurrency = 'USD';

    public function index(Request $request): View|RedirectResponse
    {
        // Persist a display-currency selection coming from the dashboard selector.
        if ($request->filled('currency')) {
            $request->validate(['currency' => 'in:USD,IDR']);
            session(['display_currency' => $request->currency]);

            return redirect()->route('dashboard');
        }

        $this->displayCurrency = session('display_currency', 'USD');

        if (! in_array($this->displayCurrency, self::SUPPORTED_DISPLAY_CURRENCIES, true)) {
            $this->displayCurrency = 'USD';
        }

        $user = Auth::user();
        $subscriptions = $user->subscriptions()->with('vendor')->latest('created_at')->get();

        $activeSubscriptions = $subscriptions->where('is_active', true)->count();
        $inactiveSubscriptions = $subscriptions->where('is_active', false)->count();

        $totalMonthly = $subscriptions
            ->filter(fn ($s) => $s->is_active && $s->billing_period === 'monthly')
            ->sum(fn ($s) => $this->convertToBaseAmount($s));

        $totalYearly = $subscriptions
            ->filter(fn ($s) => $s->is_active && $s->billing_period === 'yearly')
            ->sum(fn ($s) => $this->convertToBaseAmount($s));

        // Estimated annual cost across all active subscriptions (USD base)
        $estimatedAnnualCost = $subscriptions
            ->filter(fn ($s) => $s->is_active)
            ->sum(fn ($s) => $this->convertToBaseAmount($s) * $this->getMultiplier($s->billing_period));

        $monthlyAverage = $estimatedAnnualCost / 12;

        // Upcoming renewals in the next 30 days
        $upcomingSubscriptions = $subscriptions
            ->where('is_active', true)
            ->filter(function ($s) {
                $daysUntil = $s->getDaysUntilBilling();

                return $daysUntil !== null && $daysUntil > 0 && $daysUntil <= 30;
            })
            ->sortBy(fn ($s) => $s->getDaysUntilBilling())
            ->values();

        // Renewals due within 7 days
        $dueSoonCount = $upcomingSubscriptions
            ->filter(fn ($s) => $s->getDaysUntilBilling() <= 7)
            ->count();

        // Annual cost grouped by billing period (for the donut chart)
        $periodBreakdown = collect(['monthly' => 0, 'yearly' => 0, 'one-time' => 0])
            ->mapWithKeys(function ($value, $period) use ($subscriptions) {
                $total = $subscriptions
                    ->filter(fn ($s) => $s->is_active && $s->billing_period === $period)
                    ->sum(fn ($s) => $this->convertToBaseAmount($s) * $this->getMultiplier($s->billing_period));

                return [$period => round($total, 2)];
            });

        // Spend by vendor, ranked (for the bar chart)
        $vendorSpend = $subscriptions
            ->where('is_active', true)
            ->groupBy('vendor.name')
            ->map(fn ($subs) => round($subs->sum(fn ($s) => $this->convertToBaseAmount($s) * $this->getMultiplier($s->billing_period)), 2))
            ->filter(fn ($amount) => $amount > 0)
            ->sortDesc()
            ->take(6);

        $maxVendorSpend = $vendorSpend->max() ?: 1;

        // Most recently added subscriptions
        $recentSubscriptions = $subscriptions->take(5);

        // Attach the USD base to per-subscription rows so the view can
        // display them in the selected currency.
        $upcomingSubscriptions->each(fn ($s) => $s->usd_amount = $this->convertToBaseAmount($s));
        $recentSubscriptions->each(fn ($s) => $s->usd_amount = $this->convertToBaseAmount($s));

        $formatMoney = fn (float $usdAmount): string => $this->formatInDisplayCurrency($usdAmount);
        $usdToIdrRate = CurrencyRate::where('from_currency', 'USD')
            ->where('to_currency', 'IDR')
            ->value('rate');

        return view('dashboard', [
            'subscriptions' => $subscriptions,
            'displayCurrency' => $this->displayCurrency,
            'formatMoney' => $formatMoney,
            'usdToIdrRate' => $usdToIdrRate !== null ? (float) $usdToIdrRate : null,
            'activeSubscriptions' => $activeSubscriptions,
            'inactiveSubscriptions' => $inactiveSubscriptions,
            'totalSubscriptions' => $subscriptions->count(),
            // Aggregates stay in USD base; the view converts via $formatMoney().
            'totalMonthly' => round($totalMonthly, 2),
            'totalYearly' => round($totalYearly, 2),
            'estimatedAnnualCost' => round($estimatedAnnualCost, 2),
            'monthlyAverage' => round($monthlyAverage, 2),
            'upcomingSubscriptions' => $upcomingSubscriptions,
            'upcomingCount' => $upcomingSubscriptions->count(),
            'dueSoonCount' => $dueSoonCount,
            'periodBreakdown' => $periodBreakdown,
            'vendorSpend' => $vendorSpend,
            'maxVendorSpend' => $maxVendorSpend,
            'recentSubscriptions' => $recentSubscriptions,
        ]);
    }

    private function convertToBaseAmount(Subscription $subscription): float
    {
        if ($subscription->currency === 'USD') {
            return (float) $subscription->amount;
        }

        $converted = CurrencyRate::convert($subscription->amount, $subscription->currency, 'USD');

        return $converted ?? (float) $subscription->amount;
    }

    private function getMultiplier(string $billingPeriod): int
    {
        return match ($billingPeriod) {
            'monthly' => 12,
            'yearly' => 1,
            'one-time' => 1,
            default => 1,
        };
    }

    private function toDisplayAmount(float $usdAmount): float
    {
        return CurrencyConverter::convert($usdAmount, 'USD', $this->displayCurrency) ?? $usdAmount;
    }

    private function formatInDisplayCurrency(float $usdAmount): string
    {
        return CurrencyConverter::format($this->toDisplayAmount($usdAmount), $this->displayCurrency);
    }
}
