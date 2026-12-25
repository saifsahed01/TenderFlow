<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Product;
use App\Models\ProductUnit;
use App\Models\Project;
use App\Models\Vendor;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Inventory Valuation (available + soft reserved units at landed cost)
        $stockValuation = ProductUnit::whereIn('status', ['AVAILABLE', 'SOFT_RESERVED'])
            ->sum('unit_landed_cost');

        $availableUnitsCount = ProductUnit::where('status', 'AVAILABLE')->count();

        // 2. Low-Stock Alerts (products with <= 5 available units)
        $lowStockProducts = Product::withCount([
            'units as available_count' => fn ($q) => $q->where('status', 'AVAILABLE'),
        ])
            ->get()
            ->filter(fn ($product) => $product->available_count <= 5)
            ->values();

        // 3. Receivables & Payables
        $totalReceivables = Client::where('current_balance', '>', 0)->sum('current_balance');
        $totalPayables    = Vendor::where('current_balance', '>', 0)->sum('current_balance');

        // 4. Active Tender Projects
        $activeProjectsCount = Project::whereNotIn('status', ['CLOSED', 'COMPLETED', 'CANCELLED'])->count();
        $recentProjects = Project::with('client')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'stockValuation',
            'availableUnitsCount',
            'lowStockProducts',
            'totalReceivables',
            'totalPayables',
            'activeProjectsCount',
            'recentProjects'
        ));
    }
}