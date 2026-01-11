<?php

namespace App\Http\Controllers;

use App\Models\AssetCategory;
use Illuminate\Http\Request;

class AssetCategoryController extends Controller
{
    public function index(Request $request)
    {
        $query = AssetCategory::with('parent');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('code', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('is_active')) {
            $query->where('is_active', $request->is_active);
        }

        $categories = $query->latest()->paginate(20);

        return view('asset-categories.index', compact('categories'));
    }

    public function create()
    {
        $parentCategories = AssetCategory::active()->rootCategories()->get();
        return view('asset-categories.create', compact('parentCategories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:255|unique:asset_categories',
            'description' => 'nullable|string',
            'parent_id' => 'nullable|exists:asset_categories,id',
            'depreciation_rate' => 'nullable|numeric|min:0|max:100',
            'useful_life_years' => 'nullable|integer|min:1',
            'icon' => 'nullable|string|max:255',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        AssetCategory::create($validated);

        return redirect()->route('asset-categories.index')
            ->with('success', 'Asset category created successfully.');
    }

    public function show(AssetCategory $assetCategory)
    {
        $assetCategory->load(['parent', 'children', 'assets']);
        return view('asset-categories.show', compact('assetCategory'));
    }

    public function edit(AssetCategory $assetCategory)
    {
        $parentCategories = AssetCategory::active()
            ->where('id', '!=', $assetCategory->id)
            ->rootCategories()
            ->get();
        return view('asset-categories.edit', compact('assetCategory', 'parentCategories'));
    }

    public function update(Request $request, AssetCategory $assetCategory)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:255|unique:asset_categories,code,' . $assetCategory->id,
            'description' => 'nullable|string',
            'parent_id' => 'nullable|exists:asset_categories,id',
            'depreciation_rate' => 'nullable|numeric|min:0|max:100',
            'useful_life_years' => 'nullable|integer|min:1',
            'icon' => 'nullable|string|max:255',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        $assetCategory->update($validated);

        return redirect()->route('asset-categories.index')
            ->with('success', 'Asset category updated successfully.');
    }

    public function destroy(AssetCategory $assetCategory)
    {
        if ($assetCategory->assets()->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete category with existing assets.'
            ], 400);
        }

        $assetCategory->delete();

        return response()->json([
            'success' => true,
            'message' => 'Asset category deleted successfully.'
        ]);
    }
}
