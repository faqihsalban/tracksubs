@php
    $isEdit = isset($subscription) && $subscription !== null;
    $period = old('billing_period', $isEdit ? $subscription->billing_period : 'monthly');
    $currency = old('currency', $isEdit ? $subscription->currency : 'USD');
@endphp

<div class="space-y-6">
    {{-- Core details --}}
    <div class="card card-pad">
        <div class="mb-5 flex items-center gap-3">
            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-brand-50 text-brand-600">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="h-4.5 w-4.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25Z"/>
                </svg>
            </span>
            <div>
                <h3 class="text-sm font-bold text-slate-900">Core details</h3>
                <p class="text-xs text-slate-500">What are you subscribing to?</p>
            </div>
        </div>

        <div class="space-y-5">
            {{-- Vendor --}}
            <div>
                <label for="vendor_id" class="label">Vendor *</label>
                <select id="vendor_id" name="vendor_id" required
                        class="input @error('vendor_id') input-error @enderror">
                    <option value="">Select a vendor</option>
                    @foreach ($vendors as $vendor)
                        <option value="{{ $vendor->id }}" {{ old('vendor_id', $isEdit ? $subscription->vendor_id : '') == $vendor->id ? 'selected' : '' }}>
                            {{ $vendor->name }}
                        </option>
                    @endforeach
                </select>
                @error('vendor_id') <p class="field-error">{{ $message }}</p> @enderror
                <p class="hint">
                    Don't see your vendor?
                    <a href="{{ route('vendors.create') }}" class="font-semibold text-brand-600 hover:text-brand-700">Create one here</a>.
                </p>
            </div>

            {{-- Name --}}
            <div>
                <label for="name" class="label">Subscription name *</label>
                <input id="name" type="text" name="name" required value="{{ old('name', $isEdit ? $subscription->name : '') }}"
                       placeholder="e.g., Netflix Premium"
                       class="input @error('name') input-error @enderror">
                @error('name') <p class="field-error">{{ $message }}</p> @enderror
            </div>

            {{-- Description --}}
            <div>
                <label for="description" class="label">Description</label>
                <textarea id="description" name="description" rows="3"
                          placeholder="Optional notes about this subscription"
                          class="input @error('description') input-error @enderror">{{ old('description', $isEdit ? $subscription->description : '') }}</textarea>
                @error('description') <p class="field-error">{{ $message }}</p> @enderror
            </div>
        </div>
    </div>

    {{-- Pricing & billing --}}
    <div class="card card-pad">
        <div class="mb-5 flex items-center gap-3">
            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="h-4.5 w-4.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 0 1 3 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 0 0-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 0 1-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 0 0 3 15h-.75M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm3 0h.008v.008H18V10.5Zm-12 0h.008v.008H6V10.5Z"/>
                </svg>
            </span>
            <div>
                <h3 class="text-sm font-bold text-slate-900">Pricing & billing</h3>
                <p class="text-xs text-slate-500">Amount, currency, and how often you pay</p>
            </div>
        </div>

        <div class="space-y-5">
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">
                <div class="sm:col-span-2">
                    <label for="amount" class="label">Amount *</label>
                    <div class="relative">
                        <input id="amount" type="number" name="amount" required step="0.01" min="0"
                               value="{{ old('amount', $isEdit ? $subscription->amount : '') }}"
                               placeholder="0.00"
                               class="input pe-16 @error('amount') input-error @enderror">
                    </div>
                    @error('amount') <p class="field-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="currency" class="label">Currency *</label>
                    <select id="currency" name="currency" required class="input @error('currency') input-error @enderror">
                        <option value="USD" {{ $currency == 'USD' ? 'selected' : '' }}>USD ($)</option>
                        <option value="IDR" {{ $currency == 'IDR' ? 'selected' : '' }}>IDR (Rp)</option>
                    </select>
                    @error('currency') <p class="field-error">{{ $message }}</p> @enderror
                </div>
            </div>

            {{-- Billing period segmented control --}}
            <div>
                <span class="label">Billing period *</span>
                <div class="grid grid-cols-3 gap-1.5 rounded-xl bg-slate-100 p-1.5">
                    @foreach (['monthly' => 'Monthly', 'yearly' => 'Yearly', 'one-time' => 'One-time'] as $value => $label)
                        <label class="cursor-pointer">
                            <input type="radio" name="billing_period" value="{{ $value }}"
                                   {{ $period == $value ? 'checked' : '' }} class="peer sr-only">
                            <span class="flex items-center justify-center rounded-lg py-2 text-sm font-semibold text-slate-500 transition peer-checked:bg-white peer-checked:text-brand-700 peer-checked:shadow-sm">
                                {{ $label }}
                            </span>
                        </label>
                    @endforeach
                </div>
                @error('billing_period') <p class="field-error">{{ $message }}</p> @enderror
            </div>

            {{-- Dates --}}
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <div>
                    <label for="start_date" class="label">Start date *</label>
                    <input id="start_date" type="date" name="start_date" required
                           value="{{ old('start_date', $isEdit ? $subscription->start_date->format('Y-m-d') : now()->format('Y-m-d')) }}"
                           class="input @error('start_date') input-error @enderror">
                    @error('start_date') <p class="field-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="end_date" class="label">End date <span class="font-normal text-slate-400">(optional)</span></label>
                    <input id="end_date" type="date" name="end_date"
                           value="{{ old('end_date', $isEdit && $subscription->end_date ? $subscription->end_date->format('Y-m-d') : '') }}"
                           class="input @error('end_date') input-error @enderror">
                    @error('end_date') <p class="field-error">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>
    </div>

    @if (! $isEdit)
        {{-- Reminder --}}
        <div class="card card-pad">
            <div class="mb-5 flex items-center gap-3">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="h-4.5 w-4.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0"/>
                    </svg>
                </span>
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Renewal reminder</h3>
                    <p class="text-xs text-slate-500">Get reminded before the next charge</p>
                </div>
            </div>

            <div>
                <label for="reminder_days" class="label">Remind me <span class="font-normal text-slate-400">days before renewal</span></label>
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                    <input id="reminder_days" type="number" name="reminder_days" min="0" max="365"
                           placeholder="7" value="{{ old('reminder_days') }}"
                           class="input sm:max-w-[180px]">
                    <div class="flex flex-wrap gap-2">
                        @foreach ([3, 7, 14] as $days)
                            <button type="button"
                                    onclick="document.getElementById('reminder_days').value = '{{ $days }}'"
                                    class="badge-slate cursor-pointer transition hover:bg-brand-50 hover:text-brand-700 hover:ring-brand-600/30">
                                {{ $days }} days
                            </button>
                        @endforeach
                    </div>
                </div>
                <p class="hint">Leave empty to disable reminders for this subscription.</p>
                <p class="mt-2 text-xs">
                    <a href="{{ route('reminders.index') }}" class="font-semibold text-brand-600 hover:text-brand-700">Manage all reminders →</a>
                </p>
            </div>
        </div>
    @else
        {{-- Status --}}
        <div class="card card-pad">
            <div class="mb-5 flex items-center gap-3">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-violet-50 text-violet-600">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="h-4.5 w-4.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z"/>
                    </svg>
                </span>
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Status</h3>
                    <p class="text-xs text-slate-500">Pause or resume this subscription</p>
                </div>
            </div>

            <label class="flex cursor-pointer items-center justify-between rounded-xl border border-slate-200 px-4 py-3.5 transition hover:border-brand-300 hover:bg-brand-50/40">
                <span>
                    <span class="block text-sm font-semibold text-slate-800">Subscription active</span>
                    <span class="block text-xs text-slate-500">Active subscriptions count toward your spend summary</span>
                </span>
                <input type="checkbox" name="is_active" value="1"
                       {{ old('is_active', $subscription->is_active) ? 'checked' : '' }}
                       class="h-5 w-5 rounded-md border-slate-300 text-brand-600 shadow-sm focus:ring-brand-500/30">
            </label>
        </div>
    @endif

    {{-- Actions --}}
    <div class="flex flex-col-reverse gap-3 sm:flex-row sm:items-center">
        <a href="{{ route('subscriptions.index') }}" class="btn-secondary">Cancel</a>
        <button type="submit" class="btn-primary sm:ms-auto">
            @if ($isEdit)
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="h-4 w-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Z"/>
                </svg>
                Save Changes
            @else
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" class="h-4 w-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                </svg>
                Add Subscription
            @endif
        </button>
    </div>
</div>
