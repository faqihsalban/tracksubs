<?php

namespace App\Http\Controllers;

use App\Models\Subscription;
use App\Models\CurrencyRate;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $subscriptions = $user->subscriptions()->with('vendor')->get();

        // Calculate statistics
        $activeSubscriptions = $subscriptions->where('is_active', true)->count();
        $totalMonthly = $subscriptions->filter(function ($s) {
            return $s->is_active && $s->billing_period === 'monthly';
        })->sum(function ($s) {
            return $this->convertToBaseAmount($s);
        });

        $totalYearly = $subscriptions->filter(function ($s) {
            return $s->is_active && $s->billing_period === 'yearly';
        })->sum(function ($s) {
            return $this->convertToBaseAmount($s);
        });

        // Calculate estimated annual cost
        $estimatedAnnualCost = $subscriptions->filter(function ($s) {
            return $s->is_active;
        })->sum(function ($s) {
            return $this->convertToBaseAmount($s) * $this->getMultiplier($s->billing_period);
        });

        // Get upcoming subscriptions (next 30 days)
        $upcomingSubscriptions = $subscriptions
            ->where('is_active', true)
            ->filter(function ($s) {
                $daysUntil = $s->getDaysUntilBilling();
                return $daysUntil !== null && $daysUntil > 0 && $daysUntil <= 30;
            })
            ->sortBy(fn ($s) => $s->getDaysUntilBilling())
            ->values();

        // Get subscriptions by vendor
        $subscriptionsByVendor = $subscriptions
            ->where('is_active', true)
            ->groupBy('vendor.name')
            ->map(function ($subs) {
                return $subs->sum(function ($s) {
                    return $this->convertToBaseAmount($s) * $this->getMultiplier($s->billing_period);
                });
            });

        return view('dashboard', [
            'subscriptions' => $subscriptions,
            'activeSubscriptions' => $activeSubscriptions,
            'totalMonthly' => round($totalMonthly, 2),
            'totalYearly' => round($totalYearly, 2),
            'estimatedAnnualCost' => round($estimatedAnnualCost, 2),
            'upcomingSubscriptions' => $upcomingSubscriptions,
            'subscriptionsByVendor' => $subscriptionsByVendor,
        ]);
    }

    private function convertToBaseAmount($subscription)
    {
        if ($subscription->currency === 'USD') {
            return (float) $subscription->amount;
        }

        $converted = CurrencyRate::convert($subscription->amount, $subscription->currency, 'USD');
        return $converted ?? (float) $subscription->amount;
    }

    private function getMultiplier($billingPeriod)
    {
        return match ($billingPeriod) {
            'monthly' => 12,
            'yearly' => 1,
            'one-time' => 1,
            default => 1,
        };
    }
}
