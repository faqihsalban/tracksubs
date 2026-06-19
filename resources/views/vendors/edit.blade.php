@extends('layout')

@section('title', 'Edit Vendor - TrackSubs')

@section('content')
<div class="max-w-2xl">
    <h1 class="text-3xl font-bold text-gray-900 mb-6">Edit Vendor</h1>

    <form action="{{ route('vendors.update', $vendor) }}" method="POST" class="bg-white rounded-lg shadow p-6 space-y-6">
        @csrf
        @method('PUT')

        <!-- Name -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Vendor Name *</label>
            <input type="text" name="name" required value="{{ old('name', $vendor->name) }}" placeholder="e.g., Netflix" class="w-full border border-gray-300 rounded-lg px-3 py-2 @error('name') border-red-500 @enderror">
            @error('name') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <!-- Website -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Website (Optional)</label>
            <input type="url" name="website" value="{{ old('website', $vendor->website) }}" placeholder="https://example.com" class="w-full border border-gray-300 rounded-lg px-3 py-2 @error('website') border-red-500 @enderror">
            @error('website') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <!-- Description -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Description (Optional)</label>
            <textarea name="description" placeholder="Notes about this vendor" rows="4" class="w-full border border-gray-300 rounded-lg px-3 py-2">{{ old('description', $vendor->description) }}</textarea>
            @error('description') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <!-- Buttons -->
        <div class="flex gap-4 pt-4">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-6 rounded-lg">
                Update Vendor
            </button>
            <a href="{{ route('vendors.show', $vendor) }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-medium py-2 px-6 rounded-lg">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection
