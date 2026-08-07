<x-app-layout>
    <x-slot name="header">
        <h2 class="truncate text-lg font-bold text-slate-900">Vendors</h2>
    </x-slot>

    <div class="space-y-6" x-data="{ q: '' }">
        {{-- Toolbar --}}
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Vendors</h1>
                <p class="mt-1 text-sm text-slate-500">Companies you subscribe to.</p>
            </div>
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                <div class="relative w-full sm:w-56">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/>
                    </svg>
                    <input type="search" x-model="q" placeholder="Search vendors…"
                           class="input !rounded-full !pl-10" aria-label="Search vendors">
                </div>
                <a href="{{ route('vendors.create') }}" class="btn-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" class="h-4 w-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                    </svg>
                    Add Vendor
                </a>
            </div>
        </div>

        @if ($vendors->count() > 0)
            {{-- Card grid --}}
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">
                @foreach ($vendors as $vendor)
                    <div x-show="q === '' || $el.textContent.toLowerCase().includes(q.toLowerCase())"
                         data-vendor-card
                         class="card card-pad group relative transition hover:-translate-y-0.5 hover:shadow-card-hover">
                        <div class="flex items-start gap-4">
                            <x-avatar :name="$vendor->name" class="h-12 w-12 text-sm" />
                            <div class="min-w-0 flex-1">
                                <a href="{{ route('vendors.show', $vendor) }}" class="block truncate text-base font-bold text-slate-900 group-hover:text-brand-600">
                                    {{ $vendor->name }}
                                </a>
                                <p class="mt-0.5 line-clamp-2 text-xs leading-relaxed text-slate-500">
                                    {{ $vendor->description ?: 'No description yet.' }}
                                </p>
                            </div>
                        </div>

                        <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-4">
                            <span class="badge-brand">{{ $vendor->subscriptions_count }} subscription{{ $vendor->subscriptions_count === 1 ? '' : 's' }}</span>
                            <div class="flex items-center gap-1">
                                @if ($vendor->website)
                                    <a href="{{ $vendor->website }}" target="_blank" rel="noopener" title="Visit website"
                                       class="btn-ghost btn-sm !p-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="h-4 w-4">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 0 0 3 8.25v10.5A2.25 2.25 0 0 0 5.25 21h10.5A2.25 2.25 0 0 0 18 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/>
                                        </svg>
                                    </a>
                                @endif
                                <a href="{{ route('vendors.edit', $vendor) }}" title="Edit" class="btn-ghost btn-sm !p-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="h-4 w-4">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125"/>
                                    </svg>
                                </a>
                                <form action="{{ route('vendors.destroy', $vendor) }}" method="POST"
                                      onsubmit="return confirm('Delete vendor &quot;{{ $vendor->name }}&quot;? Associated subscriptions will be kept.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" title="Delete" class="btn-ghost btn-sm !p-2 !text-rose-600 hover:!bg-rose-50">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="h-4 w-4">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"/>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- No results for filter --}}
            <div x-show="q !== '' && [...$root.querySelectorAll('[data-vendor-card]')].every(el => el.style.display === 'none')"
                 style="display: none;"
                 class="card card-pad py-10 text-center">
                <p class="text-sm text-slate-500">No vendors match “<span x-text="q"></span>”.</p>
            </div>

            {{-- Pagination --}}
            <div class="flex justify-center">
                {{ $vendors->links() }}
            </div>
        @else
            {{-- Empty state --}}
            <div class="card card-pad py-16 text-center">
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-brand-50">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" class="h-7 w-7 text-brand-600">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349m-16.5 11.65V9.35m0 0a3.001 3.001 0 0 1 3.75-.615A2.993 2.993 0 0 1 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 1 2.25 1.016c.55.623 1.354 1.016 2.25 1.016.896 0 1.7-.393 2.25-1.016a3.001 3.001 0 0 1 3.75.614m-16.5 0a3.004 3.004 0 0 1-.621 4.72M4.318 9.35A3 3 0 1 0 2.36 9.35m13.14 11.65V16.5a.75.75 0 0 0-.75-.75h-3a.75.75 0 0 0-.75.75v4.5"/>
                    </svg>
                </div>
                <h3 class="mt-4 text-lg font-bold text-slate-900">No vendors yet</h3>
                <p class="mx-auto mt-1 max-w-sm text-sm text-slate-500">
                    Add the companies you subscribe to — Netflix, Spotify, your cloud provider — then attach subscriptions to them.
                </p>
                <a href="{{ route('vendors.create') }}" class="btn-primary mt-6">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" class="h-4 w-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                    </svg>
                    Add your first vendor
                </a>
            </div>
        @endif
    </div>
</x-app-layout>
