<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'TrackSubs') }} — Every subscription, one clear picture</title>
        <meta name="description" content="TrackSubs turns scattered subscriptions into a clean executive summary — spend, renewals, and vendors at a glance.">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700,800&display=swap" rel="stylesheet" />

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="bg-white font-sans text-slate-900 antialiased">
        {{-- Nav --}}
        <header class="sticky top-0 z-40 border-b border-slate-200/70 bg-white/85 backdrop-blur">
            <nav class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
                <a href="/" class="flex items-center gap-2.5">
                    <x-application-logo class="h-9 w-9" />
                    <span class="text-lg font-bold tracking-tight text-slate-900">TrackSubs</span>
                </a>

                <div class="hidden items-center gap-8 text-sm font-medium text-slate-600 md:flex">
                    <a href="#features" class="transition hover:text-slate-900">Features</a>
                    <a href="#how-it-works" class="transition hover:text-slate-900">How it works</a>
                    <a href="#pricing" class="transition hover:text-slate-900">Pricing</a>
                </div>

                <div class="flex items-center gap-2">
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn-primary btn-sm">
                            Go to dashboard
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="h-3.5 w-3.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/>
                            </svg>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn-ghost btn-sm hidden sm:inline-flex">Log in</a>
                        <a href="{{ route('register') }}" class="btn-primary btn-sm">Get started</a>
                    @endauth
                </div>
            </nav>
        </header>

        {{-- Hero --}}
        <section class="relative overflow-hidden">
            <div class="pointer-events-none absolute -top-40 left-1/2 h-[34rem] w-[60rem] -translate-x-1/2 rounded-full bg-gradient-to-br from-brand-100 via-violet-100 to-fuchsia-100 blur-3xl"></div>

            <div class="relative mx-auto max-w-7xl px-4 pb-16 pt-16 sm:px-6 sm:pt-24 lg:px-8">
                <div class="grid items-center gap-12 lg:grid-cols-2">
                    <div class="text-center lg:text-left">
                        <span class="inline-flex items-center gap-2 rounded-full border border-brand-200 bg-brand-50 px-3 py-1 text-xs font-semibold text-brand-700">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="h-3.5 w-3.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                            </svg>
                            Track every subscription in one place
                        </span>

                        <h1 class="mt-5 text-4xl font-extrabold leading-[1.1] tracking-tight text-slate-900 sm:text-5xl xl:text-6xl">
                            Every subscription,<br />
                            <span class="bg-gradient-to-r from-brand-600 via-violet-600 to-fuchsia-600 bg-clip-text text-transparent">one clear picture.</span>
                        </h1>

                        <p class="mx-auto mt-5 max-w-xl text-base leading-relaxed text-slate-600 sm:text-lg lg:mx-0">
                            Stop guessing what you pay each month. TrackSubs gives you an executive summary of your subscriptions — total spend, upcoming renewals, and vendor breakdowns — so nothing sneaks past your budget again.
                        </p>

                        <div class="mt-8 flex flex-col items-center gap-3 sm:flex-row sm:justify-center lg:justify-start">
                            <a href="{{ route('register') }}" class="btn-primary w-full !py-3 !px-6 sm:w-auto">
                                Start tracking free
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="h-4 w-4">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/>
                                </svg>
                            </a>
                            <a href="#features" class="btn-secondary w-full !py-3 !px-6 sm:w-auto">Explore features</a>
                        </div>

                        <p class="mt-4 text-xs text-slate-400">Free to start · No credit card required</p>
                    </div>

                    {{-- Mock dashboard --}}
                    <div class="relative mx-auto w-full max-w-lg">
                        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-2xl shadow-slate-900/10 sm:p-5">
                            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                                <div class="flex items-center gap-2">
                                    <span class="h-2.5 w-2.5 rounded-full bg-rose-400"></span>
                                    <span class="h-2.5 w-2.5 rounded-full bg-amber-400"></span>
                                    <span class="h-2.5 w-2.5 rounded-full bg-emerald-400"></span>
                                </div>
                                <span class="rounded-full bg-slate-100 px-2.5 py-1 text-[10px] font-semibold text-slate-500">Executive Summary</span>
                            </div>

                            <div class="mt-4 grid grid-cols-2 gap-3">
                                <div class="rounded-xl border border-slate-100 bg-slate-50/60 p-3">
                                    <p class="text-[10px] font-semibold uppercase tracking-wide text-slate-400">Monthly spend</p>
                                    <p class="mt-1 text-lg font-bold text-slate-900">$48.50</p>
                                    <span class="mt-1.5 inline-block rounded-full bg-emerald-50 px-2 py-0.5 text-[10px] font-semibold text-emerald-600">↓ 12% this month</span>
                                </div>
                                <div class="rounded-xl border border-slate-100 bg-slate-50/60 p-3">
                                    <p class="text-[10px] font-semibold uppercase tracking-wide text-slate-400">Annual cost</p>
                                    <p class="mt-1 text-lg font-bold text-slate-900">$582.00</p>
                                    <span class="mt-1.5 inline-block rounded-full bg-brand-50 px-2 py-0.5 text-[10px] font-semibold text-brand-600">8 subscriptions</span>
                                </div>
                            </div>

                            <div class="mt-3 space-y-2.5 rounded-xl border border-slate-100 p-3">
                                <div class="flex items-center justify-between text-xs">
                                    <span class="font-semibold text-slate-700">Netflix</span>
                                    <span class="font-semibold text-slate-900">$15.49</span>
                                </div>
                                <div class="h-1.5 overflow-hidden rounded-full bg-slate-100">
                                    <div class="h-full w-[85%] rounded-full bg-gradient-to-r from-brand-500 to-violet-500"></div>
                                </div>
                                <div class="flex items-center justify-between text-xs">
                                    <span class="font-semibold text-slate-700">Spotify</span>
                                    <span class="font-semibold text-slate-900">$10.99</span>
                                </div>
                                <div class="h-1.5 overflow-hidden rounded-full bg-slate-100">
                                    <div class="h-full w-[60%] rounded-full bg-gradient-to-r from-violet-500 to-fuchsia-500"></div>
                                </div>
                                <div class="flex items-center justify-between text-xs">
                                    <span class="font-semibold text-slate-700">GitHub Pro</span>
                                    <span class="font-semibold text-slate-900">$4.00</span>
                                </div>
                                <div class="h-1.5 overflow-hidden rounded-full bg-slate-100">
                                    <div class="h-full w-[22%] rounded-full bg-gradient-to-r from-fuchsia-500 to-pink-500"></div>
                                </div>
                            </div>

                            <div class="mt-3 flex items-center justify-between rounded-xl bg-slate-900 p-3.5">
                                <div class="flex items-center gap-2.5">
                                    <span class="flex h-7 w-7 items-center justify-center rounded-full bg-gradient-to-br from-amber-400 to-orange-500 text-[10px] font-bold text-white">N</span>
                                    <div>
                                        <p class="text-xs font-semibold text-white">Netflix renews in 3 days</p>
                                        <p class="text-[10px] text-slate-400">May 12 · $15.49</p>
                                    </div>
                                </div>
                                <span class="rounded-full bg-amber-400/15 px-2 py-1 text-[10px] font-bold text-amber-300">3 days</span>
                            </div>
                        </div>

                        {{-- Floating badge --}}
                        <div class="absolute -left-4 -top-4 hidden rotate-[-6deg] rounded-xl border border-slate-200 bg-white px-3.5 py-2 shadow-lg sm:block">
                            <p class="text-[10px] font-semibold uppercase tracking-wide text-slate-400">Renewal reminder</p>
                            <p class="text-xs font-bold text-slate-800">🔔 Never miss a charge</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Features --}}
        <section id="features" class="border-t border-slate-100 bg-slate-50/70 py-20">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="mx-auto max-w-2xl text-center">
                    <h2 class="text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">Everything you need to master your subscriptions</h2>
                    <p class="mt-3 text-base leading-relaxed text-slate-600">Built for people who are tired of surprise charges and forgotten renewals.</p>
                </div>

                <div class="mt-12 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ([
                        ['icon' => 'M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z', 'title' => 'Executive dashboard', 'text' => 'Monthly spend, annual cost, and renewal countdowns in one clean summary view.'],
                        ['icon' => 'M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0', 'title' => 'Renewal reminders', 'text' => 'Set reminders and get notified before every charge, so you decide — not your bank.'],
                        ['icon' => 'M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 0 1 3 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 0 0-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 0 1-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 0 0 3 15h-.75', 'title' => 'Multi-currency', 'text' => 'Track USD and IDR plans side by side with automatic conversion to a single base currency.'],
                        ['icon' => 'M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349m-16.5 11.65V9.35m0 0a3.001 3.001 0 0 1 3.75-.615A2.993 2.993 0 0 1 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 1 2.25 1.016c.55.623 1.354 1.016 2.25 1.016.896 0 1.7-.393 2.25-1.016a3.001 3.001 0 0 1 3.75.614m-16.5 0a3.004 3.004 0 0 1-.621 4.72M4.318 9.35A3 3 0 1 0 2.36 9.35m13.14 11.65V16.5a.75.75 0 0 0-.75-.75h-3a.75.75 0 0 0-.75.75v4.5', 'title' => 'Vendor insights', 'text' => 'See exactly where your money goes, ranked by vendor, with annual spend breakdowns.'],
                    ] as $feature)
                        <div class="card card-pad transition hover:-translate-y-0.5 hover:shadow-card-hover">
                            <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-gradient-to-br from-brand-500 to-violet-600 text-white shadow-md shadow-brand-500/25">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="h-5 w-5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $feature['icon'] }}"/>
                                </svg>
                            </span>
                            <h3 class="mt-4 text-base font-bold text-slate-900">{{ $feature['title'] }}</h3>
                            <p class="mt-1.5 text-sm leading-relaxed text-slate-600">{{ $feature['text'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- How it works --}}
        <section id="how-it-works" class="py-20">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="mx-auto max-w-2xl text-center">
                    <h2 class="text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">Up and running in three steps</h2>
                    <p class="mt-3 text-base text-slate-600">From zero to full visibility in under two minutes.</p>
                </div>

                <div class="mt-12 grid grid-cols-1 gap-8 md:grid-cols-3">
                    @foreach ([
                        ['step' => '01', 'title' => 'Create an account', 'text' => 'Sign up for free and land on your executive summary dashboard.'],
                        ['step' => '02', 'title' => 'Add your vendors & subscriptions', 'text' => 'Pick a vendor like Netflix or Spotify, set the amount, currency, and billing period.'],
                        ['step' => '03', 'title' => 'Get reminded & stay on budget', 'text' => 'Set renewal reminders and watch your monthly and annual spend update automatically.'],
                    ] as $i => $step)
                        <div class="relative text-center md:text-left">
                            <span class="bg-gradient-to-br from-brand-600 to-violet-600 bg-clip-text text-5xl font-extrabold text-transparent">{{ $step['step'] }}</span>
                            <h3 class="mt-3 text-lg font-bold text-slate-900">{{ $step['title'] }}</h3>
                            <p class="mt-1.5 text-sm leading-relaxed text-slate-600">{{ $step['text'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- CTA --}}
        <section id="pricing" class="pb-20">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="relative overflow-hidden rounded-3xl bg-slate-900 px-6 py-16 text-center sm:px-16">
                    <div class="pointer-events-none absolute -left-24 -top-24 h-72 w-72 rounded-full bg-brand-600/30 blur-3xl"></div>
                    <div class="pointer-events-none absolute -bottom-24 -right-24 h-72 w-72 rounded-full bg-fuchsia-600/25 blur-3xl"></div>

                    <h2 class="relative text-3xl font-bold tracking-tight text-white sm:text-4xl">Take control of your subscriptions today</h2>
                    <p class="relative mx-auto mt-3 max-w-xl text-base leading-relaxed text-slate-400">
                        Join TrackSubs and never wonder what you're paying each month again. Free while you explore — cancel anytime.
                    </p>
                    <div class="relative mt-8 flex flex-col items-center justify-center gap-3 sm:flex-row">
                        <a href="{{ route('register') }}" class="btn bg-white !px-8 text-brand-700 shadow-lg hover:bg-brand-50">
                            Get started — it's free
                        </a>
                        <a href="{{ route('login') }}" class="btn bg-white/10 text-white ring-1 ring-inset ring-white/25 hover:bg-white/20">
                            Log in
                        </a>
                    </div>
                </div>
            </div>
        </section>

        {{-- Footer --}}
        <footer class="border-t border-slate-100 bg-slate-50/70">
            <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-4 px-4 py-8 sm:flex-row sm:px-6 lg:px-8">
                <div class="flex items-center gap-2.5">
                    <x-application-logo class="h-7 w-7" />
                    <span class="text-sm font-bold text-slate-900">TrackSubs</span>
                </div>
                <p class="text-xs text-slate-500">© {{ date('Y') }} TrackSubs — Keep your subscriptions in check.</p>
            </div>
        </footer>
    </body>
</html>
