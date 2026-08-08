<x-app-layout>
    <x-slot name="header">
        <h2 class="truncate text-lg font-bold text-slate-900">New Reminder</h2>
    </x-slot>

    <div class="mx-auto max-w-2xl">
        <div class="mb-6">
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Set a renewal reminder</h1>
            <p class="mt-1 text-sm text-slate-500">Get an email before your next charge so you're never caught off guard.</p>
        </div>

        <form action="{{ route('reminders.store') }}" method="POST" class="space-y-6">
            @csrf

            <div class="card card-pad">
                <div class="mb-5 flex items-center gap-3">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="h-4.5 w-4.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0"/>
                        </svg>
                    </span>
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">Subscription</h3>
                        <p class="text-xs text-slate-500">Pick a subscription that doesn't have a reminder yet</p>
                    </div>
                </div>

                <div>
                    <label for="subscription_id" class="label">Subscription *</label>
                    <select id="subscription_id" name="subscription_id" required
                            class="input @error('subscription_id') input-error @enderror">
                        <option value="">Select a subscription</option>
                        @foreach ($subscriptions as $subscription)
                            <option value="{{ $subscription->id }}" {{ old('subscription_id') == $subscription->id ? 'selected' : '' }}>
                                {{ $subscription->name }} — {{ $subscription->vendor?->name }} ({{ $subscription->currency }} {{ number_format($subscription->amount, 2) }})
                            </option>
                        @endforeach
                    </select>
                    @error('subscription_id') <p class="field-error">{{ $message }}</p> @enderror
                    <p class="hint">
                        Only subscriptions without a reminder are listed. You can also set one from the
                        <a href="{{ route('subscriptions.index') }}" class="font-semibold text-brand-600 hover:text-brand-700">subscription detail page</a>.
                    </p>
                </div>
            </div>

            <div class="card card-pad">
                <div class="mb-5 flex items-center gap-3">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-brand-50 text-brand-600">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="h-4.5 w-4.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5"/>
                        </svg>
                    </span>
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">Timing</h3>
                        <p class="text-xs text-slate-500">How many days before the billing date should we notify you?</p>
                    </div>
                </div>

                <div>
                    <label for="days_before" class="label">Days before renewal *</label>
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                        <input id="days_before" type="number" name="days_before" min="0" max="365" required
                               placeholder="7" value="{{ old('days_before') }}"
                               class="input sm:max-w-[180px] @error('days_before') input-error @enderror">
                        <div class="flex flex-wrap gap-2">
                            @foreach ([3, 7, 14] as $days)
                                <button type="button"
                                        onclick="document.getElementById('days_before').value = '{{ $days }}'"
                                        class="badge-slate cursor-pointer transition hover:bg-brand-50 hover:text-brand-700 hover:ring-brand-600/30">
                                    {{ $days }} days
                                </button>
                            @endforeach
                        </div>
                    </div>
                    @error('days_before') <p class="field-error">{{ $message }}</p> @enderror
                    <p class="hint">The scheduler checks every day at 09:00 — the email goes out exactly N days before the next billing date.</p>
                </div>
            </div>

            <div class="flex flex-col-reverse gap-3 sm:flex-row sm:items-center">
                <a href="{{ route('reminders.index') }}" class="btn-secondary">Cancel</a>
                <button type="submit" class="btn-primary sm:ms-auto">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" class="h-4 w-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                    </svg>
                    Set Reminder
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
