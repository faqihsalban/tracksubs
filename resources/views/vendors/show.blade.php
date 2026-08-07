<x-app-layout>
    <x-slot name="header">
        <h2 class="truncate text-lg font-bold text-slate-900">{{ $vendor->name }}</h2>
    </x-slot>

    <div class="space-y-6">
        {{-- Back link --}}
        <a href="{{ route('vendors.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-slate-500 transition hover:text-brand-600">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="h-4 w-4">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/>
            </svg>
            All vendors
        </a>

        {{-- Hero card --}}
        <div class="card card-pad">
            <div class="flex flex-col gap-5 sm:flex-row sm:items-center">
                <x-avatar :name="$vendor->name" class="h-14 w-14 text-lg" />
                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <h1 class="text-xl font-bold tracking-tight text-slate-900 sm:text-2xl">{{ $vendor->name }}</h1>
                        <span class="badge-brand">{{ $vendor->subscriptions_count }} subscription{{ $vendor->subscriptions_count === 1 ? '' : 's' }}</span>
                    </div>
                    @if ($vendor->website)
                        <a href="{{ $vendor->website }}" target="_blank" rel="noopener"
                           class="mt-1 inline-flex items-center gap-1 text-sm font-semibold text-brand-600 hover:text-brand-700">
                            {{ parse_url($vendor->website, PHP_URL_HOST) ?: $vendor->website }}
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="h-3.5 w-3.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 0 0 3 8.25v10.5A2.25 2.25 0 0 0 5.25 21h10.5A2.25 2.25 0 0 0 18 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/>
                            </svg>
                        </a>
                    @endif
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('vendors.edit', $vendor) }}" class="btn-secondary btn-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="h-3.5 w-3.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125"/>
                        </svg>
                        Edit
                    </a>
                    <form action="{{ route('vendors.destroy', $vendor) }}" method="POST"
                          onsubmit="return confirm('Delete vendor &quot;{{ $vendor->name }}&quot;? Associated subscriptions will be kept.')">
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

        @if ($vendor->description)
            <div class="card card-pad">
                <h3 class="text-sm font-bold text-slate-900">About {{ $vendor->name }}</h3>
                <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $vendor->description }}</p>
            </div>
        @endif

        {{-- Subscriptions --}}
        <div class="card">
            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4 sm:px-6">
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Subscriptions</h3>
                    <p class="text-xs text-slate-500">Everything you track with this vendor</p>
                </div>
                <a href="{{ route('subscriptions.create') }}" class="btn-primary btn-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" class="h-3.5 w-3.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                    </svg>
                    Add
                </a>
            </div>

            @if ($vendor->subscriptions->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[640px]">
                        <thead>
                            <tr class="border-b border-slate-100 bg-slate-50/60">
                                <th class="th">Name</th>
                                <th class="th">Amount</th>
                                <th class="th">Billing</th>
                                <th class="th">Next billing</th>
                                <th class="th">Status</th>
                                <th class="th text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($vendor->subscriptions as $subscription)
                                <tr class="group transition hover:bg-slate-50/70">
                                    <td class="td">
                                        <a href="{{ route('subscriptions.show', $subscription) }}" class="font-semibold text-slate-800 group-hover:text-brand-600">
                                            {{ $subscription->name }}
                                        </a>
                                    </td>
                                    <td class="td font-semibold text-slate-900">{{ $subscription->currency }} {{ number_format($subscription->amount, 2) }}</td>
                                    <td class="td"><span class="badge-slate">{{ ucfirst(str_replace('-', ' ', $subscription->billing_period)) }}</span></td>
                                    <td class="td text-slate-500">{{ $subscription->next_billing_date?->format('M d, Y') ?? '—' }}</td>
                                    <td class="td">
                                        @if ($subscription->is_active)
                                            <span class="badge-green">Active</span>
                                        @else
                                            <span class="badge-red">Paused</span>
                                        @endif
                                    </td>
                                    <td class="td">
                                        <a href="{{ route('subscriptions.show', $subscription) }}" class="btn-ghost btn-sm justify-end">
                                            View
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="px-6 py-12 text-center">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="mx-auto h-10 w-10 text-slate-300">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25Z"/>
                    </svg>
                    <p class="mt-3 text-sm font-medium text-slate-600">No subscriptions with this vendor yet.</p>
                    <p class="text-xs text-slate-400">Attach your first subscription to {{ $vendor->name }}.</p>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
