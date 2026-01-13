<?php

namespace App\Http\Controllers;

use App\Models\Warehouse;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WarehouseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $this->authorize('viewAny', Warehouse::class);

        $query = Warehouse::with('manager');

        // Search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('name_lo', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%");
            });
        }

        // Status filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Type filter
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Sort
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $warehouses = $query->paginate(15);

        return view('warehouses.index', compact('warehouses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorize('create', Warehouse::class);

        $managers = User::whereHas('roles', function ($query) {
            $query->where('name', 'Warehouse Manager');
        })->orWhereHas('permissions', function ($query) {
            $query->where('name', 'manage_warehouses');
        })->get();

        return view('warehouses.create', compact('managers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->authorize('create', Warehouse::class);

        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:warehouses,code',
            'name' => 'required|string|max:255',
            'name_lo' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:main,branch,transit,returns',
            'address' => 'required|string',
            'province' => 'nullable|string|max:100',
            'district' => 'nullable|string|max:100',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:100',
            'manager_id' => 'nullable|exists:users,id',
            'total_capacity' => 'nullable|numeric|min:0',
            'status' => 'required|in:active,inactive,maintenance',
            'is_main' => 'boolean',
            'operating_hours' => 'nullable|array',
        ]);

        $validated['used_capacity'] = 0;

        $warehouse = Warehouse::create($validated);

        return redirect()->route('warehouses.show', $warehouse)
            ->with('success', 'Warehouse created successfully. / ສ້າງສາງເກັບສິນຄ້າສຳເລັດແລ້ວ.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Warehouse $warehouse)
    {
        $this->authorize('view', $warehouse);

        $warehouse->load([
            'manager',
            'locations' => function ($query) {
                $query->withCount('inventories');
            },
            'inventories' => function ($query) {
                $query->with('asset')->latest()->limit(10);
            }
        ]);

        // Statistics
        $stats = [
            'total_locations' => $warehouse->locations()->count(),
            'active_locations' => $warehouse->locations()->where('status', 'active')->count(),
            'total_inventory_items' => $warehouse->inventories()->count(),
            'total_inventory_value' => $warehouse->inventories()->sum('total_value'),
            'low_stock_items' => $warehouse->inventories()
                ->whereColumn('available_quantity', '<=', 'reorder_level')
                ->count(),
            'expiring_soon' => $warehouse->inventories()
                ->whereNotNull('expiry_date')
                ->where('expiry_date', '<=', now()->addDays(30))
                ->where('expiry_date', '>', now())
                ->count(),
        ];

        return view('warehouses.show', compact('warehouse', 'stats'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Warehouse $warehouse)
    {
        $this->authorize('update', $warehouse);

        $managers = User::whereHas('roles', function ($query) {
            $query->where('name', 'Warehouse Manager');
        })->orWhereHas('permissions', function ($query) {
            $query->where('name', 'manage_warehouses');
        })->get();

        return view('warehouses.edit', compact('warehouse', 'managers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Warehouse $warehouse)
    {
        $this->authorize('update', $warehouse);

        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:warehouses,code,' . $warehouse->id,
            'name' => 'required|string|max:255',
            'name_lo' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:main,branch,transit,returns',
            'address' => 'required|string',
            'province' => 'nullable|string|max:100',
            'district' => 'nullable|string|max:100',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:100',
            'manager_id' => 'nullable|exists:users,id',
            'total_capacity' => 'nullable|numeric|min:0',
            'status' => 'required|in:active,inactive,maintenance',
            'is_main' => 'boolean',
            'operating_hours' => 'nullable|array',
        ]);

        $warehouse->update($validated);

        return redirect()->route('warehouses.show', $warehouse)
            ->with('success', 'Warehouse updated successfully. / ອັບເດດສາງເກັບສິນຄ້າສຳເລັດແລ້ວ.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Warehouse $warehouse)
    {
        $this->authorize('delete', $warehouse);

        // Check if warehouse has inventory
        if ($warehouse->inventories()->where('quantity', '>', 0)->exists()) {
            return redirect()->route('warehouses.index')
                ->with('error', 'Cannot delete warehouse with existing inventory. / ບໍ່ສາມາດລຶບສາງທີ່ມີສິນຄ້າຄົງຄັງໄດ້.');
        }

        $warehouse->delete();

        return redirect()->route('warehouses.index')
            ->with('success', 'Warehouse deleted successfully. / ລຶບສາງເກັບສິນຄ້າສຳເລັດແລ້ວ.');
    }
}
