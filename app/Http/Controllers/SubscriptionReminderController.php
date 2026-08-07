<?php

namespace App\Http\Controllers;

use App\Models\Subscription;
use App\Models\SubscriptionReminder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class SubscriptionReminderController extends Controller
{
    public function index(): View
    {
        $reminders = SubscriptionReminder::with(['subscription.vendor'])
            ->whereHas('subscription', fn ($query) => $query->where('user_id', Auth::id()))
            ->get()
            ->map(function (SubscriptionReminder $reminder) {
                $reminder->status = $reminder->getStatus();

                return $reminder;
            })
            ->sortBy(fn ($reminder) => match ($reminder->status) {
                'due' => 0,
                'pending' => 1,
                'missed' => 2,
                'paused' => 3,
                'no-date' => 4,
                'sent' => 5,
            }, SORT_NUMERIC)
            ->values();

        return view('reminders.index', [
            'reminders' => $reminders,
            'stats' => [
                'total' => $reminders->count(),
                'pending' => $reminders->where('status', 'pending')->count(),
                'due' => $reminders->where('status', 'due')->count(),
                'sent' => $reminders->where('status', 'sent')->count(),
                'missed' => $reminders->where('status', 'missed')->count(),
            ],
            'lastRun' => Cache::get('reminders:last_run'),
            'lastSent' => Cache::get('reminders:last_sent', 0),
        ]);
    }

    public function create(): View|RedirectResponse
    {
        $subscriptions = Auth::user()->subscriptions()
            ->with('vendor')
            ->doesntHave('reminder')
            ->orderBy('name')
            ->get();

        if ($subscriptions->isEmpty()) {
            return redirect()->route('reminders.index')
                ->with('error', 'All of your subscriptions already have a reminder set. Edit an existing reminder instead.');
        }

        return view('reminders.create', compact('subscriptions'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'subscription_id' => ['required', 'exists:subscriptions,id'],
            'days_before' => ['required', 'integer', 'min:0', 'max:365'],
        ]);

        $subscription = Subscription::where('user_id', Auth::id())->findOrFail($validated['subscription_id']);

        SubscriptionReminder::updateOrCreate(
            ['subscription_id' => $subscription->id],
            ['days_before' => $validated['days_before']],
        )->rearm();

        return redirect()->route('reminders.index')
            ->with('success', "Reminder set for {$subscription->name}.");
    }

    /**
     * Quick per-subscription shortcut used from the subscription detail page.
     */
    public function storeForSubscription(Request $request, Subscription $subscription): RedirectResponse
    {
        abort_unless($subscription->user_id === Auth::id(), 403);

        $validated = $request->validate([
            'days_before' => ['required', 'integer', 'min:0', 'max:365'],
        ]);

        SubscriptionReminder::updateOrCreate(
            ['subscription_id' => $subscription->id],
            $validated,
        )->rearm();

        return redirect()->back()
            ->with('success', 'Reminder updated successfully.');
    }

    public function edit(SubscriptionReminder $reminder): View
    {
        $this->authorizeReminderAccess($reminder);

        $reminder->load('subscription.vendor');

        return view('reminders.edit', compact('reminder'));
    }

    public function update(Request $request, SubscriptionReminder $reminder): RedirectResponse
    {
        $this->authorizeReminderAccess($reminder);

        $validated = $request->validate([
            'days_before' => ['required', 'integer', 'min:0', 'max:365'],
        ]);

        $reminder->update(['days_before' => $validated['days_before']]);
        $reminder->rearm();

        return redirect()->route('reminders.index')
            ->with('success', "Reminder updated for {$reminder->subscription->name}.");
    }

    public function destroy(SubscriptionReminder $reminder): RedirectResponse
    {
        $this->authorizeReminderAccess($reminder);

        $name = $reminder->subscription->name;
        $reminder->delete();

        return redirect()->route('reminders.index')
            ->with('success', "Reminder removed from {$name}.");
    }

    private function authorizeReminderAccess(SubscriptionReminder $reminder): void
    {
        abort_unless($reminder->subscription->user_id === Auth::id(), 403);
    }
}
