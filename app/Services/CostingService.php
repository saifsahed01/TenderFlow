<?php

namespace App\Services;

use App\Models\Procurement;
use App\Models\Product;
use App\Models\ProductUnit;
use App\Models\StockMovement;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CostingService
{
    /**
     * Distribute shipping, customs, and other landed costs across procurement items
     * proportionally by their base purchase value, returning unit landed cost per item.
     */
    public function allocateLandedCosts(Procurement $procurement): array
    {
        $items = $procurement->items;
        $totalLandedCharges = $procurement->shipping_cost
            + $procurement->customs_cost
            + $procurement->other_landed_cost;

        $totalBaseValue = $items->sum(fn ($item) => $item->qty_ordered * $item->unit_base_cost);

        $unitLandedCosts = [];

        foreach ($items as $item) {
            $itemBaseValue = $item->qty_ordered * $item->unit_base_cost;

            $allocatedShare = $totalBaseValue > 0
                ? ($itemBaseValue / $totalBaseValue) * $totalLandedCharges
                : 0;

            $unitLandedCost = $item->qty_ordered > 0
                ? $item->unit_base_cost + ($allocatedShare / $item->qty_ordered)
                : $item->unit_base_cost;

            $item->update([
                'allocated_landed_cost' => round($allocatedShare, 2),
            ]);

            $unitLandedCosts[$item->product_id] = round($unitLandedCost, 2);
        }

        return $unitLandedCosts;
    }

    /**
     * Receive a serialized batch of units for a product, recalculate WAC,
     * and record PURCHASE_IN movements in the immutable stock ledger.
     */
    public function receiveSerializedBatch(
        int $productId,
        array $serialNumbers,
        float $unitLandedCost,
        ?string $note = null
    ): void {
        DB::transaction(function () use ($productId, $serialNumbers, $unitLandedCost, $note) {
            $product = Product::lockForUpdate()->findOrFail($productId);

            $existingQty = ProductUnit::where('product_id', $productId)
                ->whereIn('status', ['AVAILABLE', 'SOFT_RESERVED', 'DISPATCHED'])
                ->count();

            $incomingQty = count($serialNumbers);
            $newTotalQty = $existingQty + $incomingQty;

            if ($newTotalQty > 0) {
                $newWac = (($existingQty * $product->current_wac) + ($incomingQty * $unitLandedCost)) / $newTotalQty;
                $product->update(['current_wac' => round($newWac, 2)]);
            }

            foreach ($serialNumbers as $serial) {
                $unit = ProductUnit::create([
                    'product_id' => $productId,
                    'serial_number' => trim($serial),
                    'status' => 'AVAILABLE',
                    'unit_landed_cost' => round($unitLandedCost, 2),
                ]);

                StockMovement::create([
                    'product_id' => $productId,
                    'product_unit_id' => $unit->id,
                    'project_id' => null,
                    'movement_type' => 'PURCHASE_IN',
                    'qty_change' => 1,
                    'note' => $note ?? 'Procurement stock receipt',
                    'created_by' => Auth::id(),
                ]);
            }
        });
    }
}