<x-app-layout>
    <x-slot name="header">
        <h2 class="truncate text-lg font-bold text-slate-900">Edit Subscription</h2>
    </x-slot>

    <div class="mx-auto max-w-3xl">
        {{-- Page heading --}}
        <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Edit “{{ $subscription->name }}”</h1>
                <p class="mt-1 text-sm text-slate-500">Update the details for this subscription.</p>
            </div>
            <a href="{{ route('subscriptions.show', $subscription) }}" class="btn-secondary btn-sm self-start">
                Back to details
            </a>
        </div>

        <form action="{{ route('subscriptions.update', $subscription) }}" method="POST" x-data="{ submitted: false }" @submit="submitted = true">
            @csrf
            @method('PUT')
            @include('subscriptions._form', ['subscription' => $subscription])
        </form>
    </div>
</x-app-layout>
