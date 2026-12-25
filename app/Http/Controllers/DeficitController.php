<?php

namespace App\Http\Controllers;

use App\Models\DocumentItem;
use App\Models\Product;

class DeficitController extends Controller
{
    public function index()
    {
        // Sum quantities required across latest DRAFT / APPROVED Quotations
        $requiredByProduct = DocumentItem::query()
            ->whereHas('document', function ($q) {
                $q->where('type', 'QUOTATION')
                  ->where('is_latest', true)
                  ->whereIn('status', ['DRAFT', 'APPROVED']);
            })
            ->selectRaw('product_id, SUM(quantity) as total_required')
            ->groupBy('product_id')
            ->pluck('total_required', 'product_id');

        $products = Product::withCount([
            'units as available_count' => fn ($q) => $q->where('status', 'AVAILABLE'),
        ])->get();

        $deficits = $products->map(function ($product) use ($requiredByProduct) {
            $required  = (int) ($requiredByProduct[$product->id] ?? 0);
            $available = (int) $product->available_count;
            $shortage  = max(0, $required - $available);

            return [
                'product'   => $product,
                'required'  => $required,
                'available' => $available,
                'shortage'  => $shortage,
                'below_min' => $available <= ($product->min_threshold ?? 5),
            ];
        })->filter(fn ($row) => $row['shortage'] > 0 || $row['below_min'])
          ->sortByDesc('shortage')
          ->values();

        return view('deficits.index', compact('deficits'));
    }
}