<x-app-layout>
    <x-slot name="header">
        <h2 class="truncate text-lg font-bold text-slate-900">{{ $subscription->name }}</h2>
    </x-slot>

    @php
        $daysUntil = $subscription->getDaysUntilBilling();
        $isRenewingSoon = $daysUntil !== null && $daysUntil > 0 && $daysUntil <= 7;
        $isDue = $daysUntil !== null && $daysUntil <= 0;
    @endphp

    <div class="space-y-6">
        {{-- Back link --}}
        <a href="{{ route('subscriptions.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-slate-500 transition hover:text-brand-600">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="h-4 w-4">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/>
            </svg>
            All subscriptions
        </a>

        {{-- Hero card --}}
        <div class="card card-pad">
            <div class="flex flex-col gap-5 sm:flex-row sm:items-center">
                <x-avatar :name="$subscription->vendor?->name" class="h-14 w-14 text-lg" />
                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <h1 class="text-xl font-bold tracking-tight text-slate-900 sm:text-2xl">{{ $subscription->name }}</h1>
                        @if ($subscription->is_active)
                            <span class="badge-green">Active</span>
                        @else
                            <span class="badge-red">Paused</span>
                        @endif
                    </div>
                    @if ($subscription->vendor)
                        <a href="{{ route('vendors.show', $subscription->vendor) }}" class="mt-1 inline-flex items-center gap-1 text-sm text-slate-500 hover:text-brand-600">
                            {{ $subscription->vendor->name }}
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="h-3.5 w-3.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 0 0 3 8.25v10.5A2.25 2.25 0 0 0 5.25 21h10.5A2.25 2.25 0 0 0 18 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/>
                            </svg>
                        </a>
                    @endif
                </div>

                <div class="flex items-center gap-6 sm:flex-col sm:items-end sm:gap-1 sm:text-right">
                    <div>
                        <p class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                            {{ $subscription->currency === 'USD' ? '$' : 'Rp' }}{{ number_format($subscription->amount, $subscription->currency === 'USD' ? 2 : 0) }}
                        </p>
                        <p class="text-xs text-slate-400">per {{ str_replace('-', ' ', $subscription->billing_period) }}</p>
                    </div>
                    <div class="flex gap-2 sm:mt-3">
                        <a href="{{ route('subscriptions.edit', $subscription) }}" class="btn-secondary btn-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="h-3.5 w-3.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125"/>
                            </svg>
                            Edit
                        </a>
                        <form action="{{ route('subscriptions.destroy', $subscription) }}" method="POST"
                              onsubmit="return confirm(@js('Delete "'.$subscription->name.'"? This cannot be undone.'))">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-danger btn-sm">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="h-3.5 w-3.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"/>
                                </svg>
                                Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        {{-- Renewal alert --}}
        @if ($isDue)
            <div class="flex items-start gap-3 rounded-2xl border border-rose-200 bg-rose-50 px-5 py-4">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="mt-0.5 h-5 w-5 shrink-0 text-rose-600">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z"/>
                </svg>
                <div>
                    <p class="text-sm font-bold text-rose-800">This billing date has passed</p>
                    <p class="text-sm text-rose-700">Consider updating the next billing date or pausing the subscription.</p>
                </div>
            </div>
        @elseif ($isRenewingSoon && $subscription->is_active)
            <div class="flex items-start gap-3 rounded-2xl border border-amber-200 bg-amber-50 px-5 py-4">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="mt-0.5 h-5 w-5 shrink-0 text-amber-600">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z"/>
                </svg>
                <div>
                    <p class="text-sm font-bold text-amber-800">Renews in {{ $daysUntil }} day{{ $daysUntil === 1 ? '' : 's' }}</p>
                    <p class="text-sm text-amber-700">You'll be charged {{ $subscription->currency === 'USD' ? '$' : 'Rp' }}{{ number_format($subscription->amount, $subscription->currency === 'USD' ? 2 : 0) }} on {{ $subscription->next_billing_date?->format('M d, Y') }}.</p>
                </div>
            </div>
        @endif

        <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
            {{-- Main column --}}
            <div class="space-y-6 xl:col-span-2">
                {{-- Details --}}
                <div class="card card-pad">
                    <h3 class="text-sm font-bold text-slate-900">Details</h3>
                    <dl class="mt-4 grid grid-cols-2 gap-x-6 gap-y-5 sm:grid-cols-3">
                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400">Billing period</dt>
                            <dd class="mt-1 text-sm font-semibold capitalize text-slate-800">{{ str_replace('-', ' ', $subscription->billing_period) }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400">Start date</dt>
                            <dd class="mt-1 text-sm font-semibold text-slate-800">{{ $subscription->start_date->format('M d, Y') }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400">End date</dt>
                            <dd class="mt-1 text-sm font-semibold text-slate-800">{{ $subscription->end_date?->format('M d, Y') ?? '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400">Next billing</dt>
                            <dd class="mt-1 text-sm font-semibold text-slate-800">{{ $subscription->next_billing_date?->format('M d, Y') ?? '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400">Annual cost</dt>
                            <dd class="mt-1 text-sm font-semibold text-brand-600">${{ number_format($subscription->getAnnualCost(), 2) }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400">Added</dt>
                            <dd class="mt-1 text-sm font-semibold text-slate-800">{{ $subscription->created_at->format('M d, Y') }}</dd>
                        </div>
                    </dl>

                    @if ($subscription->description)
                        <div class="mt-5 border-t border-slate-100 pt-5">
                            <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400">Description</dt>
                            <dd class="mt-2 text-sm leading-relaxed text-slate-600">{{ $subscription->description }}</dd>
                        </div>
                    @endif
                </div>

                {{-- Renewal status --}}
                @if ($daysUntil !== null)
                    <div class="card card-pad">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="text-sm font-bold text-slate-900">Renewal status</h3>
                                <p class="text-xs text-slate-500">Next charge on {{ $subscription->next_billing_date?->format('l, M d, Y') }}</p>
                            </div>
                            <span class="{{ $isDue ? 'badge-red' : ($isRenewingSoon ? 'badge-amber' : 'badge-green') }} text-sm">
                                {{ $isDue ? 'Due' : ($daysUntil <= 7 ? 'Soon' : 'On track') }}
                            </span>
                        </div>
                        <div class="mt-4">
                            @if ($isDue)
                                <p class="text-sm font-medium text-rose-600">This billing date has already passed.</p>
                            @else
                                <p class="text-sm text-slate-600">
                                    <span class="text-2xl font-bold {{ $isRenewingSoon ? 'text-amber-600' : 'text-slate-900' }}">{{ $daysUntil }}</span>
                                    <span class="font-medium"> day{{ $daysUntil === 1 ? '' : 's' }} until renewal</span>
                                </p>
                                <div class="mt-3 h-2 overflow-hidden rounded-full bg-slate-100">
                                    <div class="h-full rounded-full {{ $isRenewingSoon ? 'bg-gradient-to-r from-amber-400 to-orange-500' : 'bg-gradient-to-r from-brand-500 to-violet-500' }}"
                                         style="width: {{ min(100, max(4, (30 - $daysUntil) / 30 * 100)) }}%"></div>
                                </div>
                                <p class="mt-2 text-xs text-slate-400">Countdown toward the next billing date</p>
                            @endif
                        </div>
                    </div>
                @endif
            </div>

            {{-- Sidebar --}}
            <div class="space-y-6">
                {{-- Reminder --}}
                <div class="card card-pad">
                    <div class="flex items-center gap-3">
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="h-4.5 w-4.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0"/>
                            </svg>
                        </span>
                        <div>
                            <h3 class="text-sm font-bold text-slate-900">Renewal reminder</h3>
                            <p class="text-xs text-slate-500">Get notified before the next charge</p>
                        </div>
                    </div>

                    @if ($subscription->reminder)
                        <div class="mt-4 rounded-xl border border-amber-200 bg-amber-50/60 p-4">
                            <p class="text-sm font-semibold text-amber-800">Reminder set</p>
                            <p class="mt-0.5 text-xs text-amber-700">Notifies you {{ $subscription->reminder->days_before }} day{{ $subscription->reminder->days_before === 1 ? '' : 's' }} before renewal.</p>
                            @if ($subscription->reminder->is_notified)
                                <p class="mt-2 inline-flex items-center gap-1 rounded-full bg-emerald-100 px-2 py-0.5 text-[11px] font-semibold text-emerald-700">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" class="h-3 w-3">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/>
                                    </svg>
                                    Notified {{ $subscription->reminder->notified_at?->format('M d, Y') }}
                                </p>
                            @endif
                        </div>
                        <form action="{{ route('reminders.destroy', $subscription->reminder) }}" method="POST" class="mt-3"
                              onsubmit="return confirm('Remove this reminder?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-ghost btn-sm w-full !text-rose-600 hover:!bg-rose-50">
                                Remove reminder
                            </button>
                        </form>
                    @else
                        <form action="{{ route('reminders.subscription.store', $subscription) }}" method="POST" class="mt-4 space-y-3">
                            @csrf
                            <div>
                                <label for="days_before" class="label">Days before renewal</label>
                                <input id="days_before" type="number" name="days_before" min="0" max="365" value="7" required
                                       class="input">
                            </div>
                            <button type="submit" class="btn-primary w-full">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="h-4 w-4">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                                </svg>
                                Set reminder
                            </button>
                        </form>
                    @endif
                </div>

                {{-- Vendor summary --}}
                @if ($subscription->vendor)
                <div class="card card-pad">
                    <div class="flex items-center gap-3">
                        <x-avatar :name="$subscription->vendor->name" class="h-10 w-10 text-xs" />
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-bold text-slate-900">{{ $subscription->vendor->name }}</p>
                            @if ($subscription->vendor->website)
                                <a href="{{ $subscription->vendor->website }}" target="_blank" rel="noopener"
                                   class="inline-flex items-center gap-1 text-xs font-semibold text-brand-600 hover:text-brand-700">
                                    Visit website
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="h-3 w-3">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 0 0 3 8.25v10.5A2.25 2.25 0 0 0 5.25 21h10.5A2.25 2.25 0 0 0 18 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/>
                                    </svg>
                                </a>
                            @endif
                        </div>
                    </div>
                    <a href="{{ route('vendors.show', $subscription->vendor) }}" class="btn-secondary btn-sm mt-4 w-full">
                        View vendor page
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
