<?php

namespace App\Services;

use App\Models\ProductVariant;
use App\Models\StockReceipt;
use App\Models\StockReceiptItem;
use App\Models\StockShipment;
use App\Models\StockShipmentItem;
use App\Models\StockSupplyRequest;
use App\Models\StockSupplyRequestItem;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class ProcurementService
{
    public function __construct(
        private InventoryService $inventoryService,
        private AuditLogService $auditLog
    ) {}

    public function createSupplyRequest(Supplier $supplier, User $actor, array $data): StockSupplyRequest
    {
        if ($supplier->approval_status !== 'approved') {
            throw new RuntimeException('Supplier must be approved by Admin before submitting supply requests.');
        }

        return DB::transaction(function () use ($supplier, $actor, $data) {
            $request = StockSupplyRequest::create([
                'request_number' => 'SR-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5)),
                'supplier_id' => $supplier->id,
                'agent_point_id' => $data['agent_point_id'] ?? null,
                'requested_by' => $actor->id,
                'request_date' => now()->toDateString(),
                'expected_delivery_date' => $data['expected_delivery_date'] ?? null,
                'status' => 'pending_admin_approval',
                'delivery_note' => $data['delivery_note'] ?? null,
            ]);

            $total = 0;
            foreach ($data['items'] as $item) {
                $variant = ProductVariant::findOrFail($item['product_variant_id']);
                $lineTotal = (float) $item['requested_quantity'] * (float) $item['purchase_price'];
                $total += $lineTotal;

                StockSupplyRequestItem::create([
                    'supply_request_id' => $request->id,
                    'product_id' => $variant->product_id,
                    'product_variant_id' => $variant->id,
                    'requested_quantity' => $item['requested_quantity'],
                    'approved_quantity' => 0,
                    'unit' => $item['unit'] ?? $variant->weight_unit,
                    'purchase_price' => $item['purchase_price'],
                    'total_amount' => $lineTotal,
                ]);
            }

            $request->update(['total_amount' => $total]);

            $this->auditLog->log($actor, 'supply_request_created', 'procurement', StockSupplyRequest::class, $request->id);

            return $request->load('items');
        });
    }

    public function approveSupplyRequest(StockSupplyRequest $supplyRequest, User $admin, int $agentPointId, ?string $adminNote = null): StockSupplyRequest
    {
        if ($supplyRequest->status !== 'pending_admin_approval') {
            throw new RuntimeException('Supply request is not awaiting admin approval.');
        }

        return DB::transaction(function () use ($supplyRequest, $admin, $agentPointId, $adminNote) {
            $supplyRequest->update([
                'agent_point_id' => $agentPointId,
                'status' => 'approved',
                'admin_note' => $adminNote,
                'approved_by' => $admin->id,
                'approved_at' => now(),
            ]);

            foreach ($supplyRequest->items as $item) {
                $item->update(['approved_quantity' => $item->requested_quantity]);
            }

            $this->auditLog->log($admin, 'supply_request_approved', 'procurement', StockSupplyRequest::class, $supplyRequest->id);

            return $supplyRequest->fresh('items');
        });
    }

    public function dispatchShipment(StockSupplyRequest $supplyRequest, User $supplierUser, array $data): StockShipment
    {
        if ($supplyRequest->status !== 'approved') {
            throw new RuntimeException('Only Admin-approved Purchase Orders can be dispatched.');
        }

        return DB::transaction(function () use ($supplyRequest, $supplierUser, $data) {
            $shipment = StockShipment::create([
                'supply_request_id' => $supplyRequest->id,
                'shipment_number' => 'SHP-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5)),
                'challan_number' => $data['challan_number'] ?? ('CHL-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4))),
                'supplier_id' => $supplyRequest->supplier_id,
                'agent_point_id' => $supplyRequest->agent_point_id,
                'dispatch_date' => $data['dispatch_date'] ?? now()->toDateString(),
                'expected_arrival_date' => $data['expected_arrival_date'] ?? null,
                'delivery_note' => $data['delivery_note'] ?? null,
                'vehicle_number' => $data['vehicle_number'] ?? null,
                'driver_info' => $data['driver_info'] ?? null,
                'dispatched_by' => $supplierUser->id,
                'status' => 'dispatched',
            ]);

            foreach ($data['items'] as $item) {
                $variant = ProductVariant::findOrFail($item['product_variant_id']);
                StockShipmentItem::create([
                    'shipment_id' => $shipment->id,
                    'product_id' => $variant->product_id,
                    'product_variant_id' => $variant->id,
                    'dispatched_quantity' => $item['dispatched_quantity'],
                    'unit' => $item['unit'] ?? $variant->weight_unit,
                    'batch_number' => $item['batch_number'] ?? null,
                    'expiry_date' => $item['expiry_date'] ?? null,
                ]);
            }

            $supplyRequest->update(['status' => 'dispatched']);

            $this->auditLog->log($supplierUser, 'shipment_dispatched', 'procurement', StockShipment::class, $shipment->id);

            return $shipment->load('items');
        });
    }

    public function approveShipmentForAgentPoint(StockShipment $shipment, User $admin, ?int $agentPointId = null): StockShipment
    {
        $shipment->update([
            'agent_point_id' => $agentPointId ?? $shipment->agent_point_id,
            'status' => 'sent_to_agent_point',
            'admin_approved_by' => $admin->id,
            'admin_approved_at' => now(),
        ]);

        $this->auditLog->log($admin, 'shipment_sent_to_agent_point', 'procurement', StockShipment::class, $shipment->id);

        return $shipment;
    }

    public function submitAgentReceipt(StockShipment $shipment, User $agentUser, array $data): StockReceipt
    {
        if (! in_array($shipment->status, ['sent_to_agent_point', 'dispatched'], true)) {
            throw new RuntimeException('Shipment is not ready for agent receiving.');
        }

        return DB::transaction(function () use ($shipment, $agentUser, $data) {
            $receipt = StockReceipt::create([
                'shipment_id' => $shipment->id,
                'agent_point_id' => $shipment->agent_point_id,
                'received_by' => $agentUser->id,
                'received_date' => $data['received_date'] ?? now()->toDateString(),
                'total_items' => count($data['items']),
                'remarks' => $data['remarks'] ?? null,
                'proof_images' => $data['proof_images'] ?? null,
                'status' => 'pending_admin_approval',
                'submitted_at' => now(),
            ]);

            foreach ($data['items'] as $item) {
                $shipmentItem = StockShipmentItem::where('shipment_id', $shipment->id)
                    ->whereKey($item['shipment_item_id'])
                    ->firstOrFail();

                $dispatched = (float) $shipmentItem->dispatched_quantity;
                $received = (float) $item['received_quantity'];
                $damaged = (float) ($item['damaged_quantity'] ?? 0);
                $rejected = (float) ($item['rejected_quantity'] ?? 0);
                $shortage = max(0, $dispatched - $received);
                $accepted = max(0, $received - $damaged - $rejected);

                StockReceiptItem::create([
                    'receipt_id' => $receipt->id,
                    'shipment_item_id' => $shipmentItem->id,
                    'product_id' => $shipmentItem->product_id,
                    'product_variant_id' => $shipmentItem->product_variant_id,
                    'dispatched_quantity' => $dispatched,
                    'received_quantity' => $received,
                    'damaged_quantity' => $damaged,
                    'rejected_quantity' => $rejected,
                    'shortage_quantity' => $shortage,
                    'accepted_quantity' => $accepted,
                    'remarks' => $item['remarks'] ?? null,
                ]);
            }

            $shipment->update(['status' => 'received']);

            $this->auditLog->log($agentUser, 'agent_receipt_submitted', 'procurement', StockReceipt::class, $receipt->id);

            return $receipt->load('items');
        });
    }

    public function verifyAndApproveReceipt(StockReceipt $receipt, User $admin): StockReceipt
    {
        return DB::transaction(function () use ($receipt, $admin) {
            $lockedReceipt = StockReceipt::whereKey($receipt->id)->lockForUpdate()->firstOrFail();

            if ($lockedReceipt->status === 'approved') {
                throw new RuntimeException('Stock receipt has already been approved.');
            }

            foreach ($lockedReceipt->items()->with(['variant', 'shipmentItem'])->get() as $item) {
                $accepted = (float) $item->accepted_quantity;
                if ($accepted > 0) {
                    $this->inventoryService->addStock(
                        agentPointId: $lockedReceipt->agent_point_id,
                        variant: $item->variant,
                        quantity: $accepted,
                        movementType: 'supplier_receipt',
                        referenceType: StockReceipt::class,
                        referenceId: $lockedReceipt->id,
                        actor: $admin,
                        batchNumber: $item->shipmentItem?->batch_number,
                        expiryDate: $item->shipmentItem?->expiry_date?->toDateString(),
                        supplierId: $lockedReceipt->shipment?->supplier_id,
                        remarks: "Verified receipt #{$lockedReceipt->id} (Accepted: {$accepted}, Shortage: {$item->shortage_quantity})"
                    );
                }
            }

            $lockedReceipt->update([
                'status' => 'approved',
                'verified_by' => $admin->id,
                'verified_at' => now(),
            ]);

            $lockedReceipt->shipment?->update(['status' => 'completed']);
            $lockedReceipt->shipment?->supplyRequest?->update(['status' => 'completed']);

            $this->auditLog->log($admin, 'stock_receipt_approved', 'inventory', StockReceipt::class, $lockedReceipt->id);

            return $lockedReceipt->fresh('items');
        });
    }
}
