<x-app-layout>
    <x-slot name="header">
        <h2 class="truncate text-lg font-bold text-slate-900">Executive Summary</h2>
    </x-slot>

    @php
        $hour = now()->hour;
        $greeting = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');

        // Donut chart segments (annual cost by billing period)
        $periodTotal = (float) $periodBreakdown->sum();
        $donutColors = ['monthly' => '#6366f1', 'yearly' => '#8b5cf6', 'one-time' => '#e879f9'];
        $donutSegments = [];
        $accumulated = 0.0;
        $radius = 42;
        $circumference = 2 * M_PI * $radius;

        if ($periodTotal > 0) {
            foreach (['monthly', 'yearly', 'one-time'] as $period) {
                $value = (float) $periodBreakdown[$period];
                if ($value <= 0) {
                    continue;
                }
                $length = ($value / $periodTotal) * $circumference;
                $donutSegments[] = [
                    'period' => $period,
                    'value' => $value,
                    'color' => $donutColors[$period],
                    'dasharray' => round($length, 2).' '.round($circumference - $length, 2),
                    'dashoffset' => round(-$accumulated, 2),
                ];
                $accumulated += $length;
            }
        }
    @endphp

    <div class="space-y-6">
        {{-- Greeting --}}
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">{{ $greeting }}, {{ Auth::user()->name }} 👋</h1>
                <p class="mt-1 text-sm text-slate-500">{{ now()->format('l, F j, Y') }} — here's how your subscriptions are looking.</p>
            </div>
            <div class="flex flex-wrap items-center gap-3 self-start sm:self-auto">
                <div class="text-xs font-medium text-slate-500">
                    @if ($usdToIdrRate !== null)
                        <span class="font-semibold text-slate-700">USD/IDR</span> {{ number_format($usdToIdrRate, 0, ',', '.') }}
                    @else
                        <span class="text-slate-400">USD/IDR unavailable</span>
                    @endif
                </div>
                {{-- Display currency selector --}}
                <form action="{{ route('dashboard') }}" method="GET" class="flex items-center gap-2">
                    <label for="display-currency" class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Display</label>
                    <div class="relative">
                        <select id="display-currency" name="currency" onchange="this.form.submit()"
                                class="input !w-auto appearance-none !pe-9 !py-2 text-sm font-semibold">
                            <option value="USD" {{ $displayCurrency === 'USD' ? 'selected' : '' }}>USD $</option>
                            <option value="IDR" {{ $displayCurrency === 'IDR' ? 'selected' : '' }}>IDR Rp</option>
                        </select>
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="pointer-events-none absolute right-3 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-slate-400">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5"/>
                        </svg>
                    </div>
                </form>
                <a href="{{ route('subscriptions.index') }}" class="btn-secondary btn-sm">
                    View all subscriptions
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="h-3.5 w-3.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/>
                    </svg>
                </a>
            </div>
        </div>

        @if ($totalSubscriptions > 0)
            {{-- KPI cards --}}
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
                <div class="card card-pad animate-fade-up">
                    <div class="flex items-center gap-4">
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-brand-50 text-brand-600">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="h-5 w-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                            </svg>
                        </span>
                        <div class="min-w-0">
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Active Subscriptions</p>
                            <p class="mt-0.5 text-2xl font-bold text-slate-900">{{ $activeSubscriptions }}</p>
                        </div>
                    </div>
                    <p class="mt-3 border-t border-slate-100 pt-3 text-xs text-slate-500">
                        {{ $totalSubscriptions }} total · {{ $inactiveSubscriptions }} paused
                    </p>
                </div>

                <div class="card card-pad animate-fade-up" style="animation-delay: 60ms">
                    <div class="flex items-center gap-4">
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="h-5 w-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 0 1 3 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 0 0-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 0 1-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 0 0 3 15h-.75M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm3 0h.008v.008H18V10.5Zm-12 0h.008v.008H6V10.5Z"/>
                            </svg>
                        </span>
                        <div class="min-w-0">
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Avg Monthly Spend</p>
                            <p class="mt-0.5 text-2xl font-bold text-slate-900">{{ $formatMoney($monthlyAverage) }}</p>
                        </div>
                    </div>
                    <p class="mt-3 border-t border-slate-100 pt-3 text-xs text-slate-500">{{ $formatMoney($totalMonthly) }}/mo in monthly plans</p>
                </div>

                <div class="card card-pad animate-fade-up" style="animation-delay: 120ms">
                    <div class="flex items-center gap-4">
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-violet-50 text-violet-600">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="h-5 w-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5"/>
                            </svg>
                        </span>
                        <div class="min-w-0">
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Estimated Annual Cost</p>
                            <p class="mt-0.5 text-2xl font-bold text-slate-900">{{ $formatMoney($estimatedAnnualCost) }}</p>
                        </div>
                    </div>
                    <p class="mt-3 border-t border-slate-100 pt-3 text-xs text-slate-500">{{ $formatMoney($totalYearly) }}/yr in yearly plans</p>
                </div>

                <div class="card card-pad animate-fade-up" style="animation-delay: 180ms">
                    <div class="flex items-center gap-4">
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="h-5 w-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0M3.124 7.5A8.969 8.969 0 0 1 5.292 3m13.416 0a8.969 8.969 0 0 1 2.168 4.5"/>
                            </svg>
                        </span>
                        <div class="min-w-0">
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Renewals (30 days)</p>
                            <p class="mt-0.5 text-2xl font-bold text-slate-900">{{ $upcomingCount }}</p>
                        </div>
                    </div>
                    <p class="mt-3 border-t border-slate-100 pt-3 text-xs text-slate-500">
                        @if ($dueSoonCount > 0)
                            <span class="font-semibold text-rose-600">{{ $dueSoonCount }} due within 7 days</span>
                        @else
                            No renewals due this week
                        @endif
                    </p>
                </div>
            </div>

            {{-- Charts row --}}
            <div class="grid grid-cols-1 gap-4 xl:grid-cols-3">
                {{-- Donut: spend by billing period --}}
                <div class="card card-pad animate-fade-up" style="animation-delay: 220ms">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-sm font-bold text-slate-900">Spend by billing period</h3>
                            <p class="text-xs text-slate-500">Annual cost distribution</p>
                        </div>
                    </div>

                    <div class="mt-5 flex flex-col items-center gap-6 sm:flex-row sm:justify-center">
                        <div class="relative h-40 w-40 shrink-0">
                            <svg viewBox="0 0 100 100" class="h-full w-full -rotate-90">
                                <circle cx="50" cy="50" r="{{ $radius }}" fill="none" stroke="#f1f5f9" stroke-width="11" />
                                @foreach ($donutSegments as $segment)
                                    <circle cx="50" cy="50" r="{{ $radius }}" fill="none" stroke="{{ $segment['color'] }}"
                                            stroke-width="11" stroke-linecap="butt"
                                            stroke-dasharray="{{ $segment['dasharray'] }}"
                                            stroke-dashoffset="{{ $segment['dashoffset'] }}" />
                                @endforeach
                            </svg>
                            <div class="absolute inset-0 flex flex-col items-center justify-center px-2 text-center">
                                <span class="{{ $displayCurrency === 'IDR' ? 'text-sm' : 'text-lg' }} font-bold leading-tight text-slate-900">{{ $formatMoney($estimatedAnnualCost) }}</span>
                                <span class="text-[11px] font-medium text-slate-400">per year</span>
                            </div>
                        </div>

                        <ul class="w-full max-w-[200px] space-y-3">
                            @foreach ($donutSegments as $segment)
                                <li class="flex items-center gap-2.5 text-sm">
                                    <span class="h-2.5 w-2.5 rounded-full" style="background-color: {{ $segment['color'] }}"></span>
                                    <span class="capitalize text-slate-600">{{ str_replace('-', ' ', $segment['period']) }}</span>
                                    <span class="ms-auto font-semibold text-slate-900">{{ $formatMoney($segment['value']) }}</span>
                                </li>
                            @endforeach
                            @if ($periodTotal <= 0)
                                <li class="text-sm text-slate-400">No active spend yet</li>
                            @endif
                        </ul>
                    </div>
                </div>

                {{-- Vendor spend bars --}}
                <div class="card card-pad animate-fade-up xl:col-span-2" style="animation-delay: 260ms">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-sm font-bold text-slate-900">Top vendors by annual spend</h3>
                            <p class="text-xs text-slate-500">Where your money goes</p>
                        </div>
                        <a href="{{ route('vendors.index') }}" class="text-xs font-semibold text-brand-600 hover:text-brand-700">All vendors →</a>
                    </div>

                    <div class="mt-5 space-y-4">
                        @forelse ($vendorSpend as $vendorName => $amount)
                            @php
                                $pct = $maxVendorSpend > 0 ? ($amount / $maxVendorSpend) * 100 : 0;
                                $share = $estimatedAnnualCost > 0 ? ($amount / $estimatedAnnualCost) * 100 : 0;
                            @endphp
                            <div>
                                <div class="mb-1.5 flex items-center gap-2">
                                    <x-avatar :name="$vendorName" class="h-6 w-6 text-[9px]" />
                                    <span class="text-sm font-medium text-slate-700">{{ $vendorName }}</span>
                                    <span class="ms-auto text-sm font-semibold text-slate-900">{{ $formatMoney($amount) }}</span>
                                    <span class="w-12 text-right text-xs text-slate-400">{{ number_format($share, 1) }}%</span>
                                </div>
                                <div class="h-2 overflow-hidden rounded-full bg-slate-100">
                                    <div class="h-full rounded-full bg-gradient-to-r from-brand-500 to-violet-500 transition-all duration-700"
                                         style="width: {{ max($pct, 2) }}%"></div>
                                </div>
                            </div>
                        @empty
                            <p class="py-8 text-center text-sm text-slate-400">No active subscriptions to rank.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- Bottom row: upcoming + recent --}}
            <div class="grid grid-cols-1 gap-4 xl:grid-cols-3">
                {{-- Upcoming renewals --}}
                <div class="card card-pad animate-fade-up" style="animation-delay: 300ms">
                    <div class="flex items-center justify-between">
                        <h3 class="text-sm font-bold text-slate-900">Upcoming renewals</h3>
                        <span class="badge-brand">{{ $upcomingCount }} next 30 days</span>
                    </div>

                    <div class="mt-4 divide-y divide-slate-100">
                        @forelse ($upcomingSubscriptions->take(5) as $subscription)
                            @php
                                $days = $subscription->getDaysUntilBilling();
                                $badgeClass = $days <= 3 ? 'badge-red' : ($days <= 7 ? 'badge-amber' : 'badge-slate');
                            @endphp
                            <a href="{{ route('subscriptions.show', $subscription) }}" class="group flex items-center gap-3 py-3">
                                <x-avatar :name="$subscription->vendor?->name" class="h-9 w-9 text-[10px]" />
                                <span class="min-w-0 flex-1">
                                    <span class="block truncate text-sm font-semibold text-slate-800 group-hover:text-brand-600">{{ $subscription->name }}</span>
                                    <span class="block text-xs text-slate-400">{{ $subscription->next_billing_date?->format('M d, Y') }}</span>
                                </span>
                                <span class="text-right">
                                    <span class="block text-sm font-semibold text-slate-900">{{ $formatMoney($subscription->usd_amount) }}</span>
                                    <span class="{{ $badgeClass }} mt-1 !px-2 !py-0.5 text-[10px]">{{ $days }} day{{ $days === 1 ? '' : 's' }}</span>
                                </span>
                            </a>
                        @empty
                            <div class="py-10 text-center">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="mx-auto h-10 w-10 text-slate-300">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5"/>
                                </svg>
                                <p class="mt-3 text-sm font-medium text-slate-500">All caught up!</p>
                                <p class="text-xs text-slate-400">No renewals in the next 30 days.</p>
                            </div>
                        @endforelse
                    </div>

                    @if ($upcomingCount > 5)
                        <a href="{{ route('subscriptions.index') }}" class="mt-2 block text-center text-xs font-semibold text-brand-600 hover:text-brand-700">
                            See all {{ $upcomingCount }} renewals →
                        </a>
                    @endif
                </div>

                {{-- Recent subscriptions --}}
                <div class="card card-pad animate-fade-up xl:col-span-2" style="animation-delay: 340ms">
                    <div class="flex items-center justify-between">
                        <h3 class="text-sm font-bold text-slate-900">Recently added</h3>
                        <a href="{{ route('subscriptions.create') }}" class="text-xs font-semibold text-brand-600 hover:text-brand-700">+ Add new</a>
                    </div>

                    <div class="mt-3 overflow-x-auto">
                        <table class="w-full min-w-[520px]">
                            <thead>
                                <tr class="border-b border-slate-100">
                                    <th class="th">Subscription</th>
                                    <th class="th">Vendor</th>
                                    <th class="th">Amount</th>
                                    <th class="th">Billing</th>
                                    <th class="th">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse ($recentSubscriptions as $subscription)
                                    <tr class="group hover:bg-slate-50/70">
                                        <td class="td">
                                            <a href="{{ route('subscriptions.show', $subscription) }}" class="flex items-center gap-3">
                                                <x-avatar :name="$subscription->vendor?->name" class="h-8 w-8 text-[10px]" />
                                                <span class="font-semibold text-slate-800 group-hover:text-brand-600">{{ $subscription->name }}</span>
                                            </a>
                                        </td>
                                        <td class="td text-slate-500">{{ $subscription->vendor?->name }}</td>
                                        <td class="td font-semibold text-slate-900">{{ $formatMoney($subscription->usd_amount) }}</td>
                                        <td class="td"><span class="badge-slate">{{ ucfirst(str_replace('-', ' ', $subscription->billing_period)) }}</span></td>
                                        <td class="td">
                                            @if ($subscription->is_active)
                                                <span class="badge-green">Active</span>
                                            @else
                                                <span class="badge-red">Paused</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="td py-10 text-center text-slate-400">No subscriptions yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @else
            {{-- Empty state --}}
            <div class="card animate-fade-up overflow-hidden">
                <div class="bg-gradient-to-br from-brand-600 via-violet-600 to-fuchsia-600 px-6 py-14 text-center sm:px-10">
                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-white/15 ring-1 ring-inset ring-white/25">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="h-8 w-8 text-white">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a2.25 2.25 0 0 0-2.25-2.25H15a3 3 0 1 1-6 0H5.25A2.25 2.25 0 0 0 3 12m18 0v6a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 18v-6m18 0V9M3 12V9m18 0a2.25 2.25 0 0 0-2.25-2.25H5.25A2.25 2.25 0 0 0 3 9m18 0V6a2.25 2.25 0 0 0-2.25-2.25H5.25A2.25 2.25 0 0 0 3 6v3"/>
                        </svg>
                    </div>
                    <h2 class="mt-5 text-xl font-bold text-white">Your subscription overview starts here</h2>
                    <p class="mx-auto mt-2 max-w-md text-sm leading-relaxed text-white/80">
                        Add your first subscription and TrackSubs will turn it into a clear executive summary — total spend, upcoming renewals, and vendor breakdowns at a glance.
                    </p>
                    <div class="mt-6 flex flex-col justify-center gap-3 sm:flex-row">
                        <a href="{{ route('subscriptions.create') }}" class="btn bg-white text-brand-700 shadow-lg hover:bg-brand-50">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" class="h-4 w-4">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                            </svg>
                            Add your first subscription
                        </a>
                        <a href="{{ route('vendors.create') }}" class="btn bg-white/10 text-white ring-1 ring-inset ring-white/30 hover:bg-white/20">
                            Create a vendor
                        </a>
                    </div>
                </div>
            </div>
        @endif
    </div>
</x-app-layout>
