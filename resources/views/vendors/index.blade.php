@extends('layout')

@section('title', 'Vendors - TrackSubs')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-3xl font-bold text-gray-900">Vendors</h1>
        <a href="{{ route('vendors.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg">
            + Add Vendor
        </a>
    </div>

    @if ($vendors->count() > 0)
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Name</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Website</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Subscriptions</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @foreach ($vendors as $vendor)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 text-sm font-medium text-gray-900">
                        <a href="{{ route('vendors.show', $vendor) }}" class="text-blue-600 hover:text-blue-700">
                            {{ $vendor->name }}
                        </a>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">
                        @if ($vendor->website)
                        <a href="{{ $vendor->website }}" target="_blank" class="text-blue-600 hover:text-blue-700">Visit</a>
                        @else
                        N/A
                        @endif
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">
                        <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded text-xs font-medium">
                            {{ $vendor->subscriptions_count }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm">
                        <a href="{{ route('vendors.edit', $vendor) }}" class="text-blue-600 hover:text-blue-700 mr-3">Edit</a>
                        <form action="{{ route('vendors.destroy', $vendor) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-700" onclick="return confirm('Are you sure? This will not delete associated subscriptions.')">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $vendors->links() }}
    </div>
    @else
    <div class="bg-white rounded-lg shadow p-12 text-center">
        <svg class="w-16 h-16 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
        </svg>
        <p class="text-gray-600 mb-4">No vendors yet. Add your first vendor to get started.</p>
        <a href="{{ route('vendors.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-6 rounded-lg inline-block">
            Add Your First Vendor
        </a>
    </div>
    @endif
</div>
@endsection
