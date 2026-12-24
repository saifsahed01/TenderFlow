<?php

namespace App\Http\Controllers;

use App\Models\Procurement;
use App\Models\ProcurementItem;
use App\Models\Product;
use App\Models\ProductUnit;
use App\Models\Project;
use App\Models\Vendor;
use App\Models\VendorLedgerEntry;
use App\Services\CostingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ProcurementController extends Controller
{
    public function __construct(
        protected CostingService $costingService
    ) {}

    public function index()
    {
        $procurements = Procurement::with(['vendor', 'project'])
            ->withCount('items')
            ->latest()
            ->get();

        return view('procurements.index', compact('procurements'));
    }

    public function create()
    {
        $vendors  = Vendor::orderBy('name')->get();
        $projects = Project::orderBy('code')->get();
        $products = Product::orderBy('name')->get();

        return view('procurements.create', compact('vendors', 'projects', 'products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'vendor_id'             => 'required|exists:vendors,id',
            'project_id'            => 'nullable|exists:projects,id',
            'reference_no'          => 'required|string|max:100|unique:procurements,reference_no',
            'shipping_cost'         => 'nullable|numeric|min:0',
            'customs_cost'          => 'nullable|numeric|min:0',
            'other_cost'            => 'nullable|numeric|min:0',
            'items'                 => 'required|array|min:1',
            'items.*.product_id'    => 'required|exists:products,id',
            'items.*.quantity'      => 'required|integer|min:1',
            'items.*.unit_cost'     => 'required|numeric|min:0',
            'items.*.serial_numbers'=> 'required|string',
        ]);

        // Parse & validate serial numbers before opening DB transaction
        $parsedItems = [];
        $allSerials  = [];
        $baseSubtotal = 0;

        foreach ($validated['items'] as $idx => $row) {
            $serials = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n|,/', $row['serial_numbers']))));
            if (count($serials) !== (int) $row['quantity']) {
                return back()->withInput()->withErrors([
                    'items' => "Row #" . ($idx + 1) . ": Expected {$row['quantity']} serial number(s), got " . count($serials) . '.',
                ]);
            }

            $baseSubtotal += $row['quantity'] * $row['unit_cost'];
            $allSerials = array_merge($allSerials, $serials);
            $parsedItems[] = array_merge($row, ['serials' => $serials]);
        }

        if (count($allSerials) !== count(array_unique($allSerials))) {
            return back()->withInput()->withErrors(['items' => 'Duplicate serial numbers found within this procurement batch.']);
        }

        $existing = ProductUnit::whereIn('serial_number', $allSerials)->pluck('serial_number')->toArray();
        if (!empty($existing)) {
            return back()->withInput()->withErrors([
                'items' => 'Serial(s) already exist in inventory: ' . implode(', ', $existing),
            ]);
        }

        $shipping = (float) ($validated['shipping_cost'] ?? 0);
        $customs  = (float) ($validated['customs_cost'] ?? 0);
        $other    = (float) ($validated['other_cost'] ?? 0);
        $extraLandedTotal = $shipping + $customs + $other;
        $grandTotal = $baseSubtotal + $extraLandedTotal;

        $procurement = DB::transaction(function () use ($validated, $parsedItems, $baseSubtotal, $shipping, $customs, $other, $extraLandedTotal, $grandTotal) {
            $proc = Procurement::create([
                'vendor_id'      => $validated['vendor_id'],
                'project_id'     => $validated['project_id'] ?? null,
                'reference_no'   => $validated['reference_no'],
                'subtotal'       => $baseSubtotal,
                'shipping_cost'  => $shipping,
                'customs_cost'   => $customs,
                'other_cost'     => $other,
                'grand_total'    => $grandTotal,
                'status'         => 'RECEIVED',
            ]);

            foreach ($parsedItems as $row) {
                $lineBaseCost = $row['quantity'] * $row['unit_cost'];
                // Proportional landed cost allocation by value share
                $shareRatio = $baseSubtotal > 0 ? ($lineBaseCost / $baseSubtotal) : 0;
                $allocatedExtra = $extraLandedTotal * $shareRatio;
                $unitLandedCost = round(($lineBaseCost + $allocatedExtra) / $row['quantity'], 2);

                ProcurementItem::create([
                    'procurement_id'   => $proc->id,
                    'product_id'       => $row['product_id'],
                    'quantity'         => $row['quantity'],
                    'qty_ordered'      => $row['quantity'], 
                    'unit_base_cost'   => $row['unit_cost'],
                    'unit_cost'        => $row['unit_cost'],
                    'allocated_extra'  => round($allocatedExtra, 2),
                    'unit_landed_cost' => $unitLandedCost,
                    'line_total'       => round($lineBaseCost + $allocatedExtra, 2),
                ]);

                // Receive serials & recalculate WAC
                $this->costingService->receiveSerializedBatch(
                    (int) $row['product_id'],
                    $row['serials'],
                    $unitLandedCost,
                    "Procurement {$proc->reference_no} (Landed cost incl. shipping/customs)"
                );
            }

            // Record Vendor Ledger entry
            $vendor = Vendor::findOrFail($validated['vendor_id']);
            VendorLedgerEntry::create([
                'vendor_id'    => $vendor->id,
                'type'         => 'PURCHASE',
                'amount'       => $grandTotal,
                'reference_no' => $proc->reference_no,
                'note'         => "Procurement received ({$proc->items->count()} item line(s))",
                'created_by'   => Auth::id(),
            ]);
            $vendor->increment('current_balance', $grandTotal);

            return $proc;
        });

        return redirect()->route('procurements.show', $procurement)
            ->with('success', "Procurement {$procurement->reference_no} received. Landed costs allocated, serials stocked, and Vendor Ledger updated.");
    }

    public function show(Procurement $procurement)
    {
        $procurement->load(['vendor', 'project', 'items.product']);
        return view('procurements.show', compact('procurement'));
    }
}