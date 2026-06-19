@extends('layout')

@section('title', 'Subscriptions - TrackSubs')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-3xl font-bold text-gray-900">Subscriptions</h1>
        <a href="{{ route('subscriptions.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg">
            + Add Subscription
        </a>
    </div>

    @if ($subscriptions->count() > 0)
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Name</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Vendor</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Amount</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Billing</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Next Billing</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @foreach ($subscriptions as $subscription)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 text-sm font-medium text-gray-900">
                        <a href="{{ route('subscriptions.show', $subscription) }}" class="text-blue-600 hover:text-blue-700">
                            {{ $subscription->name }}
                        </a>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $subscription->vendor->name }}</td>
                    <td class="px-6 py-4 text-sm font-medium text-gray-900">
                        {{ $subscription->currency }} {{ number_format($subscription->amount, 2) }}
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">
                        <span class="px-2 py-1 bg-gray-100 rounded text-xs font-medium">
                            {{ ucfirst(str_replace('-', ' ', $subscription->billing_period)) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">
                        @if ($subscription->next_billing_date)
                            {{ $subscription->next_billing_date->format('M d, Y') }}
                        @else
                            N/A
                        @endif
                    </td>
                    <td class="px-6 py-4 text-sm">
                        <span class="px-2 py-1 rounded text-xs font-medium {{ $subscription->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ $subscription->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm">
                        <a href="{{ route('subscriptions.edit', $subscription) }}" class="text-blue-600 hover:text-blue-700 mr-3">Edit</a>
                        <form action="{{ route('subscriptions.destroy', $subscription) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-700" onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $subscriptions->links() }}
    </div>
    @else
    <div class="bg-white rounded-lg shadow p-12 text-center">
        <svg class="w-16 h-16 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
        </svg>
        <p class="text-gray-600 mb-4">No subscriptions yet. Add your first subscription to get started.</p>
        <a href="{{ route('subscriptions.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-6 rounded-lg inline-block">
            Add Your First Subscription
        </a>
    </div>
    @endif
</div>
@endsection
