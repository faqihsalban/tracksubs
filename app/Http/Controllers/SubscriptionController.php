<?php

namespace App\Http\Controllers;

use App\Models\CurrencyRate;
use App\Models\Subscription;
use App\Models\SubscriptionReminder;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class SubscriptionController extends Controller
{
    public function index()
    {
        $subscriptions = Auth::user()->subscriptions()
            ->with('vendor')
            ->latest('created_at')
            ->paginate(15);

        $activeCount = Auth::user()->subscriptions()->where('is_active', true)->count();

        $monthlySpend = Auth::user()->subscriptions()
            ->where('is_active', true)
            ->get()
            ->filter(fn ($s) => $s->billing_period === 'monthly')
            ->sum(fn ($s) => $this->toUsd($s));

        return view('subscriptions.index', [
            'subscriptions' => $subscriptions,
            'totalCount' => $subscriptions->total(),
            'activeCount' => $activeCount,
            'monthlySpend' => round($monthlySpend, 2),
        ]);
    }

    private function toUsd(Subscription $subscription): float
    {
        if ($subscription->currency === 'USD') {
            return (float) $subscription->amount;
        }

        $converted = CurrencyRate::convert($subscription->amount, $subscription->currency, 'USD');

        return $converted ?? (float) $subscription->amount;
    }

    public function create()
    {
        $vendors = Auth::user()->vendors;

        return view('subscriptions.create', compact('vendors'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'vendor_id' => ['required', Rule::exists('vendors', 'id')->where('user_id', Auth::id())],
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'amount' => 'required|numeric|min:0.01',
            'currency' => 'required|in:USD,IDR',
            'billing_period' => 'required|in:one-time,monthly,yearly',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'reminder_days' => 'nullable|integer|min:0|max:365',
        ]);

        $validated['user_id'] = Auth::id();

        // Calculate next billing date
        if ($validated['billing_period'] !== 'one-time') {
            $startDate = Carbon::parse($validated['start_date']);
            $validated['next_billing_date'] = $validated['billing_period'] === 'monthly'
                ? $startDate->addMonth()
                : $startDate->addYear();
        }

        $subscription = Subscription::create($validated);

        // Create reminder if requested
        if ($request->reminder_days !== null) {
            SubscriptionReminder::create([
                'subscription_id' => $subscription->id,
                'days_before' => $request->reminder_days,
            ]);
        }

        return redirect()->route('subscriptions.index')
            ->with('success', 'Subscription added successfully.');
    }

    public function show(Subscription $subscription)
    {
        if ($subscription->user_id !== Auth::id()) {
            abort(403);
        }
        $subscription->load('vendor', 'reminder');

        return view('subscriptions.show', compact('subscription'));
    }

    public function edit(Subscription $subscription)
    {
        if ($subscription->user_id !== Auth::id()) {
            abort(403);
        }
        $vendors = Auth::user()->vendors;

        return view('subscriptions.edit', compact('subscription', 'vendors'));
    }

    public function update(Request $request, Subscription $subscription)
    {
        if ($subscription->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'vendor_id' => ['required', Rule::exists('vendors', 'id')->where('user_id', Auth::id())],
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'amount' => 'required|numeric|min:0.01',
            'currency' => 'required|in:USD,IDR',
            'billing_period' => 'required|in:one-time,monthly,yearly',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'is_active' => 'boolean',
        ]);

        // Recalculate next billing date
        if ($validated['billing_period'] !== 'one-time') {
            $startDate = Carbon::parse($validated['start_date']);
            $validated['next_billing_date'] = $validated['billing_period'] === 'monthly'
                ? $startDate->addMonth()
                : $startDate->addYear();
        }

        $subscription->update($validated);

        // Re-arm the reminder so it fires again for the new billing cycle.
        if ($subscription->reminder) {
            $subscription->reminder->update([
                'is_notified' => false,
                'notified_at' => null,
            ]);
        }

        return redirect()->route('subscriptions.show', $subscription)
            ->with('success', 'Subscription updated successfully.');
    }

    public function destroy(Subscription $subscription)
    {
        if ($subscription->user_id !== Auth::id()) {
            abort(403);
        }
        $subscription->delete();

        return redirect()->route('subscriptions.index')
            ->with('success', 'Subscription deleted successfully.');
    }
}
