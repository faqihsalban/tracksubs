<nav class="flex h-full flex-col">
    {{-- Brand --}}
    <div class="flex h-16 shrink-0 items-center border-b border-white/10 px-5">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
            <x-application-logo class="h-9 w-9" />
            <span class="leading-tight">
                <span class="block text-[15px] font-bold tracking-tight text-white">TrackSubs</span>
                <span class="block text-[10px] font-medium uppercase tracking-widest text-slate-400">Subscription Manager</span>
            </span>
        </a>
    </div>

    {{-- Navigation links --}}
    <div class="scrollbar-thin flex-1 overflow-y-auto px-3 py-5">
        <p class="mb-2 px-3 text-[10px] font-semibold uppercase tracking-widest text-slate-500">Menu</p>

        <div class="space-y-1">
            @php($isDashboard = request()->routeIs('dashboard'))
            <a href="{{ route('dashboard') }}"
               class="group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition {{ $isDashboard ? 'bg-white/10 text-white shadow-inner' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="h-5 w-5 {{ $isDashboard ? 'text-brand-400' : 'text-slate-500 group-hover:text-slate-300' }}">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z"/>
                </svg>
                Dashboard
                @if ($isDashboard)
                    <span class="ms-auto h-1.5 w-1.5 rounded-full bg-brand-400"></span>
                @endif
            </a>

            @php($isSubscriptions = request()->routeIs('subscriptions.*'))
            <a href="{{ route('subscriptions.index') }}"
               class="group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition {{ $isSubscriptions ? 'bg-white/10 text-white shadow-inner' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="h-5 w-5 {{ $isSubscriptions ? 'text-brand-400' : 'text-slate-500 group-hover:text-slate-300' }}">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25Z"/>
                </svg>
                Subscriptions
                @if ($isSubscriptions)
                    <span class="ms-auto h-1.5 w-1.5 rounded-full bg-brand-400"></span>
                @endif
            </a>

            @php($isReminders = request()->routeIs('reminders.*'))
            @php($pendingReminders = Auth::user()->reminders()->where('is_notified', false)->count())
            <a href="{{ route('reminders.index') }}"
               class="group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition {{ $isReminders ? 'bg-white/10 text-white shadow-inner' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="h-5 w-5 {{ $isReminders ? 'text-brand-400' : 'text-slate-500 group-hover:text-slate-300' }}">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0"/>
                </svg>
                Reminders
                @if ($pendingReminders > 0)
                    <span class="ms-auto rounded-full bg-amber-400/15 px-2 py-0.5 text-[11px] font-bold text-amber-300">{{ $pendingReminders }}</span>
                @elseif ($isReminders)
                    <span class="ms-auto h-1.5 w-1.5 rounded-full bg-brand-400"></span>
                @endif
            </a>

            @php($isVendors = request()->routeIs('vendors.*'))
            <a href="{{ route('vendors.index') }}"
               class="group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition {{ $isVendors ? 'bg-white/10 text-white shadow-inner' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="h-5 w-5 {{ $isVendors ? 'text-brand-400' : 'text-slate-500 group-hover:text-slate-300' }}">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349m-16.5 11.65V9.35m0 0a3.001 3.001 0 0 1 3.75-.615A2.993 2.993 0 0 1 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 1 2.25 1.016c.55.623 1.354 1.016 2.25 1.016.896 0 1.7-.393 2.25-1.016a3.001 3.001 0 0 1 3.75.614m-16.5 0a3.004 3.004 0 0 1-.621 4.72M4.318 9.35A3 3 0 1 0 2.36 9.35m13.14 11.65V16.5a.75.75 0 0 0-.75-.75h-3a.75.75 0 0 0-.75.75v4.5"/>
                </svg>
                Vendors
                @if ($isVendors)
                    <span class="ms-auto h-1.5 w-1.5 rounded-full bg-brand-400"></span>
                @endif
            </a>
        </div>

        {{-- Mini summary card --}}
        <div class="mt-8 rounded-2xl bg-gradient-to-br from-brand-600 via-violet-600 to-fuchsia-600 p-4">
            <p class="text-sm font-semibold text-white">Need a quick add?</p>
            <p class="mt-1 text-xs leading-relaxed text-white/75">Track a new subscription in under a minute.</p>
            <a href="{{ route('subscriptions.create') }}" class="mt-3 inline-flex items-center gap-1.5 rounded-lg bg-white/15 px-3 py-1.5 text-xs font-semibold text-white ring-1 ring-inset ring-white/25 transition hover:bg-white/25">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" class="h-3.5 w-3.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                </svg>
                Add Subscription
            </a>
        </div>
    </div>

    {{-- User --}}
    <div class="shrink-0 border-t border-white/10 p-3">
        <div x-data="{ open: false }" @click.outside="open = false" class="relative">
            <button @click="open = ! open" class="flex w-full items-center gap-3 rounded-xl p-2 text-left transition hover:bg-white/5">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-brand-500 to-fuchsia-500 text-xs font-bold text-white">
                    {{ collect(explode(' ', Auth::user()->name))->map(fn ($word) => strtoupper(Str::substr($word, 0, 1)))->take(2)->implode('') }}
                </span>
                <span class="min-w-0 flex-1">
                    <span class="block truncate text-sm font-semibold text-white">{{ Auth::user()->name }}</span>
                    <span class="block truncate text-xs text-slate-400">{{ Auth::user()->email }}</span>
                </span>
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="h-4 w-4 text-slate-500" :class="open ? 'rotate-180' : ''">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5"/>
                </svg>
            </button>

            <div x-show="open"
                 x-transition:enter="transition ease-out duration-150"
                 x-transition:enter-start="opacity-0 -translate-y-1"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-100"
                 x-transition:leave-start="opacity-100 translate-y-0"
                 x-transition:leave-end="opacity-0 -translate-y-1"
                 style="display: none;"
                 class="absolute bottom-full left-0 right-0 mb-2 overflow-hidden rounded-xl border border-slate-200 bg-white py-1.5 shadow-xl">
                <a href="{{ route('profile.edit') }}" class="flex items-center gap-2.5 px-3.5 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50 hover:text-slate-900">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="h-4 w-4 text-slate-400">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z"/>
                    </svg>
                    Profile
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex w-full items-center gap-2.5 px-3.5 py-2 text-sm font-medium text-rose-600 transition hover:bg-rose-50">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="h-4 w-4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9"/>
                        </svg>
                        Log out
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>
