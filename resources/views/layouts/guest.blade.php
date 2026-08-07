<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ isset($headerTitle) ? $headerTitle . ' — ' . config('app.name', 'TrackSubs') : config('app.name', 'TrackSubs') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-slate-50 font-sans text-slate-900 antialiased">
        <div class="flex min-h-screen">
            {{-- Brand panel (desktop only) --}}
            <div class="relative hidden w-[44%] flex-col justify-between overflow-hidden bg-slate-900 p-10 xl:w-1/2 lg:flex">
                {{-- Decorative gradient blobs --}}
                <div class="pointer-events-none absolute -left-32 -top-32 h-96 w-96 rounded-full bg-brand-600/30 blur-3xl"></div>
                <div class="pointer-events-none absolute -bottom-40 -right-24 h-[28rem] w-[28rem] rounded-full bg-fuchsia-600/20 blur-3xl"></div>
                <div class="pointer-events-none absolute left-1/2 top-1/3 h-64 w-64 -translate-x-1/2 rounded-full bg-violet-500/15 blur-3xl"></div>

                {{-- Brand --}}
                <div class="relative flex items-center gap-3">
                    <x-application-logo class="h-10 w-10" />
                    <span class="text-lg font-bold tracking-tight text-white">
                        TrackSubs
                        <span class="mt-0.5 block text-[10px] font-medium uppercase tracking-widest text-slate-400">Subscription Manager</span>
                    </span>
                </div>

                {{-- Pitch --}}
                <div class="relative max-w-md">
                    <h2 class="text-3xl font-bold leading-tight tracking-tight text-white">
                        Every subscription,<br />
                        <span class="bg-gradient-to-r from-brand-400 via-violet-400 to-fuchsia-400 bg-clip-text text-transparent">one clear picture.</span>
                    </h2>
                    <p class="mt-4 text-sm leading-relaxed text-slate-400">
                        Stop guessing what you pay each month. TrackSubs turns scattered subscriptions into a clean executive summary — spend, renewals, and vendors at a glance.
                    </p>

                    <ul class="mt-8 space-y-4">
                        @foreach ([
                            ['title' => 'Executive dashboard', 'text' => 'Monthly spend, annual cost, and renewal countdowns in one view.'],
                            ['title' => 'Renewal reminders', 'text' => 'Never get surprised by a charge again — get notified before renewals.'],
                            ['title' => 'Multi-currency support', 'text' => 'Track USD and IDR plans with automatic conversion to a single base.'],
                            ['title' => 'Vendor insights', 'text' => 'See exactly where your money goes, ranked by vendor.'],
                        ] as $feature)
                            <li class="flex items-start gap-3">
                                <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-lg bg-white/10 ring-1 ring-inset ring-white/15">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" class="h-3.5 w-3.5 text-brand-300">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/>
                                    </svg>
                                </span>
                                <span>
                                    <span class="block text-sm font-semibold text-white">{{ $feature['title'] }}</span>
                                    <span class="block text-xs leading-relaxed text-slate-400">{{ $feature['text'] }}</span>
                                </span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <p class="relative text-xs text-slate-500">© {{ date('Y') }} TrackSubs — Keep your subscriptions in check.</p>
            </div>

            {{-- Form side --}}
            <main class="flex flex-1 items-center justify-center px-4 py-10 sm:px-8">
                <div class="w-full max-w-md">
                    {{-- Mobile brand --}}
                    <div class="mb-8 flex items-center justify-center gap-3 lg:hidden">
                        <x-application-logo class="h-10 w-10" />
                        <span class="text-lg font-bold tracking-tight text-slate-900">
                            TrackSubs
                            <span class="mt-0.5 block text-[10px] font-medium uppercase tracking-widest text-slate-400">Subscription Manager</span>
                        </span>
                    </div>

                    <div class="card card-pad !p-6 sm:!p-8">
                        {{ $slot }}
                    </div>
                </div>
            </main>
        </div>
    </body>
</html>
