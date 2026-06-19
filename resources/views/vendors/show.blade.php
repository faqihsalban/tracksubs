@extends('layout')

@section('title', $vendor->name . ' - TrackSubs')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-start">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">{{ $vendor->name }}</h1>
            @if ($vendor->website)
            <a href="{{ $vendor->website }}" target="_blank" class="text-blue-600 hover:text-blue-700 mt-2 inline-block">
                Visit Website →
            </a>
            @endif
        </div>
        <div class="flex gap-2">
            <a href="{{ route('vendors.edit', $vendor) }}" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg">
                Edit
            </a>
            <form action="{{ route('vendors.destroy', $vendor) }}" method="POST" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-medium py-2 px-4 rounded-lg" onclick="return confirm('Are you sure?')">
                    Delete
                </button>
            </form>
        </div>
    </div>

    @if ($vendor->description)
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Description</h2>
        <p class="text-gray-700">{{ $vendor->description }}</p>
    </div>
    @endif

    <!-- Subscriptions -->
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">
            Subscriptions ({{ $vendor->subscriptions->count() }})
        </h2>

        @if ($vendor->subscriptions->count() > 0)
        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Name</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Amount</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Billing</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach ($vendor->subscriptions as $subscription)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-sm font-medium text-gray-900">
                            <a href="{{ route('subscriptions.show', $subscription) }}" class="text-blue-600 hover:text-blue-700">
                                {{ $subscription->name }}
                            </a>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600">
                            {{ $subscription->currency }} {{ number_format($subscription->amount, 2) }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600">
                            {{ ucfirst(str_replace('-', ' ', $subscription->billing_period)) }}
                        </td>
                        <td class="px-6 py-4 text-sm">
                            <span class="px-2 py-1 rounded text-xs font-medium {{ $subscription->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $subscription->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm">
                            <a href="{{ route('subscriptions.show', $subscription) }}" class="text-blue-600 hover:text-blue-700">View</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <p class="text-gray-600 text-center py-8">No subscriptions for this vendor yet.</p>
        @endif
    </div>

    <!-- Back Link -->
    <a href="{{ route('vendors.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-medium py-2 px-6 rounded-lg inline-block">
        Back to Vendors
    </a>
</div>
@endsection
