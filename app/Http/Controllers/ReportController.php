<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\ClientLedgerEntry;
use App\Models\Procurement;
use App\Models\ProductUnit;
use App\Models\Vendor;
use App\Models\VendorLedgerEntry;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $from = $request->input('from');
        $to   = $request->input('to');

        $clientLedger = ClientLedgerEntry::query()
            ->when($from, fn ($q) => $q->whereDate('created_at', '>=', $from))
            ->when($to, fn ($q) => $q->whereDate('created_at', '<=', $to));

        $vendorLedger = VendorLedgerEntry::query()
            ->when($from, fn ($q) => $q->whereDate('created_at', '>=', $from))
            ->when($to, fn ($q) => $q->whereDate('created_at', '<=', $to));

        $totalBilled    = (clone $clientLedger)->where('amount', '>', 0)->sum('amount');
        $totalCollected = abs((clone $clientLedger)->where('amount', '<', 0)->sum('amount'));

        $totalPurchased = (clone $vendorLedger)->where('amount', '>', 0)->sum('amount');
        $totalPaidOut   = abs((clone $vendorLedger)->where('amount', '<', 0)->sum('amount'));

        $netCashFlow = $totalCollected - $totalPaidOut;
        $grossMargin = $totalBilled - $totalPurchased;

        $totalReceivables = Client::where('current_balance', '>', 0)->sum('current_balance');
        $totalPayables    = Vendor::where('current_balance', '>', 0)->sum('current_balance');

        $inventoryValuation = ProductUnit::whereIn('status', ['AVAILABLE', 'SOFT_RESERVED'])
            ->sum('unit_landed_cost');

        $recentProcurements = Procurement::with('vendor')
            ->when($from, fn ($q) => $q->whereDate('created_at', '>=', $from))
            ->when($to, fn ($q) => $q->whereDate('created_at', '<=', $to))
            ->latest()
            ->take(10)
            ->get();

        return view('reports.index', compact(
            'from',
            'to',
            'totalBilled',
            'totalCollected',
            'totalPurchased',
            'totalPaidOut',
            'netCashFlow',
            'grossMargin',
            'totalReceivables',
            'totalPayables',
            'inventoryValuation',
            'recentProcurements'
        ));
    }
}