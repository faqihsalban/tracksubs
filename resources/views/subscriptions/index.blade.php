<x-app-layout>
    <x-slot name="header">
        <h2 class="truncate text-lg font-bold text-slate-900">Subscriptions</h2>
    </x-slot>

    <div class="space-y-6" x-data="{ q: '' }">
        {{-- Stats strip --}}
        <div class="grid grid-cols-3 gap-3 sm:gap-4">
            <div class="card card-pad !p-4 sm:!p-5">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Total</p>
                <p class="mt-1 text-xl font-bold text-slate-900 sm:text-2xl">{{ $totalCount }}</p>
            </div>
            <div class="card card-pad !p-4 sm:!p-5">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Active</p>
                <p class="mt-1 text-xl font-bold text-emerald-600 sm:text-2xl">{{ $activeCount }}</p>
            </div>
            <div class="card card-pad !p-4 sm:!p-5">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Monthly spend</p>
                <p class="mt-1 text-xl font-bold text-brand-600 sm:text-2xl">${{ number_format($monthlySpend, 0) }}</p>
            </div>
        </div>

        {{-- Toolbar --}}
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div class="relative w-full sm:max-w-xs">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/>
                </svg>
                <input type="search" x-model="q" placeholder="Search subscriptions…"
                       class="input !rounded-full !pl-10" aria-label="Search subscriptions">
            </div>
            <a href="{{ route('subscriptions.create') }}" class="btn-primary">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" class="h-4 w-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                </svg>
                Add Subscription
            </a>
        </div>

        @if ($subscriptions->count() > 0)
            {{-- Desktop table --}}
            <div class="card hidden overflow-hidden md:block">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[760px]">
                        <thead>
                            <tr class="border-b border-slate-100 bg-slate-50/60">
                                <th class="th">Subscription</th>
                                <th class="th">Vendor</th>
                                <th class="th">Amount</th>
                                <th class="th">Billing</th>
                                <th class="th">Next billing</th>
                                <th class="th">Status</th>
                                <th class="th text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($subscriptions as $subscription)
                                <tr x-show="q === '' || $el.textContent.toLowerCase().includes(q.toLowerCase())"
                                    data-sub-row-d
                                    class="group transition hover:bg-slate-50/70">
                                    <td class="td">
                                        <a href="{{ route('subscriptions.show', $subscription) }}" class="font-semibold text-slate-800 group-hover:text-brand-600">
                                            {{ $subscription->name }}
                                        </a>
                                    </td>
                                    <td class="td">
                                        <span class="inline-flex items-center gap-2 text-slate-500">
                                            <x-avatar :name="$subscription->vendor->name" class="h-6 w-6 text-[9px]" />
                                            {{ $subscription->vendor->name }}
                                        </span>
                                    </td>
                                    <td class="td font-semibold text-slate-900">{{ $subscription->currency }} {{ number_format($subscription->amount, 2) }}</td>
                                    <td class="td"><span class="badge-slate">{{ ucfirst(str_replace('-', ' ', $subscription->billing_period)) }}</span></td>
                                    <td class="td text-slate-500">
                                        @if ($subscription->next_billing_date)
                                            {{ $subscription->next_billing_date->format('M d, Y') }}
                                        @else
                                            <span class="text-slate-300">—</span>
                                        @endif
                                    </td>
                                    <td class="td">
                                        @if ($subscription->is_active)
                                            <span class="badge-green">Active</span>
                                        @else
                                            <span class="badge-red">Paused</span>
                                        @endif
                                    </td>
                                    <td class="td">
                                        <div class="flex items-center justify-end gap-1">
                                            <a href="{{ route('subscriptions.show', $subscription) }}"
                                               class="btn-ghost btn-sm" title="View">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="h-4 w-4">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z"/>
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                                                </svg>
                                            </a>
                                            <a href="{{ route('subscriptions.edit', $subscription) }}"
                                               class="btn-ghost btn-sm" title="Edit">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="h-4 w-4">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10"/>
                                                </svg>
                                            </a>
                                            <form action="{{ route('subscriptions.destroy', $subscription) }}" method="POST" onsubmit="return confirm('Delete &quot;{{ $subscription->name }}&quot;? This cannot be undone.')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-ghost btn-sm !text-rose-600 hover:!bg-rose-50" title="Delete">
                                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="h-4 w-4">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"/>
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                            <tr x-show="q !== '' && [...$root.querySelectorAll('[data-sub-row-d]')].every(el => el.style.display === 'none')" style="display: none;">
                                <td colspan="7" class="td py-10 text-center">
                                    <p class="text-sm text-slate-500">No subscriptions match “<span x-text="q"></span>”.</p>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Mobile cards --}}
            <div class="space-y-3 md:hidden">
                @foreach ($subscriptions as $subscription)
                    <a x-show="q === '' || $el.textContent.toLowerCase().includes(q.toLowerCase())"
                       data-sub-row-m
                       href="{{ route('subscriptions.show', $subscription) }}"
                       class="card card-pad block !p-4 transition hover:shadow-card-hover">
                        <div class="flex items-center gap-3">
                            <x-avatar :name="$subscription->vendor->name" class="h-10 w-10 text-xs" />
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-bold text-slate-900">{{ $subscription->name }}</p>
                                <p class="truncate text-xs text-slate-500">{{ $subscription->vendor->name }}</p>
                            </div>
                            @if ($subscription->is_active)
                                <span class="badge-green">Active</span>
                            @else
                                <span class="badge-red">Paused</span>
                            @endif
                        </div>
                        <div class="mt-3 flex items-center justify-between border-t border-slate-100 pt-3">
                            <div>
                                <p class="text-base font-bold text-slate-900">{{ $subscription->currency }} {{ number_format($subscription->amount, 2) }}</p>
                                <p class="text-xs text-slate-400">{{ ucfirst(str_replace('-', ' ', $subscription->billing_period)) }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-xs text-slate-400">Next billing</p>
                                <p class="text-xs font-semibold text-slate-600">
                                    {{ $subscription->next_billing_date?->format('M d, Y') ?? '—' }}
                                </p>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>

            {{-- No results for filter --}}
            <div x-show="q !== '' && [...$root.querySelectorAll('[data-sub-row-m]')].every(el => el.style.display === 'none')"
                 style="display: none;"
                 class="card card-pad py-10 text-center md:hidden">
                <p class="text-sm text-slate-500">No subscriptions match “<span x-text="q"></span>”.</p>
            </div>

            {{-- Pagination --}}
            <div class="flex justify-center">
                {{ $subscriptions->links() }}
            </div>
        @else
            {{-- Empty state --}}
            <div class="card card-pad py-16 text-center">
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-brand-50">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" class="h-7 w-7 text-brand-600">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25Z"/>
                    </svg>
                </div>
                <h3 class="mt-4 text-lg font-bold text-slate-900">No subscriptions yet</h3>
                <p class="mx-auto mt-1 max-w-sm text-sm text-slate-500">
                    Track your first subscription to see renewals, spend summaries, and reminders in one place.
                </p>
                <a href="{{ route('subscriptions.create') }}" class="btn-primary mt-6">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" class="h-4 w-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                    </svg>
                    Add your first subscription
                </a>
            </div>
        @endif
    </div>
</x-app-layout>
