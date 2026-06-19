@extends('layout')

@section('title', 'Add Subscription - TrackSubs')

@section('content')
<div class="max-w-2xl">
    <h1 class="text-3xl font-bold text-gray-900 mb-6">Add New Subscription</h1>

    <form action="{{ route('subscriptions.store') }}" method="POST" class="bg-white rounded-lg shadow p-6 space-y-6">
        @csrf

        <!-- Vendor -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Vendor *</label>
            <select name="vendor_id" required class="w-full border border-gray-300 rounded-lg px-3 py-2 @error('vendor_id') border-red-500 @enderror">
                <option value="">Select a vendor</option>
                @foreach ($vendors as $vendor)
                <option value="{{ $vendor->id }}" {{ old('vendor_id') == $vendor->id ? 'selected' : '' }}>
                    {{ $vendor->name }}
                </option>
                @endforeach
            </select>
            @error('vendor_id') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <!-- Name -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Subscription Name *</label>
            <input type="text" name="name" required value="{{ old('name') }}" placeholder="e.g., Netflix Premium" class="w-full border border-gray-300 rounded-lg px-3 py-2 @error('name') border-red-500 @enderror">
            @error('name') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <!-- Description -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
            <textarea name="description" placeholder="Optional notes about this subscription" rows="3" class="w-full border border-gray-300 rounded-lg px-3 py-2">{{ old('description') }}</textarea>
            @error('description') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <!-- Amount and Currency -->
        <div class="grid grid-cols-3 gap-4">
            <div class="col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">Amount *</label>
                <input type="number" name="amount" required step="0.01" min="0" value="{{ old('amount') }}" placeholder="0.00" class="w-full border border-gray-300 rounded-lg px-3 py-2 @error('amount') border-red-500 @enderror">
                @error('amount') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Currency *</label>
                <select name="currency" required class="w-full border border-gray-300 rounded-lg px-3 py-2 @error('currency') border-red-500 @enderror">
                    <option value="USD" {{ old('currency', 'USD') == 'USD' ? 'selected' : '' }}>USD ($)</option>
                    <option value="IDR" {{ old('currency') == 'IDR' ? 'selected' : '' }}>IDR (Rp)</option>
                </select>
                @error('currency') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <!-- Billing Period -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Billing Period *</label>
            <div class="space-y-2">
                <label class="flex items-center">
                    <input type="radio" name="billing_period" value="monthly" {{ old('billing_period', 'monthly') == 'monthly' ? 'checked' : '' }} class="rounded-full">
                    <span class="ml-2 text-gray-700">Monthly</span>
                </label>
                <label class="flex items-center">
                    <input type="radio" name="billing_period" value="yearly" {{ old('billing_period') == 'yearly' ? 'checked' : '' }} class="rounded-full">
                    <span class="ml-2 text-gray-700">Yearly</span>
                </label>
                <label class="flex items-center">
                    <input type="radio" name="billing_period" value="one-time" {{ old('billing_period') == 'one-time' ? 'checked' : '' }} class="rounded-full">
                    <span class="ml-2 text-gray-700">One-time</span>
                </label>
            </div>
            @error('billing_period') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <!-- Dates -->
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Start Date *</label>
                <input type="date" name="start_date" required value="{{ old('start_date', now()->format('Y-m-d')) }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 @error('start_date') border-red-500 @enderror">
                @error('start_date') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">End Date (Optional)</label>
                <input type="date" name="end_date" value="{{ old('end_date') }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 @error('end_date') border-red-500 @enderror">
                @error('end_date') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <!-- Reminder -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Reminder (days before renewal)</label>
            <input type="number" name="reminder_days" min="0" max="365" placeholder="7" value="{{ old('reminder_days') }}" class="w-full border border-gray-300 rounded-lg px-3 py-2">
            <p class="text-gray-600 text-sm mt-1">Leave empty to disable reminders</p>
        </div>

        <!-- Buttons -->
        <div class="flex gap-4 pt-4">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-6 rounded-lg">
                Add Subscription
            </button>
            <a href="{{ route('subscriptions.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-medium py-2 px-6 rounded-lg">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection
