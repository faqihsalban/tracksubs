<x-app-layout>
    <x-slot name="header">
        <h2 class="truncate text-lg font-bold text-slate-900">Profile</h2>
    </x-slot>

    <div class="mx-auto max-w-3xl space-y-6">
        {{-- Account header --}}
        <div class="card card-pad flex items-center gap-4">
            <span class="flex h-14 w-14 items-center justify-center rounded-full bg-gradient-to-br from-brand-500 to-fuchsia-500 text-lg font-bold text-white">
                {{ collect(explode(' ', Auth::user()->name))->map(fn ($word) => strtoupper(Str::substr($word, 0, 1)))->take(2)->implode('') }}
            </span>
            <div class="min-w-0">
                <h1 class="text-xl font-bold tracking-tight text-slate-900">{{ Auth::user()->name }}</h1>
                <p class="truncate text-sm text-slate-500">{{ Auth::user()->email }}</p>
            </div>
        </div>

        <div class="card card-pad">
            <div class="max-w-xl">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>

        <div class="card card-pad">
            <div class="max-w-xl">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        <div class="card card-pad">
            <div class="max-w-xl">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</x-app-layout>
