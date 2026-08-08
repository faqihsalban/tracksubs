<?php

namespace App\Http\Controllers;

use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class VendorController extends Controller
{
    public function index()
    {
        $vendors = Auth::user()->vendors()
            ->withCount(['subscriptions' => fn ($query) => $query->where('user_id', Auth::id())])
            ->paginate(15);

        return view('vendors.index', compact('vendors'));
    }

    public function create()
    {
        return view('vendors.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('vendors')->where(fn ($query) => $query->where('user_id', Auth::id())),
            ],
            'description' => 'nullable|string',
            'website' => 'nullable|url',
        ]);

        $validated['user_id'] = Auth::id();

        Vendor::create($validated);

        return redirect()->route('vendors.index')
            ->with('success', 'Vendor created successfully.');
    }

    public function show(Vendor $vendor)
    {
        abort_unless($vendor->user_id === Auth::id(), 403);

        $vendor->loadCount(['subscriptions' => fn ($query) => $query->where('user_id', Auth::id())]);
        $vendor->load(['subscriptions' => fn ($query) => $query->where('user_id', Auth::id())]);

        return view('vendors.show', compact('vendor'));
    }

    public function edit(Vendor $vendor)
    {
        abort_unless($vendor->user_id === Auth::id(), 403);

        return view('vendors.edit', compact('vendor'));
    }

    public function update(Request $request, Vendor $vendor)
    {
        abort_unless($vendor->user_id === Auth::id(), 403);

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('vendors')->ignore($vendor->id)->where(fn ($query) => $query->where('user_id', Auth::id())),
            ],
            'description' => 'nullable|string',
            'website' => 'nullable|url',
        ]);

        $vendor->update($validated);

        return redirect()->route('vendors.index')
            ->with('success', 'Vendor updated successfully.');
    }

    public function destroy(Vendor $vendor)
    {
        abort_unless($vendor->user_id === Auth::id(), 403);

        $vendor->delete();

        return redirect()->route('vendors.index')
            ->with('success', 'Vendor deleted successfully.');
    }
}
