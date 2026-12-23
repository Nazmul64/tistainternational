<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\MemberMonthlyQuota;
use App\Models\Order;
use App\Models\OrderDelivery;
use App\Models\OrderDeliveryItem;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class DeliveryService
{
    public function __construct(
        private InventoryService $inventoryService,
        private FinanceService $financeService,
        private AuditLogService $auditLog
    ) {}

    public function submitAgentDelivery(Order $order, User $agentUser, array $data): OrderDelivery
    {
        if (! in_array($order->status, ['pending_agent_confirmation', 'accepted', 'processing', 'ready_for_pickup'], true)) {
            throw new RuntimeException('Order must have verified advance payment before delivery handover.');
        }

        if ($order->delivery()->whereIn('delivery_status', ['pending_admin_approval', 'approved'])->exists()) {
            throw new RuntimeException('A delivery submission already exists for this order.');
        }

        return DB::transaction(function () use ($order, $agentUser, $data) {
            $delivery = OrderDelivery::create([
                'order_id' => $order->id,
                'agent_point_id' => $order->agent_point_id,
                'delivered_by' => $agentUser->id,
                'delivery_date' => now()->toDateString(),
                'customer_verification_method' => $data['customer_verification_method'] ?? 'card_qr',
                'customer_otp_verified' => (bool) ($data['customer_otp_verified'] ?? true),
                'actual_collected_amount' => (float) ($data['actual_collected_amount'] ?? 0),
                'remarks' => $data['remarks'] ?? null,
                'delivery_status' => 'pending_admin_approval',
                'submitted_for_approval_at' => now(),
            ]);

            $finalBill = 0;
            foreach ($data['items'] as $item) {
                $orderItem = OrderItem::where('order_id', $order->id)
                    ->whereKey($item['order_item_id'])
                    ->firstOrFail();

                $deliveredQty = (float) $item['delivered_quantity'];
                if ($deliveredQty <= 0) {
                    continue;
                }

                $lineTotal = round($deliveredQty * (float) $orderItem->unit_price, 2);
                $finalBill += $lineTotal;

                OrderDeliveryItem::create([
                    'delivery_id' => $delivery->id,
                    'order_item_id' => $orderItem->id,
                    'product_id' => $orderItem->product_id,
                    'product_variant_id' => $orderItem->product_variant_id,
                    'ordered_quantity' => $orderItem->quantity,
                    'delivered_quantity' => $deliveredQty,
                    'unit_price' => $orderItem->unit_price,
                    'total_amount' => $lineTotal,
                    'remarks' => $item['remarks'] ?? null,
                ]);
            }

            $delivery->update(['final_bill_amount' => $finalBill]);

            $oldStatus = $order->status;
            $order->update(['status' => 'pending_admin_approval']);

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'old_status' => $oldStatus,
                'new_status' => 'pending_admin_approval',
                'changed_by' => $agentUser->id,
                'remarks' => "Agent submitted physical handover (Final Bill: {$finalBill}).",
            ]);

            $this->auditLog->log($agentUser, 'delivery_submitted', 'pos', OrderDelivery::class, $delivery->id);

            return $delivery->load('items');
        });
    }

    public function approveFinalDelivery(OrderDelivery $delivery, User $admin): OrderDelivery
    {
        return DB::transaction(function () use ($delivery, $admin) {
            $lockedDelivery = OrderDelivery::whereKey($delivery->id)->lockForUpdate()->firstOrFail();

            // Prevent double approval & double stock deduction
            if ($lockedDelivery->delivery_status === 'approved') {
                throw new RuntimeException('Delivery has already been approved.');
            }

            $order = $lockedDelivery->order()->lockForUpdate()->firstOrFail();
            if ($order->status === 'completed') {
                throw new RuntimeException('Order has already been completed.');
            }

            foreach ($lockedDelivery->items as $item) {
                $deliveredQty = (float) $item->delivered_quantity;

                // Atomic stock deduction from Agent Point (FEFO)
                $this->inventoryService->deductStock(
                    agentPointId: $lockedDelivery->agent_point_id,
                    productVariantId: $item->product_variant_id,
                    quantity: $deliveredQty,
                    movementType: 'customer_delivery',
                    referenceType: OrderDelivery::class,
                    referenceId: $lockedDelivery->id,
                    actor: $admin,
                    remarks: "Order {$order->order_number} final approved delivery"
                );

                $item->orderItem->update(['delivered_quantity' => $deliveredQty]);

                // Update member monthly quota if applicable
                if ($order->member_id && $order->membership_card_id) {
                    $quota = MemberMonthlyQuota::where('member_id', $order->member_id)
                        ->where('product_id', $item->product_id)
                        ->where('quota_month', now()->month)
                        ->where('quota_year', now()->year)
                        ->lockForUpdate()
                        ->first();
                    if ($quota) {
                        $quota->used_quantity = (float) $quota->used_quantity + $deliveredQty;
                        $quota->remaining_quantity = max(0, (float) $quota->allowed_quantity - (float) $quota->used_quantity);
                        $quota->save();
                    }
                }
            }

            $lockedDelivery->update([
                'delivery_status' => 'approved',
                'approved_by' => $admin->id,
                'approved_at' => now(),
            ]);

            $oldStatus = $order->status;
            $order->update([
                'total_amount' => $lockedDelivery->final_bill_amount,
                'remaining_amount' => max(0, (float) $lockedDelivery->final_bill_amount - (float) $order->paid_advance - (float) $lockedDelivery->actual_collected_amount),
                'status' => 'completed',
                'payment_status' => 'paid',
            ]);

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'old_status' => $oldStatus,
                'new_status' => 'completed',
                'changed_by' => $admin->id,
                'remarks' => 'Admin approved final delivery, deducted stock, and generated invoice.',
            ]);

            // Post remaining collection to financial ledger
            if ((float) $lockedDelivery->actual_collected_amount > 0) {
                $account = $this->financeService->getDefaultAccount();
                $this->financeService->postTransaction(
                    accountId: $account->id,
                    transactionType: 'order_sale',
                    debit: 0,
                    credit: (float) $lockedDelivery->actual_collected_amount,
                    debitAccountName: $account->account_name,
                    creditAccountName: 'Sales Revenue',
                    referenceType: OrderDelivery::class,
                    referenceId: $lockedDelivery->id,
                    description: "Final delivery collection for order {$order->order_number}",
                    actor: $admin
                );
            }

            // Generate Customer Invoice
            Invoice::create([
                'invoice_number' => 'INV-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5)),
                'order_id' => $order->id,
                'delivery_id' => $lockedDelivery->id,
                'customer_id' => $order->customer_id,
                'agent_point_id' => $lockedDelivery->agent_point_id,
                'total_amount' => $lockedDelivery->final_bill_amount,
                'advance_paid' => $order->paid_advance,
                'remaining_paid' => $lockedDelivery->actual_collected_amount,
                'qr_token' => hash('sha256', $order->order_number . '|' . Str::random(24)),
                'issued_at' => now(),
            ]);

            $this->auditLog->log($admin, 'delivery_approved_completed', 'pos', OrderDelivery::class, $lockedDelivery->id);

            return $lockedDelivery->fresh(['items', 'order.invoice']);
        });
    }
}
