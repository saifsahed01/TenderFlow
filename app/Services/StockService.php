<?php

namespace App\Services;

use App\Models\Product;
use App\Models\ProductUnit;
use App\Models\StockMovement;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class StockService
{
    /**
     * Soft-reserve available serial units when a Quotation is approved.
     */
    public function softReserve(int $productId, int $projectId, array $unitIds, ?string $note = null): void
    {
        DB::transaction(function () use ($productId, $projectId, $unitIds, $note) {
            $units = ProductUnit::whereIn('id', $unitIds)
                ->where('product_id', $productId)
                ->where('status', 'AVAILABLE')
                ->lockForUpdate()
                ->get();

            if ($units->count() !== count($unitIds)) {
                throw new InvalidArgumentException('One or more selected serial units are no longer AVAILABLE.');
            }

            foreach ($units as $unit) {
                $unit->update([
                    'status' => 'SOFT_RESERVED',
                    'reserved_project_id' => $projectId,
                ]);

                StockMovement::create([
                    'product_id' => $productId,
                    'product_unit_id' => $unit->id,
                    'project_id' => $projectId,
                    'movement_type' => 'SOFT_RESERVE',
                    'qty_change' => -1,
                    'note' => $note ?? 'Soft-reserved for approved quotation',
                    'created_by' => Auth::id(),
                ]);
            }
        });
    }

    /**
     * Mark units as DISPATCHED when a Delivery Challan is issued.
     */
    public function dispatch(int $productId, int $projectId, array $unitIds, ?string $note = null): void
    {
        DB::transaction(function () use ($productId, $projectId, $unitIds, $note) {
            $units = ProductUnit::whereIn('id', $unitIds)
                ->where('product_id', $productId)
                ->whereIn('status', ['AVAILABLE', 'SOFT_RESERVED'])
                ->lockForUpdate()
                ->get();

            if ($units->count() !== count($unitIds)) {
                throw new InvalidArgumentException('Selected units cannot be dispatched (invalid status).');
            }

            foreach ($units as $unit) {
                $unit->update([
                    'status' => 'DISPATCHED',
                    'reserved_project_id' => $projectId,
                ]);

                StockMovement::create([
                    'product_id' => $productId,
                    'product_unit_id' => $unit->id,
                    'project_id' => $projectId,
                    'movement_type' => 'DISPATCH',
                    'qty_change' => 0, // Already deducted from available during reserve or handled here
                    'note' => $note ?? 'Dispatched on Delivery Challan',
                    'created_by' => Auth::id(),
                ]);
            }
        });
    }

    /**
     * Hard-deduct units as SOLD when a Bill/Invoice is finalized.
     */
    public function markSold(int $productId, int $projectId, array $unitIds, ?string $warrantyExpiry = null, ?string $note = null): void
    {
        DB::transaction(function () use ($productId, $projectId, $unitIds, $warrantyExpiry, $note) {
            $units = ProductUnit::whereIn('id', $unitIds)
                ->where('product_id', $productId)
                ->whereIn('status', ['SOFT_RESERVED', 'DISPATCHED', 'AVAILABLE'])
                ->lockForUpdate()
                ->get();

            if ($units->count() !== count($unitIds)) {
                throw new InvalidArgumentException('One or more units cannot be marked SOLD.');
            }

            foreach ($units as $unit) {
                $unit->update([
                    'status' => 'SOLD',
                    'reserved_project_id' => $projectId,
                    'warranty_expiry_date' => $warrantyExpiry,
                ]);

                StockMovement::create([
                    'product_id' => $productId,
                    'product_unit_id' => $unit->id,
                    'project_id' => $projectId,
                    'movement_type' => 'HARD_DEDUCT',
                    'qty_change' => -1,
                    'note' => $note ?? 'Finalized Bill - Hard Deduct',
                    'created_by' => Auth::id(),
                ]);
            }
        });
    }

    /**
     * Immutable stock reversal (cancellation or customer return).
     * Never deletes old rows—always appends a RETURN_REVERSAL entry.
     */
    public function reverseUnit(int $unitId, string $reason): ProductUnit
    {
        return DB::transaction(function () use ($unitId, $reason) {
            $unit = ProductUnit::lockForUpdate()->findOrFail($unitId);

            if ($unit->status === 'AVAILABLE') {
                throw new InvalidArgumentException('Unit is already AVAILABLE.');
            }

            $oldProjectId = $unit->reserved_project_id;

            $unit->update([
                'status' => 'AVAILABLE',
                'reserved_project_id' => null,
            ]);

            StockMovement::create([
                'product_id' => $unit->product_id,
                'product_unit_id' => $unit->id,
                'project_id' => $oldProjectId,
                'movement_type' => 'RETURN_REVERSAL',
                'qty_change' => 1,
                'note' => "Reversal: {$reason}",
                'created_by' => Auth::id(),
            ]);

            return $unit;
        });
    }

    /**
     * Isolate a damaged/RMA unit so it cannot be sold or reserved.
     */
    public function markDefective(int $unitId, string $reason): ProductUnit
    {
        return DB::transaction(function () use ($unitId, $reason) {
            $unit = ProductUnit::lockForUpdate()->findOrFail($unitId);

            $unit->update([
                'status' => 'DEFECTIVE',
                'reserved_project_id' => null,
            ]);

            StockMovement::create([
                'product_id' => $unit->product_id,
                'product_unit_id' => $unit->id,
                'project_id' => null,
                'movement_type' => 'MARK_DEFECTIVE',
                'qty_change' => -1,
                'note' => "Defective/RMA: {$reason}",
                'created_by' => Auth::id(),
            ]);

            return $unit;
        });
    }

    /**
     * Helper: count currently available units for a product.
     */
    public function getAvailableCount(int $productId): int
    {
        return ProductUnit::where('product_id', $productId)
            ->where('status', 'AVAILABLE')
            ->count();
    }

    /**
     * Helper: check if a product has hit or fallen below its min_threshold.
     */
    public function isLowStock(Product $product): bool
    {
        return $this->getAvailableCount($product->id) <= $product->min_threshold;
    }
}