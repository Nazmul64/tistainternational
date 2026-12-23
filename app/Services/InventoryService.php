<?php

namespace App\Services;

use App\Models\AgentPointStock;
use App\Models\ProductVariant;
use App\Models\StockBatch;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class InventoryService
{
    public function addStock(
        int $agentPointId,
        ProductVariant $variant,
        float $quantity,
        string $movementType,
        ?string $referenceType = null,
        ?int $referenceId = null,
        ?User $actor = null,
        ?string $batchNumber = null,
        ?string $expiryDate = null,
        ?int $supplierId = null,
        ?string $remarks = null
    ): AgentPointStock {
        if ($quantity <= 0) {
            throw new RuntimeException('Stock quantity to add must be greater than zero.');
        }

        return DB::transaction(function () use (
            $agentPointId, $variant, $quantity, $movementType,
            $referenceType, $referenceId, $actor, $batchNumber, $expiryDate, $supplierId, $remarks
        ) {
            $stock = AgentPointStock::where('agent_point_id', $agentPointId)
                ->where('product_variant_id', $variant->id)
                ->lockForUpdate()
                ->first();

            if (! $stock) {
                $stock = AgentPointStock::create([
                    'agent_point_id' => $agentPointId,
                    'product_id' => $variant->product_id,
                    'product_variant_id' => $variant->id,
                    'quantity' => 0,
                    'reserved_quantity' => 0,
                    'available_quantity' => 0,
                ]);
                $stock = AgentPointStock::whereKey($stock->id)->lockForUpdate()->first();
            }

            $stock->quantity = (float) $stock->quantity + $quantity;
            $stock->available_quantity = (float) $stock->quantity - (float) $stock->reserved_quantity;
            $stock->save();

            StockMovement::create([
                'agent_point_id' => $agentPointId,
                'product_variant_id' => $variant->id,
                'movement_type' => $movementType,
                'reference_type' => $referenceType,
                'reference_id' => $referenceId,
                'quantity_in' => $quantity,
                'quantity_out' => 0,
                'balance_after' => $stock->quantity,
                'remarks' => $remarks,
                'created_by' => $actor?->id,
            ]);

            StockBatch::create([
                'agent_point_id' => $agentPointId,
                'product_variant_id' => $variant->id,
                'batch_number' => $batchNumber ?: 'BATCH-' . now()->format('Ymd') . '-' . $variant->id,
                'received_quantity' => $quantity,
                'available_quantity' => $quantity,
                'purchase_price' => $variant->purchase_price,
                'expiry_date' => $expiryDate,
                'supplier_id' => $supplierId,
            ]);

            return $stock;
        });
    }

    public function deductStock(
        int $agentPointId,
        int $productVariantId,
        float $quantity,
        string $movementType,
        ?string $referenceType = null,
        ?int $referenceId = null,
        ?User $actor = null,
        ?string $remarks = null
    ): AgentPointStock {
        if ($quantity <= 0) {
            throw new RuntimeException('Stock quantity to deduct must be greater than zero.');
        }

        return DB::transaction(function () use (
            $agentPointId, $productVariantId, $quantity, $movementType,
            $referenceType, $referenceId, $actor, $remarks
        ) {
            $stock = AgentPointStock::where('agent_point_id', $agentPointId)
                ->where('product_variant_id', $productVariantId)
                ->lockForUpdate()
                ->first();

            if (! $stock || (float) $stock->available_quantity < $quantity) {
                throw new RuntimeException('Insufficient stock at the selected Agent Point.');
            }

            $stock->quantity = (float) $stock->quantity - $quantity;
            $stock->available_quantity = (float) $stock->quantity - (float) $stock->reserved_quantity;
            $stock->save();

            // FEFO (First Expired, First Out) batch deduction
            $remainingToDeduct = $quantity;
            $batches = StockBatch::where('agent_point_id', $agentPointId)
                ->where('product_variant_id', $productVariantId)
                ->where('available_quantity', '>', 0)
                ->orderByRaw('CASE WHEN expiry_date IS NULL THEN 1 ELSE 0 END, expiry_date ASC, id ASC')
                ->lockForUpdate()
                ->get();

            foreach ($batches as $batch) {
                if ($remainingToDeduct <= 0) {
                    break;
                }
                $take = min((float) $batch->available_quantity, $remainingToDeduct);
                $batch->available_quantity = (float) $batch->available_quantity - $take;
                $batch->save();
                $remainingToDeduct -= $take;
            }

            StockMovement::create([
                'agent_point_id' => $agentPointId,
                'product_variant_id' => $productVariantId,
                'movement_type' => $movementType,
                'reference_type' => $referenceType,
                'reference_id' => $referenceId,
                'quantity_in' => 0,
                'quantity_out' => $quantity,
                'balance_after' => $stock->quantity,
                'remarks' => $remarks,
                'created_by' => $actor?->id,
            ]);

            return $stock;
        });
    }

    public function getAvailableStock(int $agentPointId, int $productVariantId): float
    {
        $stock = AgentPointStock::where('agent_point_id', $agentPointId)
            ->where('product_variant_id', $productVariantId)
            ->first();

        return $stock ? (float) $stock->available_quantity : 0.0;
    }
}
