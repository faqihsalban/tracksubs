<x-app-layout>
    <x-slot name="header">
        <h2 class="truncate text-lg font-bold text-slate-900">Edit Reminder</h2>
    </x-slot>

    @php
        $subscription = $reminder->subscription;
        $daysUntil = $subscription->getDaysUntilBilling();
    @endphp

    <div class="mx-auto max-w-2xl">
        <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Edit reminder</h1>
                <p class="mt-1 text-sm text-slate-500">Adjust when you want to be notified.</p>
            </div>
            <a href="{{ route('reminders.index') }}" class="btn-secondary btn-sm self-start">
                All reminders
            </a>
        </div>

        {{-- Subscription summary --}}
        <div class="card card-pad mb-6">
            <div class="flex items-center gap-4">
                <x-avatar :name="$subscription->vendor->name" class="h-12 w-12 text-sm" />
                <div class="min-w-0 flex-1">
                    <a href="{{ route('subscriptions.show', $subscription) }}" class="block truncate text-base font-bold text-slate-900 hover:text-brand-600">
                        {{ $subscription->name }}
                    </a>
                    <p class="truncate text-xs text-slate-500">{{ $subscription->vendor->name }}</p>
                </div>
                <div class="text-right">
                    <p class="text-base font-bold text-slate-900">{{ $subscription->currency === 'USD' ? '$' : 'Rp' }}{{ number_format($subscription->amount, $subscription->currency === 'USD' ? 2 : 0) }}</p>
                    <p class="text-xs text-slate-400">{{ ucfirst(str_replace('-', ' ', $subscription->billing_period)) }}</p>
                </div>
            </div>
            <div class="mt-4 grid grid-cols-2 gap-4 border-t border-slate-100 pt-4">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Next billing</p>
                    <p class="mt-0.5 text-sm font-semibold text-slate-800">{{ $subscription->next_billing_date?->format('M d, Y') ?? '—' }}</p>
                </div>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Days until billing</p>
                    <p class="mt-0.5 text-sm font-semibold text-slate-800">{{ $daysUntil !== null ? $daysUntil : '—' }}</p>
                </div>
            </div>
        </div>

        <form id="update-reminder-form" action="{{ route('reminders.update', $reminder) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="card card-pad">
                <div class="mb-5 flex items-center gap-3">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-brand-50 text-brand-600">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="h-4.5 w-4.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5"/>
                        </svg>
                    </span>
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">Notification timing</h3>
                        <p class="text-xs text-slate-500">Currently notifies {{ $reminder->days_before }} day{{ $reminder->days_before === 1 ? '' : 's' }} before renewal</p>
                    </div>
                </div>

                <div>
                    <label for="days_before" class="label">Days before renewal *</label>
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                        <input id="days_before" type="number" name="days_before" min="0" max="365" required
                               value="{{ old('days_before', $reminder->days_before) }}"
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
                    <p class="hint">Saving re-arms the reminder so it fires again for the current billing cycle.</p>
                </div>
            </div>
        </form>

        <div class="flex flex-col-reverse gap-3 sm:flex-row sm:items-center">
            <form action="{{ route('reminders.destroy', $reminder) }}" method="POST"
                  onsubmit="return confirm('Remove the reminder for &quot;{{ $subscription->name }}&quot;?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-danger">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="h-4 w-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"/>
                    </svg>
                    Delete reminder
                </button>
            </form>
            <div class="flex flex-col-reverse gap-3 sm:ms-auto sm:flex-row">
                <a href="{{ route('reminders.index') }}" class="btn-secondary">Cancel</a>
                <button type="submit" form="update-reminder-form" class="btn-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="h-4 w-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Z"/>
                    </svg>
                    Save Changes
                </button>
            </div>
        </div>
    </div>
</x-app-layout>
