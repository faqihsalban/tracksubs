<x-app-layout>
    <x-slot name="header">
        <h2 class="truncate text-lg font-bold text-slate-900">Add Subscription</h2>
    </x-slot>

    <div class="mx-auto max-w-3xl">
        {{-- Page heading --}}
        <div class="mb-6">
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Add a new subscription</h1>
            <p class="mt-1 text-sm text-slate-500">Fill in the details below — renewals and spend tracking kick in automatically.</p>
        </div>

        <form action="{{ route('subscriptions.store') }}" method="POST" x-data="{ submitted: false }" @submit="submitted = true">
            @csrf
            @include('subscriptions._form', ['subscription' => null])
        </form>
    </div>
</x-app-layout>
