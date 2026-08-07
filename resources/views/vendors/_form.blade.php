@php
    $isEdit = isset($vendor) && $vendor !== null;
@endphp

<div class="space-y-6">
    <div class="card card-pad">
        <div class="mb-5 flex items-center gap-3">
            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-brand-50 text-brand-600">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="h-4.5 w-4.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349m-16.5 11.65V9.35m0 0a3.001 3.001 0 0 1 3.75-.615A2.993 2.993 0 0 1 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 1 2.25 1.016c.55.623 1.354 1.016 2.25 1.016.896 0 1.7-.393 2.25-1.016a3.001 3.001 0 0 1 3.75.614m-16.5 0a3.004 3.004 0 0 1-.621 4.72M4.318 9.35A3 3 0 1 0 2.36 9.35m13.14 11.65V16.5a.75.75 0 0 0-.75-.75h-3a.75.75 0 0 0-.75.75v4.5"/>
                </svg>
            </span>
            <div>
                <h3 class="text-sm font-bold text-slate-900">Vendor information</h3>
                <p class="text-xs text-slate-500">Who provides this subscription?</p>
            </div>
        </div>

        <div class="space-y-5">
            <div>
                <label for="name" class="label">Vendor name *</label>
                <input id="name" type="text" name="name" required
                       value="{{ old('name', $isEdit ? $vendor->name : '') }}"
                       placeholder="e.g., Netflix"
                       class="input @error('name') input-error @enderror">
                @error('name') <p class="field-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="website" class="label">Website <span class="font-normal text-slate-400">(optional)</span></label>
                <input id="website" type="url" name="website"
                       value="{{ old('website', $isEdit ? $vendor->website : '') }}"
                       placeholder="https://example.com"
                       class="input @error('website') input-error @enderror">
                @error('website') <p class="field-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="description" class="label">Description <span class="font-normal text-slate-400">(optional)</span></label>
                <textarea id="description" name="description" rows="4"
                          placeholder="Notes about this vendor"
                          class="input @error('description') input-error @enderror">{{ old('description', $isEdit ? $vendor->description : '') }}</textarea>
                @error('description') <p class="field-error">{{ $message }}</p> @enderror
            </div>
        </div>
    </div>

    <div class="flex flex-col-reverse gap-3 sm:flex-row sm:items-center">
        <a href="{{ route('vendors.index') }}" class="btn-secondary">Cancel</a>
        <button type="submit" class="btn-primary sm:ms-auto">
            @if ($isEdit)
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="h-4 w-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Z"/>
                </svg>
                Save Changes
            @else
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" class="h-4 w-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                </svg>
                Add Vendor
            @endif
        </button>
    </div>
</div>
