<?php

namespace Tests\Feature;

use App\Models\AgentPoint;
use App\Models\AgentPointStock;
use App\Models\AuditLog;
use App\Models\EmiPlan;
use App\Models\FinancialLedger;
use App\Models\MemberMonthlyQuota;
use App\Models\Order;
use App\Models\OrderDelivery;
use App\Models\OverseasCase;
use App\Models\Payment;
use App\Models\ProductVariant;
use App\Models\ServiceCategory;
use App\Models\StockReceipt;
use App\Models\StockShipment;
use App\Models\StockSupplyRequest;
use App\Models\User;
use App\Models\WelfareCategory;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ErpApiWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_procurement_to_agent_point_verified_inventory_isolation(): void
    {
        (new DatabaseSeeder())->run();

        $admin = User::where('role', 'admin')->firstOrFail();
        $supplierUser = User::where('role', 'supplier')->firstOrFail();
        $agentUser2 = User::where('email', 'agent2@tistainternational.com')->firstOrFail();
        $agentPoint2 = $agentUser2->agentPoint;
        $variant = ProductVariant::where('sku', 'TISTA-RICE-25KG')->firstOrFail();

        // Agent Point 2 starts with 0 stock (isolated from Agent Point 1's 100 stock)
        $this->assertNull(
            AgentPointStock::where('agent_point_id', $agentPoint2->id)->where('product_variant_id', $variant->id)->first()
        );

        // 1. Supplier submits Bulk Supply Request (100 bags)
        Sanctum::actingAs($supplierUser);
        $srRes = $this->postJson('/api/v1/supplier/supply-requests', [
            'agent_point_id' => $agentPoint2->id,
            'items' => [[
                'product_variant_id' => $variant->id,
                'requested_quantity' => 100,
                'purchase_price' => 1450,
                'unit' => 'Bag',
            ]],
        ])->assertStatus(201);

        $sr = StockSupplyRequest::findOrFail($srRes->json('data.id'));

        // 2. Admin approves Supply Request -> Purchase Order
        Sanctum::actingAs($admin);
        $this->patchJson("/api/v1/admin/supply-requests/{$sr->id}/approve", [
            'agent_point_id' => $agentPoint2->id,
            'admin_note' => 'Approved PO for Uttara Agent Point',
        ])->assertStatus(200);

        // 3. Supplier dispatches Shipment with Delivery Challan
        Sanctum::actingAs($supplierUser);
        $shpRes = $this->postJson("/api/v1/supplier/supply-requests/{$sr->id}/shipments", [
            'challan_number' => 'CHL-2026-8881',
            'items' => [[
                'product_variant_id' => $variant->id,
                'dispatched_quantity' => 100,
                'batch_number' => 'B-2026-01',
                'expiry_date' => now()->addMonths(10)->toDateString(),
            ]],
        ])->assertStatus(201);

        $shipment = StockShipment::with('items')->findOrFail($shpRes->json('data.id'));

        // 4. Admin approves Dispatch -> Sent to Agent Point 2
        Sanctum::actingAs($admin);
        $this->patchJson("/api/v1/admin/shipments/{$shipment->id}/approve", [
            'agent_point_id' => $agentPoint2->id,
        ])->assertStatus(200);

        // 5. Agent 2 physically measures: 98 received, 3 damaged -> 95 accepted, 2 shortage
        Sanctum::actingAs($agentUser2);
        $recRes = $this->postJson("/api/v1/agent/shipments/{$shipment->id}/receipts", [
            'remarks' => '2 bags short, 3 bags torn',
            'items' => [[
                'shipment_item_id' => $shipment->items->first()->id,
                'received_quantity' => 98,
                'damaged_quantity' => 3,
                'rejected_quantity' => 0,
            ]],
        ])->assertStatus(201);

        $receipt = StockReceipt::findOrFail($recRes->json('data.id'));

        // CRITICAL BUSINESS RULE: Stock MUST NOT be available until Admin approves receipt!
        $this->assertNull(
            AgentPointStock::where('agent_point_id', $agentPoint2->id)->where('product_variant_id', $variant->id)->first()
        );

        // 6. Admin verifies and approves Receipt -> ONLY 95 accepted units added!
        Sanctum::actingAs($admin);
        $this->patchJson("/api/v1/admin/stock-receipts/{$receipt->id}/verify")->assertStatus(200);

        $ap2Stock = AgentPointStock::where('agent_point_id', $agentPoint2->id)
            ->where('product_variant_id', $variant->id)
            ->firstOrFail();

        $this->assertEquals(95.0, (float) $ap2Stock->available_quantity);
    }

    public function test_gold_member_order_advance_payment_pos_delivery_and_atomic_accounting(): void
    {
        (new DatabaseSeeder())->run();

        $admin = User::where('role', 'admin')->firstOrFail();
        $agentUser1 = User::where('email', 'agent1@tistainternational.com')->firstOrFail();
        $agentPoint1 = $agentUser1->agentPoint;
        $customer = User::where('customer_uid', 'TISTA001')->firstOrFail();
        $variant = ProductVariant::where('sku', 'TISTA-RICE-25KG')->firstOrFail();

        // 1. Gold Member orders 10 bags of Miniket Rice -> Gold Price 1500/bag = 15,000, 20% advance = 3,000
        Sanctum::actingAs($customer);
        $orderRes = $this->postJson('/api/v1/customer/orders', [
            'agent_point_id' => $agentPoint1->id,
            'items' => [[
                'product_variant_id' => $variant->id,
                'quantity' => 10,
            ]],
        ])->assertStatus(201);

        $order = Order::with('items')->findOrFail($orderRes->json('data.id'));
        $this->assertEquals(15000.0, (float) $order->total_amount);
        $this->assertEquals(3000.0, (float) $order->advance_amount);
        $this->assertEquals('pending_advance_payment', $order->status);

        // 2. Customer submits Advance Payment
        $payRes = $this->postJson("/api/v1/customer/orders/{$order->id}/payments", [
            'amount' => 3000,
            'payment_method' => 'bKash',
            'sender_number' => '01744444444',
            'transaction_id' => 'BKASH-UNIQUE-9901',
        ])->assertStatus(201);

        $payment = Payment::findOrFail($payRes->json('data.id'));

        // 3. Admin verifies Advance Payment -> Order confirmed + Financial Ledger entry
        Sanctum::actingAs($admin);
        $this->patchJson("/api/v1/admin/payments/{$payment->id}/verify", [
            'approve' => true,
        ])->assertStatus(200);

        $this->assertEquals('pending_agent_confirmation', $order->fresh()->status);

        // 4. Agent 1 searches order and delivers ACTUAL 8 bags (Final Bill = 8 * 1500 = 12,000; remaining = 9,000)
        Sanctum::actingAs($agentUser1);
        $this->getJson("/api/v1/agent/orders/search?q={$order->order_number}")
            ->assertStatus(200)
            ->assertJsonFragment(['order_number' => $order->order_number]);

        $delRes = $this->postJson("/api/v1/agent/orders/{$order->id}/deliveries", [
            'actual_collected_amount' => 9000,
            'customer_otp_verified' => true,
            'items' => [[
                'order_item_id' => $order->items->first()->id,
                'delivered_quantity' => 8,
            ]],
        ])->assertStatus(201);

        $delivery = OrderDelivery::findOrFail($delRes->json('data.id'));

        // 5. Admin approves Final Delivery -> Atomic Stock Deduction (100 - 8 = 92), Quota (50 - 8 = 42), Invoice & Ledger
        Sanctum::actingAs($admin);
        $this->patchJson("/api/v1/admin/deliveries/{$delivery->id}/approve")
            ->assertStatus(200)
            ->assertJsonPath('order.status', 'completed');

        $ap1Stock = AgentPointStock::where('agent_point_id', $agentPoint1->id)
            ->where('product_variant_id', $variant->id)
            ->firstOrFail();
        $this->assertEquals(92.0, (float) $ap1Stock->available_quantity);

        $quota = MemberMonthlyQuota::where('member_id', $customer->member->id)
            ->where('product_id', $variant->product_id)
            ->firstOrFail();
        $this->assertEquals(8.0, (float) $quota->used_quantity);
        $this->assertEquals(42.0, (float) $quota->remaining_quantity);

        $this->assertNotNull($order->fresh()->invoice);
        $this->assertGreaterThanOrEqual(2, FinancialLedger::count());
        $this->assertGreaterThan(0, AuditLog::count());
    }

    public function test_overseas_sponsorship_emi_and_social_welfare_disbursement(): void
    {
        (new DatabaseSeeder())->run();

        $admin = User::where('role', 'admin')->firstOrFail();
        $customer = User::where('customer_uid', 'TISTA001')->firstOrFail();
        $serviceCat = ServiceCategory::where('slug', 'work-permit')->firstOrFail();
        $welfareCat = WelfareCategory::firstOrFail();

        // 1. Customer applies for Overseas Work Permit & Social Welfare
        Sanctum::actingAs($customer);
        $ovrRes = $this->postJson('/api/v1/customer/overseas-applications', [
            'service_category_id' => $serviceCat->id,
            'destination_country' => 'Malaysia',
            'passport_number' => 'A01234567',
            'application_details' => 'Factory technician work permit',
        ])->assertStatus(201);

        $case = OverseasCase::findOrFail($ovrRes->json('overseas_case.id'));

        $wlfRes = $this->postJson('/api/v1/customer/welfare-applications', [
            'category_id' => $welfareCat->id,
            'application_title' => 'Medical Support Request',
            'application_details' => 'Hospitalization support for family member',
            'requested_amount' => 15000,
        ])->assertStatus(201);

        $welfareId = $wlfRes->json('data.id');

        // 2. Admin approves Sponsorship (120,000 BDT) & creates 12-month EMI Plan
        Sanctum::actingAs($admin);
        $emiRes = $this->postJson("/api/v1/admin/overseas-cases/{$case->id}/sponsorship-emi", [
            'total_sponsored_amount' => 120000,
            'total_installments' => 12,
            'interest_rate' => 0,
            'grace_period_months' => 1,
        ])->assertStatus(201);

        $plan = EmiPlan::with('installments')->findOrFail($emiRes->json('emi_plan.id'));
        $this->assertCount(12, $plan->installments);
        $this->assertEquals(10000.0, (float) $plan->installment_amount);

        // 3. Admin verifies 1st EMI installment payment
        $firstInst = $plan->installments->first();
        $this->postJson("/api/v1/admin/emi-installments/{$firstInst->id}/pay", [
            'amount' => 10000,
            'payment_method' => 'Bank Transfer',
        ])->assertStatus(201);

        $this->assertEquals('paid', $firstInst->fresh()->status);

        // 4. Admin verifies & disburses Social Welfare application
        $this->postJson("/api/v1/admin/welfare-applications/{$welfareId}/disburse", [
            'approved_amount' => 12000,
            'disbursement_method' => 'bKash',
        ])->assertStatus(201);

        // 5. Admin views Finance Summary & Audit Logs
        $this->getJson('/api/v1/admin/finance/summary')->assertStatus(200);
        $this->getJson('/api/v1/admin/audit-logs')->assertStatus(200);
    }
}
