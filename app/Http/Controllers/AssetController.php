<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\AssetCategory;
use App\Models\AssetLocation;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AssetController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', Asset::class);

        $query = Asset::with(['category', 'location', 'supplier']);

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('asset_number', 'like', '%' . $request->search . '%')
                  ->orWhere('serial_number', 'like', '%' . $request->search . '%')
                  ->orWhere('brand', 'like', '%' . $request->search . '%')
                  ->orWhere('model', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('location_id')) {
            $query->where('location_id', $request->location_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('condition')) {
            $query->where('condition', $request->condition);
        }

        $assets = $query->latest()->paginate(20);
        $categories = AssetCategory::active()->get();
        $locations = AssetLocation::active()->get();

        return view('assets.index', compact('assets', 'categories', 'locations'));
    }

    public function create()
    {
        $this->authorize('create', Asset::class);

        $categories = AssetCategory::active()->get();
        $locations = AssetLocation::active()->get();
        $suppliers = Supplier::active()->get();
        $assetNumber = Asset::generateAssetNumber();

        return view('assets.create', compact('categories', 'locations', 'suppliers', 'assetNumber'));
    }

    public function store(Request $request)
    {
        $this->authorize('create', Asset::class);

        $validated = $request->validate([
            'asset_number' => 'required|string|max:255|unique:assets',
            'category_id' => 'required|exists:asset_categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'brand' => 'nullable|string|max:255',
            'model' => 'nullable|string|max:255',
            'serial_number' => 'nullable|string|max:255',
            'purchase_date' => 'nullable|date',
            'purchase_price' => 'nullable|numeric|min:0',
            'current_value' => 'nullable|numeric|min:0',
            'currency' => 'nullable|string|max:3',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'warranty_expiry' => 'nullable|date',
            'location_id' => 'nullable|exists:asset_locations,id',
            'status' => 'required|in:available,in_use,maintenance,retired,disposed',
            'condition' => 'required|in:excellent,good,fair,poor,damaged',
            'photo' => 'nullable|image|max:2048',
            'notes' => 'nullable|string',
        ]);

        $validated['created_by'] = Auth::id();

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('assets', 'public');
        }

        $validated['qr_code'] = 'QR-' . $validated['asset_number'];

        Asset::create($validated);

        return redirect()->route('assets.index')
            ->with('success', 'Asset created successfully.');
    }

    public function show(Asset $asset)
    {
        $this->authorize('view', $asset);

        $asset->load(['category', 'location', 'supplier', 'creator']);
        return view('assets.show', compact('asset'));
    }

    public function edit(Asset $asset)
    {
        $this->authorize('update', $asset);

        $categories = AssetCategory::active()->get();
        $locations = AssetLocation::active()->get();
        $suppliers = Supplier::active()->get();

        return view('assets.edit', compact('asset', 'categories', 'locations', 'suppliers'));
    }

    public function update(Request $request, Asset $asset)
    {
        $this->authorize('update', $asset);

        $validated = $request->validate([
            'asset_number' => 'required|string|max:255|unique:assets,asset_number,' . $asset->id,
            'category_id' => 'required|exists:asset_categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'brand' => 'nullable|string|max:255',
            'model' => 'nullable|string|max:255',
            'serial_number' => 'nullable|string|max:255',
            'purchase_date' => 'nullable|date',
            'purchase_price' => 'nullable|numeric|min:0',
            'current_value' => 'nullable|numeric|min:0',
            'currency' => 'nullable|string|max:3',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'warranty_expiry' => 'nullable|date',
            'location_id' => 'nullable|exists:asset_locations,id',
            'status' => 'required|in:available,in_use,maintenance,retired,disposed',
            'condition' => 'required|in:excellent,good,fair,poor,damaged',
            'photo' => 'nullable|image|max:2048',
            'notes' => 'nullable|string',
        ]);

        if ($request->hasFile('photo')) {
            if ($asset->photo) {
                Storage::disk('public')->delete($asset->photo);
            }
            $validated['photo'] = $request->file('photo')->store('assets', 'public');
        }

        $asset->update($validated);

        return redirect()->route('assets.index')
            ->with('success', 'Asset updated successfully.');
    }

    public function destroy(Asset $asset)
    {
        $this->authorize('delete', $asset);

        if ($asset->photo) {
            Storage::disk('public')->delete($asset->photo);
        }

        $asset->delete();

        return response()->json([
            'success' => true,
            'message' => 'Asset deleted successfully.'
        ]);
    }
}
