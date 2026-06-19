@extends('layout')

@section('title', $subscription->name . ' - TrackSubs')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-start">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">{{ $subscription->name }}</h1>
            <p class="text-gray-600 mt-2">{{ $subscription->vendor->name }}</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('subscriptions.edit', $subscription) }}" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg">
                Edit
            </a>
            <form action="{{ route('subscriptions.destroy', $subscription) }}" method="POST" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-medium py-2 px-4 rounded-lg" onclick="return confirm('Are you sure?')">
                    Delete
                </button>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Details -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Basic Info -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Details</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Vendor</p>
                        <a href="{{ route('vendors.show', $subscription->vendor) }}" class="text-blue-600 hover:text-blue-700 text-lg font-medium mt-1">
                            {{ $subscription->vendor->name }}
                        </a>
                    </div>
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Status</p>
                        <span class="text-lg font-medium mt-1 inline-block px-3 py-1 rounded {{ $subscription->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ $subscription->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </div>
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Amount</p>
                        <p class="text-lg font-medium mt-1">{{ $subscription->currency }} {{ number_format($subscription->amount, 2) }}</p>
                    </div>
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Billing Period</p>
                        <p class="text-lg font-medium mt-1">{{ ucfirst(str_replace('-', ' ', $subscription->billing_period)) }}</p>
                    </div>
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Start Date</p>
                        <p class="text-lg font-medium mt-1">{{ $subscription->start_date->format('M d, Y') }}</p>
                    </div>
                    @if ($subscription->end_date)
                    <div>
                        <p class="text-gray-600 text-sm font-medium">End Date</p>
                        <p class="text-lg font-medium mt-1">{{ $subscription->end_date->format('M d, Y') }}</p>
                    </div>
                    @endif
                    @if ($subscription->next_billing_date)
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Next Billing</p>
                        <p class="text-lg font-medium mt-1">{{ $subscription->next_billing_date->format('M d, Y') }}</p>
                    </div>
                    @endif
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Annual Cost</p>
                        <p class="text-lg font-medium text-blue-600 mt-1">${{ number_format($subscription->getAnnualCost(), 2) }}</p>
                    </div>
                </div>
                @if ($subscription->description)
                <div class="mt-6 pt-6 border-t">
                    <p class="text-gray-600 text-sm font-medium">Description</p>
                    <p class="text-gray-900 mt-2">{{ $subscription->description }}</p>
                </div>
                @endif
            </div>

            <!-- Days Until Billing -->
            @if ($subscription->getDaysUntilBilling() !== null)
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Renewal Status</h2>
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Days Until Next Billing</p>
                        <p class="text-3xl font-bold {{ $subscription->getDaysUntilBilling() <= 7 ? 'text-orange-600' : 'text-gray-900' }} mt-2">
                            {{ $subscription->getDaysUntilBilling() }} days
                        </p>
                    </div>
                    @if ($subscription->getDaysUntilBilling() <= 7)
                    <div class="p-4 bg-orange-100 rounded-lg">
                        <svg class="w-8 h-8 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4v.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    @endif
                </div>
            </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Reminder -->
            @if ($subscription->reminder)
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Reminder</h2>
                <p class="text-gray-600 text-sm">Notify {{ $subscription->reminder->days_before }} days before renewal</p>
                @if ($subscription->reminder->is_notified)
                <p class="text-green-600 text-sm mt-2">✓ Last notified: {{ $subscription->reminder->notified_at->format('M d, Y H:i') }}</p>
                @endif
                <form action="{{ route('reminders.destroy', $subscription->reminder) }}" method="POST" class="mt-4">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-red-600 hover:text-red-700 text-sm font-medium">Remove Reminder</button>
                </form>
            </div>
            @else
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Add Reminder</h2>
                <form action="{{ route('reminders.store', $subscription) }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Days before renewal</label>
                        <input type="number" name="days_before" min="0" max="365" value="7" required class="w-full border border-gray-300 rounded-lg px-3 py-2">
                    </div>
                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg">
                        Set Reminder
                    </button>
                </form>
            </div>
            @endif

            <!-- Quick Actions -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Actions</h2>
                <div class="space-y-2">
                    <a href="{{ route('subscriptions.edit', $subscription) }}" class="block w-full text-center bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg">
                        Edit
                    </a>
                    <a href="{{ route('subscriptions.index') }}" class="block w-full text-center bg-gray-200 hover:bg-gray-300 text-gray-800 font-medium py-2 px-4 rounded-lg">
                        Back to List
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
