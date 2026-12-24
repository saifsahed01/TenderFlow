<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductUnit;
use App\Services\CostingService;
use App\Services\StockService;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function __construct(
        protected StockService $stockService,
        protected CostingService $costingService
    ) {}

    public function index()
    {
        $products = Product::withCount([
            'units as available_count' => fn ($q) => $q->where('status', 'AVAILABLE'),
            'units as reserved_count'  => fn ($q) => $q->where('status', 'SOFT_RESERVED'),
            'units as defective_count' => fn ($q) => $q->where('status', 'DEFECTIVE'),
        ])->latest()->get();

        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'sku'                   => 'required|string|max:100|unique:products,sku',
            'name'                  => 'required|string|max:255',
            'min_threshold'         => 'required|integer|min:0',
            'default_selling_price' => 'required|numeric|min:0',
        ]);

        $product = Product::create($validated);

        return redirect()->route('products.show', $product)
            ->with('success', 'Product created. You can now register serial units below.');
    }

    public function show(Product $product)
    {
        $units = $product->units()->with('reservedProject')->latest()->get();
        $availableCount = $this->stockService->getAvailableCount($product->id);
        $isLowStock = $this->stockService->isLowStock($product);

        return view('products.show', compact('product', 'units', 'availableCount', 'isLowStock'));
    }

    public function addSerials(Request $request, Product $product)
    {
        $validated = $request->validate([
            'serial_numbers'   => 'required|string',
            'unit_landed_cost' => 'required|numeric|min:0',
        ]);

        $serials = array_filter(array_map('trim', preg_split('/\r\n|\r|\n|,/', $validated['serial_numbers'])));

        if (empty($serials)) {
            return back()->withErrors(['serial_numbers' => 'Enter at least one valid serial number.']);
        }

        // Prevent duplicates before hitting the DB unique index
        $existing = ProductUnit::whereIn('serial_number', $serials)->pluck('serial_number')->toArray();
        if (!empty($existing)) {
            return back()->withErrors([
                'serial_numbers' => 'Duplicate serial(s) already exist: ' . implode(', ', $existing),
            ]);
        }

        $this->costingService->receiveSerializedBatch(
            $product->id,
            $serials,
            (float) $validated['unit_landed_cost'],
            'Manual serial intake'
        );

        return back()->with('success', count($serials) . ' serial unit(s) added and WAC updated.');
    }

    public function markDefective(Request $request, ProductUnit $unit)
    {
        $validated = $request->validate([
            'reason' => 'required|string|max:255',
        ]);

        $this->stockService->markDefective($unit->id, $validated['reason']);

        return back()->with('success', "Unit {$unit->serial_number} marked as DEFECTIVE.");
    }

    public function lookupSerial(Request $request)
    {
        $query = trim((string) $request->input('serial', ''));
        $unit = null;

        if ($query !== '') {
            $unit = ProductUnit::with([
                'product',
                'reservedProject.client',
                'movements' => fn ($q) => $q->with(['creator', 'project'])->latest('created_at'),
            ])->where('serial_number', $query)->first();
        }

        return view('products.lookup', compact('query', 'unit'));
    }
}