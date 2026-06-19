<?php

namespace App\Http\Controllers;

use App\Models\SubscriptionReminder;
use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SubscriptionReminderController extends Controller
{
    public function store(Request $request, Subscription $subscription)
    {
        if ($subscription->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'days_before' => 'required|integer|min:0|max:365',
        ]);

        SubscriptionReminder::updateOrCreate(
            ['subscription_id' => $subscription->id],
            $validated
        );

        return redirect()->back()
            ->with('success', 'Reminder updated successfully.');
    }

    public function destroy(SubscriptionReminder $reminder)
    {
        if ($reminder->subscription->user_id !== Auth::id()) {
            abort(403);
        }

        $reminder->delete();
        return redirect()->back()
            ->with('success', 'Reminder deleted successfully.');
    }
}
