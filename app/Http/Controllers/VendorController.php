<?php

namespace App\Http\Controllers;

use App\Models\Vendor;
use App\Models\VendorLedgerEntry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class VendorController extends Controller
{
    public function index()
    {
        $vendors = Vendor::withCount('procurements')->latest()->get();
        return view('vendors.index', compact('vendors'));
    }

    public function create()
    {
        return view('vendors.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'            => 'required|string|max:255',
            'contact_person'  => 'nullable|string|max:255',
            'phone'           => 'nullable|string|max:50',
            'email'           => 'nullable|email|max:255',
            'address'         => 'nullable|string',
            'opening_balance' => 'nullable|numeric',
        ]);

        $opening = (float) ($validated['opening_balance'] ?? 0);

        Vendor::create([
            'name'            => $validated['name'],
            'contact_person'  => $validated['contact_person'] ?? null,
            'phone'           => $validated['phone'] ?? null,
            'email'           => $validated['email'] ?? null,
            'address'         => $validated['address'] ?? null,
            'opening_balance' => $opening,
            'current_balance' => $opening,
        ]);

        return redirect()->route('vendors.index')
            ->with('success', 'Vendor created successfully.');
    }

    public function show(Vendor $vendor)
    {
        $vendor->load([
            'procurements'  => fn ($q) => $q->with('project')->latest(),
            'ledgerEntries' => fn ($q) => $q->latest('created_at'),
        ]);

        return view('vendors.show', compact('vendor'));
    }

    public function recordPayment(Request $request, Vendor $vendor)
    {
        $validated = $request->validate([
            'amount'       => 'required|numeric|min:0.01',
            'reference_no' => 'nullable|string|max:100',
            'note'         => 'nullable|string|max:255',
        ]);

        DB::transaction(function () use ($validated, $vendor) {
            VendorLedgerEntry::create([
                'vendor_id'    => $vendor->id,
                'type'         => 'PAYMENT',
                'amount'       => -$validated['amount'],
                'reference_no' => $validated['reference_no'] ?? ('VPAY-' . now()->format('YmdHis')),
                'note'         => $validated['note'] ?? 'Vendor payment recorded',
                'created_by'   => Auth::id(),
            ]);

            $vendor->decrement('current_balance', $validated['amount']);
        });

        return back()->with('success', 'Payment of ৳' . number_format($validated['amount'], 2) . ' recorded to vendor ledger.');
    }
}