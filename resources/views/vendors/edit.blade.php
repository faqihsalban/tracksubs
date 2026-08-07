<x-app-layout>
    <x-slot name="header">
        <h2 class="truncate text-lg font-bold text-slate-900">Edit Vendor</h2>
    </x-slot>

    <div class="mx-auto max-w-2xl">
        <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Edit “{{ $vendor->name }}”</h1>
                <p class="mt-1 text-sm text-slate-500">Update this vendor's information.</p>
            </div>
            <a href="{{ route('vendors.show', $vendor) }}" class="btn-secondary btn-sm self-start">
                Back to vendor
            </a>
        </div>

        <form action="{{ route('vendors.update', $vendor) }}" method="POST">
            @csrf
            @method('PUT')
            @include('vendors._form', ['vendor' => $vendor])
        </form>
    </div>
</x-app-layout>
