<x-guest-layout>
    {{-- Session Status --}}
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="mb-6">
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">Reset your password</h1>
        <p class="mt-1 text-sm text-slate-500">Enter your email and we'll send you a reset link.</p>
    </div>

    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
        @csrf

        {{-- Email Address --}}
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="you@example.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <button type="submit" class="btn-primary w-full !py-3">
                {{ __('Email Password Reset Link') }}
            </button>
        </div>
    </form>

    <p class="mt-6 text-center text-sm text-slate-500">
        Remembered it?
        <a href="{{ route('login') }}" class="font-semibold text-brand-600 hover:text-brand-700">Back to login</a>
    </p>
</x-guest-layout>
