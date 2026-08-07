<x-app-layout>
    <x-slot name="header">
        <h2 class="truncate text-lg font-bold text-slate-900">Reminders</h2>
    </x-slot>

    @php
        $statusMeta = [
            'due' => ['label' => 'Fires today', 'class' => 'badge-amber'],
            'pending' => ['label' => 'Pending', 'class' => 'badge-brand'],
            'sent' => ['label' => 'Sent', 'class' => 'badge-green'],
            'missed' => ['label' => 'Window missed', 'class' => 'badge-red'],
            'paused' => ['label' => 'Subscription paused', 'class' => 'badge-slate'],
            'no-date' => ['label' => 'No billing date', 'class' => 'badge-slate'],
        ];
    @endphp

    <div class="space-y-6" x-data="{ filter: 'all' }">
        {{-- Scheduler monitor strip --}}
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
            <div class="card card-pad !p-4 sm:!p-5">
                <div class="flex items-center gap-2.5">
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="h-4 w-4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                        </svg>
                    </span>
                    <div class="min-w-0">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Scheduler last run</p>
                        <p class="mt-0.5 truncate text-sm font-bold text-slate-900">{{ $lastRun ?? 'Not run yet' }}</p>
                    </div>
                </div>
            </div>
            <div class="card card-pad !p-4 sm:!p-5">
                <div class="flex items-center gap-2.5">
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-brand-50 text-brand-600">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="h-4 w-4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75"/>
                        </svg>
                    </span>
                    <div class="min-w-0">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Sent on last run</p>
                        <p class="mt-0.5 truncate text-sm font-bold text-slate-900">{{ $lastSent }} notification{{ $lastSent === 1 ? '' : 's' }}</p>
                    </div>
                </div>
            </div>
            <div class="card card-pad !p-4 sm:!p-5">
                <div class="flex items-center gap-2.5">
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-violet-50 text-violet-600">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="h-4 w-4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5"/>
                        </svg>
                    </span>
                    <div class="min-w-0">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Next scheduled run</p>
                        <p class="mt-0.5 truncate text-sm font-bold text-slate-900">Daily at 09:00</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Stats + actions --}}
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div class="grid grid-cols-2 gap-3 sm:grid-cols-4 lg:min-w-0 lg:flex-1">
                <div class="card card-pad !p-4">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Total</p>
                    <p class="mt-1 text-xl font-bold text-slate-900 sm:text-2xl">{{ $stats['total'] }}</p>
                </div>
                <div class="card card-pad !p-4">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Pending</p>
                    <p class="mt-1 text-xl font-bold text-brand-600 sm:text-2xl">{{ $stats['pending'] }}</p>
                </div>
                <div class="card card-pad !p-4">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Due today</p>
                    <p class="mt-1 text-xl font-bold text-amber-600 sm:text-2xl">{{ $stats['due'] }}</p>
                </div>
                <div class="card card-pad !p-4">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Sent</p>
                    <p class="mt-1 text-xl font-bold text-emerald-600 sm:text-2xl">{{ $stats['sent'] }}</p>
                </div>
            </div>
            <a href="{{ route('reminders.create') }}" class="btn-primary self-start lg:self-auto">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" class="h-4 w-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                </svg>
                New Reminder
            </a>
        </div>

        @if ($reminders->count() > 0)
            {{-- Filter tabs --}}
            <div class="flex flex-wrap gap-2">
                @foreach (['all' => 'All', 'pending' => 'Pending', 'due' => 'Due today', 'sent' => 'Sent', 'missed' => 'Missed'] as $key => $label)
                    <button @click="filter = '{{ $key }}'"
                            class="rounded-full px-3.5 py-1.5 text-xs font-semibold transition"
                            :class="filter === '{{ $key }}' ? 'bg-slate-900 text-white shadow-sm' : 'bg-white text-slate-600 ring-1 ring-inset ring-slate-200 hover:bg-slate-50'">
                        {{ $label }}
                    </button>
                @endforeach
            </div>

            {{-- Desktop table --}}
            <div class="card hidden overflow-hidden md:block">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[820px]">
                        <thead>
                            <tr class="border-b border-slate-100 bg-slate-50/60">
                                <th class="th">Subscription</th>
                                <th class="th">Vendor</th>
                                <th class="th">Remind</th>
                                <th class="th">Next billing</th>
                                <th class="th">Status</th>
                                <th class="th text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($reminders as $reminder)
                                @php
                                    $meta = $statusMeta[$reminder->status];
                                    $daysUntil = $reminder->subscription->getDaysUntilBilling();
                                @endphp
                                <tr x-show="filter === 'all' || filter === '{{ $reminder->status }}'"
                                    data-reminder-row-d
                                    class="group transition hover:bg-slate-50/70">
                                    <td class="td">
                                        <a href="{{ route('subscriptions.show', $reminder->subscription) }}" class="font-semibold text-slate-800 group-hover:text-brand-600">
                                            {{ $reminder->subscription->name }}
                                        </a>
                                    </td>
                                    <td class="td">
                                        <span class="inline-flex items-center gap-2 text-slate-500">
                                            <x-avatar :name="$reminder->subscription->vendor->name" class="h-6 w-6 text-[9px]" />
                                            {{ $reminder->subscription->vendor->name }}
                                        </span>
                                    </td>
                                    <td class="td">
                                        <span class="badge-slate">{{ $reminder->days_before }} day{{ $reminder->days_before === 1 ? '' : 's' }} before</span>
                                    </td>
                                    <td class="td text-slate-500">
                                        {{ $reminder->subscription->next_billing_date?->format('M d, Y') ?? '—' }}
                                    </td>
                                    <td class="td">
                                        <span class="{{ $meta['class'] }}">{{ $meta['label'] }}</span>
                                        @if ($reminder->status === 'pending' && $daysUntil !== null)
                                            <span class="mt-1 block text-xs text-slate-400">fires in {{ max($daysUntil - $reminder->days_before, 0) }} day{{ $daysUntil - $reminder->days_before === 1 ? '' : 's' }}</span>
                                        @elseif ($reminder->status === 'sent' && $reminder->notified_at)
                                            <span class="mt-1 block text-xs text-slate-400">{{ $reminder->notified_at->format('M d, H:i') }}</span>
                                        @elseif ($reminder->status === 'missed' && $daysUntil !== null)
                                            <span class="mt-1 block text-xs text-slate-400">{{ $daysUntil < 0 ? 'billing date passed' : 'billing closer than reminder window' }}</span>
                                        @endif
                                    </td>
                                    <td class="td">
                                        <div class="flex items-center justify-end gap-1">
                                            <a href="{{ route('reminders.edit', $reminder) }}"
                                               class="btn-ghost btn-sm" title="Edit reminder">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="h-4 w-4">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125"/>
                                                </svg>
                                            </a>
                                            <form action="{{ route('reminders.destroy', $reminder) }}" method="POST"
                                                  onsubmit="return confirm('Remove the reminder for &quot;{{ $reminder->subscription->name }}&quot;?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-ghost btn-sm !text-rose-600 hover:!bg-rose-50" title="Delete reminder">
                                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="h-4 w-4">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"/>
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                            <tr x-show="filter !== 'all' && [...$root.querySelectorAll('[data-reminder-row-d]')].every(el => el.style.display === 'none')" style="display: none;">
                                <td colspan="6" class="td py-10 text-center">
                                    <p class="text-sm text-slate-500">No reminders match this filter.</p>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Mobile cards --}}
            <div class="space-y-3 md:hidden">
                @foreach ($reminders as $reminder)
                    @php
                        $meta = $statusMeta[$reminder->status];
                        $daysUntil = $reminder->subscription->getDaysUntilBilling();
                    @endphp
                    <div x-show="filter === 'all' || filter === '{{ $reminder->status }}'"
                         data-reminder-row-m
                         class="card card-pad !p-4">
                        <div class="flex items-center gap-3">
                            <x-avatar :name="$reminder->subscription->vendor->name" class="h-10 w-10 text-xs" />
                            <div class="min-w-0 flex-1">
                                <a href="{{ route('subscriptions.show', $reminder->subscription) }}" class="block truncate text-sm font-bold text-slate-900">
                                    {{ $reminder->subscription->name }}
                                </a>
                                <p class="truncate text-xs text-slate-500">{{ $reminder->subscription->vendor->name }}</p>
                            </div>
                            <span class="{{ $meta['class'] }}">{{ $meta['label'] }}</span>
                        </div>
                        <div class="mt-3 flex items-center justify-between border-t border-slate-100 pt-3">
                            <div class="space-y-0.5">
                                <p class="text-xs text-slate-500">
                                    <span class="font-semibold text-slate-700">{{ $reminder->days_before }} day{{ $reminder->days_before === 1 ? '' : 's' }}</span> before · next billing
                                    <span class="font-semibold text-slate-700">{{ $reminder->subscription->next_billing_date?->format('M d') ?? '—' }}</span>
                                </p>
                                @if ($reminder->status === 'pending' && $daysUntil !== null)
                                    <p class="text-xs text-brand-600">Fires in {{ max($daysUntil - $reminder->days_before, 0) }} day(s)</p>
                                @elseif ($reminder->status === 'sent' && $reminder->notified_at)
                                    <p class="text-xs text-emerald-600">Sent {{ $reminder->notified_at->format('M d, H:i') }}</p>
                                @elseif ($reminder->status === 'missed' && $daysUntil !== null)
                                    <p class="text-xs text-rose-500">{{ $daysUntil < 0 ? 'Billing date passed' : 'Window missed' }}</p>
                                @endif
                            </div>
                            <div class="flex items-center gap-1">
                                <a href="{{ route('reminders.edit', $reminder) }}" class="btn-ghost btn-sm !p-2" title="Edit">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="h-4 w-4">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125"/>
                                    </svg>
                                </a>
                                <form action="{{ route('reminders.destroy', $reminder) }}" method="POST"
                                      onsubmit="return confirm('Remove the reminder for &quot;{{ $reminder->subscription->name }}&quot;?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-ghost btn-sm !p-2 !text-rose-600 hover:!bg-rose-50" title="Delete">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="h-4 w-4">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"/>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
                <div x-show="filter !== 'all' && [...$root.querySelectorAll('[data-reminder-row-m]')].every(el => el.style.display === 'none')"
                     style="display: none;"
                     class="card card-pad py-10 text-center">
                    <p class="text-sm text-slate-500">No reminders match this filter.</p>
                </div>
            </div>
        @else
            {{-- Empty state --}}
            <div class="card card-pad py-16 text-center">
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-amber-50">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" class="h-7 w-7 text-amber-600">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0"/>
                    </svg>
                </div>
                <h3 class="mt-4 text-lg font-bold text-slate-900">No reminders yet</h3>
                <p class="mx-auto mt-1 max-w-sm text-sm text-slate-500">
                    Set a reminder on any subscription and we'll email you before the next charge — no more surprise renewals.
                </p>
                <a href="{{ route('reminders.create') }}" class="btn-primary mt-6">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" class="h-4 w-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                    </svg>
                    Create your first reminder
                </a>
            </div>
        @endif
    </div>
</x-app-layout>
