<?php

namespace App\Http\Controllers;

use App\Models\CurrencyRate;
use App\Models\Subscription;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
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

        // Estimated annual cost across all active subscriptions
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

        return view('dashboard', [
            'subscriptions' => $subscriptions,
            'activeSubscriptions' => $activeSubscriptions,
            'inactiveSubscriptions' => $inactiveSubscriptions,
            'totalSubscriptions' => $subscriptions->count(),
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
            'subscriptionsByVendor' => $subscriptions->where('is_active', true)->groupBy('vendor.name'),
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
}
