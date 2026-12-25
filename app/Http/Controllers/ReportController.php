<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\ClientLedgerEntry;
use App\Models\DocumentItem;
use App\Models\Procurement;
use App\Models\Product;
use App\Models\ProductUnit;
use App\Models\Project;
use App\Models\Vendor;
use App\Models\VendorLedgerEntry;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $from = $request->input('from');
        $to   = $request->input('to');
        $days = (int) $request->input('days', 90);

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

        // FR-17: Per-Project Profitability Analytics
        $projectProfitability = Project::with(['client'])
            ->get()
            ->map(function ($project) {
                $revenue = ClientLedgerEntry::where('project_id', $project->id)
                    ->where('amount', '>', 0)
                    ->sum('amount');

                $cost = DocumentItem::whereHas('document', function ($q) use ($project) {
                    $q->where('project_id', $project->id)
                      ->where('type', 'BILL')
                      ->where('is_latest', true);
                })->selectRaw('COALESCE(SUM(quantity * COALESCE(unit_cost_snapshot, 0)), 0) as total_cost')
                  ->value('total_cost');

                $profit = $revenue - $cost;
                $margin = $revenue > 0 ? round(($profit / $revenue) * 100, 1) : 0;

                return [
                    'code'    => $project->code,
                    'title'   => $project->title,
                    'client'  => $project->client->name ?? '—',
                    'revenue' => (float) $revenue,
                    'cost'    => (float) $cost,
                    'profit'  => (float) $profit,
                    'margin'  => $margin,
                ];
            });

        // FR-18: Product Velocity Reporting (30/60/90/365 days)
        $sinceDate = now()->subDays($days);

        $soldByProduct = DocumentItem::query()
            ->whereHas('document', function ($q) use ($sinceDate) {
                $q->where('type', 'BILL')
                  ->where('is_latest', true)
                  ->where('created_at', '>=', $sinceDate);
            })
            ->selectRaw('product_id, SUM(quantity) as qty_sold')
            ->groupBy('product_id')
            ->pluck('qty_sold', 'product_id');

        $productVelocity = Product::withCount([
            'units as available_count' => fn ($q) => $q->where('status', 'AVAILABLE'),
        ])->get()->map(function ($product) use ($soldByProduct) {
            $sold = (int) ($soldByProduct[$product->id] ?? 0);

            $category = match (true) {
                $sold >= 10 => 'Fast-Moving',
                $sold >= 1  => 'Moderate',
                default     => 'Dead Stock',
            };

            return [
                'name'      => $product->name,
                'sku'       => $product->sku ?? '—',
                'sold'      => $sold,
                'available' => (int) $product->available_count,
                'category'  => $category,
            ];
        })->sortByDesc('sold')->values();

        return view('reports.index', compact(
            'from',
            'to',
            'days',
            'totalBilled',
            'totalCollected',
            'totalPurchased',
            'totalPaidOut',
            'netCashFlow',
            'grossMargin',
            'totalReceivables',
            'totalPayables',
            'inventoryValuation',
            'recentProcurements',
            'projectProfitability',
            'productVelocity'
        ));
    }
}