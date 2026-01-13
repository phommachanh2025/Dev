<?php

namespace App\Http\Controllers;

use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VendorController extends Controller
{
    /**
     * Display a listing of vendors
     */
    public function index(Request $request)
    {
        $query = Vendor::with('contacts');

        // Filters
        if ($request->filled('is_active')) {
            $query->where('is_active', $request->is_active);
        }

        if ($request->filled('is_verified')) {
            $query->where('is_verified', $request->is_verified);
        }

        if ($request->filled('vendor_type')) {
            $query->where('vendor_type', $request->vendor_type);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('vendor_code', 'like', "%{$search}%")
                    ->orWhere('contact_person', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'created_at');
        $sortDir = $request->get('sort_dir', 'desc');
        $query->orderBy($sortBy, $sortDir);

        $vendors = $query->paginate(20);

        // Get filter options
        $vendorTypes = ['goods', 'services', 'both'];

        return view('procurement.vendors.index', compact('vendors', 'vendorTypes'));
    }

    /**
     * Show the form for creating a new vendor
     */
    public function create()
    {
        $this->authorize('create', Vendor::class);

        return view('procurement.vendors.create');
    }

    /**
     * Store a newly created vendor
     */
    public function store(Request $request)
    {
        $this->authorize('create', Vendor::class);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'name_en' => 'nullable|string|max:255',
            'name_lo' => 'nullable|string|max:255',
            'contact_person' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
            'tax_id' => 'nullable|string|max:100',
            'website' => 'nullable|url|max:255',
            'company_registration' => 'nullable|string|max:100',
            'product_categories' => 'nullable|array',
            'vendor_type' => 'required|in:goods,services,both',
            'payment_terms' => 'nullable|string|max:255',
            'currency' => 'nullable|string|size:3',
            'notes' => 'nullable|string',
        ]);

        DB::beginTransaction();
        try {
            $vendor = Vendor::create($validated);

            DB::commit();

            return redirect()->route('procurement.vendors.show', $vendor)
                ->with('success', 'ສ້າງຜູ້ສະໜອງສຳເລັດ!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()
                ->with('error', 'ເກີດຂໍ້ຜິດພາດ: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified vendor
     */
    public function show(Vendor $vendor)
    {
        $this->authorize('view', $vendor);

        $vendor->load(['contacts', 'products', 'creator']);

        // Get statistics
        $stats = [
            'total_contacts' => $vendor->contacts()->count(),
            'active_contacts' => $vendor->contacts()->where('is_active', true)->count(),
            'total_products' => $vendor->products()->count(),
            'available_products' => $vendor->products()->where('is_available', true)->count(),
        ];

        return view('procurement.vendors.show', compact('vendor', 'stats'));
    }

    /**
     * Show the form for editing the specified vendor
     */
    public function edit(Vendor $vendor)
    {
        $this->authorize('update', $vendor);

        return view('procurement.vendors.edit', compact('vendor'));
    }

    /**
     * Update the specified vendor
     */
    public function update(Request $request, Vendor $vendor)
    {
        $this->authorize('update', $vendor);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'name_en' => 'nullable|string|max:255',
            'name_lo' => 'nullable|string|max:255',
            'contact_person' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
            'tax_id' => 'nullable|string|max:100',
            'website' => 'nullable|url|max:255',
            'company_registration' => 'nullable|string|max:100',
            'product_categories' => 'nullable|array',
            'vendor_type' => 'required|in:goods,services,both',
            'payment_terms' => 'nullable|string|max:255',
            'currency' => 'nullable|string|size:3',
            'performance_rating' => 'nullable|in:excellent,good,average,poor',
            'notes' => 'nullable|string',
        ]);

        $vendor->update($validated);

        return redirect()->route('procurement.vendors.show', $vendor)
            ->with('success', 'ອັບເດດຜູ້ສະໜອງສຳເລັດ!');
    }

    /**
     * Remove the specified vendor
     */
    public function destroy(Vendor $vendor)
    {
        $this->authorize('delete', $vendor);

        try {
            $vendor->delete();
            return redirect()->route('procurement.vendors.index')
                ->with('success', 'ລຶບຜູ້ສະໜອງສຳເລັດ!');
        } catch (\Exception $e) {
            return back()->with('error', 'ບໍ່ສາມາດລຶບຜູ້ສະໜອງໄດ້: ' . $e->getMessage());
        }
    }

    /**
     * Verify vendor
     */
    public function verify(Vendor $vendor)
    {
        $this->authorize('verify', $vendor);

        $vendor->update([
            'is_verified' => true,
            'verified_at' => now(),
        ]);

        return back()->with('success', 'ຢືນຢັນຜູ້ສະໜອງສຳເລັດ!');
    }

    /**
     * Toggle vendor active status
     */
    public function toggleActive(Vendor $vendor)
    {
        $this->authorize('update', $vendor);

        $vendor->update([
            'is_active' => !$vendor->is_active,
        ]);

        $message = $vendor->is_active ? 'ເປີດໃຊ້ງານຜູ້ສະໜອງແລ້ວ' : 'ປິດໃຊ້ງານຜູ້ສະໜອງແລ້ວ';

        return back()->with('success', $message);
    }
}
