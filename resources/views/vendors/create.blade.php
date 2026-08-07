<x-app-layout>
    <x-slot name="header">
        <h2 class="truncate text-lg font-bold text-slate-900">Add Vendor</h2>
    </x-slot>

    <div class="mx-auto max-w-2xl">
        <div class="mb-6">
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Add a new vendor</h1>
            <p class="mt-1 text-sm text-slate-500">Create a vendor so you can attach subscriptions to it.</p>
        </div>

        <form action="{{ route('vendors.store') }}" method="POST">
            @csrf
            @include('vendors._form', ['vendor' => null])
        </form>
    </div>
</x-app-layout>
