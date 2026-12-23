<?php

namespace App\Services;

use App\Models\AgentPoint;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\PaymentSetting;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class OrderService
{
    public function __construct(
        private InventoryService $inventoryService,
        private AuditLogService $auditLog
    ) {}

    public function resolveAdvancePercentage(?int $membershipTypeId = null): float
    {
        if ($membershipTypeId) {
            $cardRule = PaymentSetting::where('status', 'active')
                ->where('scope_type', 'membership_type')
                ->where('scope_id', $membershipTypeId)
                ->latest('id')
                ->first();
            if ($cardRule) {
                return (float) $cardRule->advance_percentage;
            }
        }

        $globalRule = PaymentSetting::where('status', 'active')
            ->where('scope_type', 'global')
            ->latest('id')
            ->first();

        return $globalRule ? (float) $globalRule->advance_percentage : 20.0;
    }

    public function createOrder(User $customer, int $agentPointId, array $items, ?string $customerNote = null): Order
    {
        $agentPoint = AgentPoint::where('id', $agentPointId)
            ->where('is_active', true)
            ->firstOrFail();

        $member = $customer->member()->with('activeCard.membershipType')->first();
        $activeCard = $member?->activeCard;
        $cardSlug = $activeCard?->membershipType?->slug;

        return DB::transaction(function () use ($customer, $agentPoint, $member, $activeCard, $cardSlug, $items, $customerNote) {
            $subtotal = 0;
            $regularTotal = 0;
            $preparedItems = [];

            foreach ($items as $row) {
                $variant = ProductVariant::with('product')->findOrFail($row['product_variant_id']);
                $qty = (float) $row['quantity'];

                if ($variant->product->approval_status !== 'published' && $variant->product->approval_status !== 'approved') {
                    throw new RuntimeException("Product [{$variant->product->name}] is not published.");
                }

                // Enforce strict Agent Point stock availability
                $available = $this->inventoryService->getAvailableStock($agentPoint->id, $variant->id);
                if ($available < $qty) {
                    throw new RuntimeException("Insufficient stock at Agent Point [{$agentPoint->name}] for [{$variant->product->name} - {$variant->variant_name}]. Available: {$available}");
                }

                $unitPrice = $variant->priceForCardSlug($cardSlug);
                $regPrice = (float) $variant->regular_price;
                $lineTotal = round($unitPrice * $qty, 2);
                $lineDiscount = round(max(0, ($regPrice - $unitPrice) * $qty), 2);

                $subtotal += $lineTotal;
                $regularTotal += round($regPrice * $qty, 2);

                $preparedItems[] = [
                    'product_id' => $variant->product_id,
                    'product_variant_id' => $variant->id,
                    'product_name' => $variant->product->name,
                    'variant_name' => $variant->variant_name,
                    'quantity' => $qty,
                    'unit_price' => $unitPrice,
                    'discount_amount' => $lineDiscount,
                    'subtotal' => round($regPrice * $qty, 2),
                    'total' => $lineTotal,
                ];
            }

            $discountTotal = round(max(0, $regularTotal - $subtotal), 2);
            $advancePct = $this->resolveAdvancePercentage($activeCard?->membership_type_id);
            $advanceAmount = round($subtotal * ($advancePct / 100), 2);
            $remainingAmount = round($subtotal - $advanceAmount, 2);

            $order = Order::create([
                'order_number' => 'TISTA-ORD-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5)),
                'customer_id' => $customer->id,
                'member_id' => $member?->id,
                'membership_card_id' => $activeCard?->id,
                'agent_point_id' => $agentPoint->id,
                'area_id' => $agentPoint->area_id,
                'quantity' => (int) ceil(collect($preparedItems)->sum('quantity')),
                'unit_price' => $subtotal,
                'total_price' => $subtotal,
                'subtotal' => $regularTotal,
                'discount_amount' => $discountTotal,
                'total_amount' => $subtotal,
                'advance_percentage' => $advancePct,
                'advance_amount' => $advanceAmount,
                'paid_advance' => 0,
                'remaining_amount' => $remainingAmount,
                'status' => 'pending_advance_payment',
                'payment_status' => 'pending',
                'customer_note' => $customerNote,
            ]);

            foreach ($preparedItems as $itemData) {
                OrderItem::create(array_merge($itemData, ['order_id' => $order->id]));
            }

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'old_status' => null,
                'new_status' => 'pending_advance_payment',
                'changed_by' => $customer->id,
                'remarks' => 'Order created awaiting advance payment.',
            ]);

            $this->auditLog->log($customer, 'order_created', 'ecommerce', Order::class, $order->id);

            return $order->load(['items', 'agentPoint']);
        });
    }
}
