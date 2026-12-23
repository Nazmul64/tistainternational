<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\OrderResource;
use App\Models\Area;
use App\Models\AuditLog;
use App\Models\EmiInstallment;
use App\Models\FinancialAccount;
use App\Models\FinancialTransaction;
use App\Models\OrderDelivery;
use App\Models\OverseasCase;
use App\Models\Payment;
use App\Models\PaymentSetting;
use App\Models\Product;
use App\Models\Sponsorship;
use App\Models\StockReceipt;
use App\Models\StockShipment;
use App\Models\StockSupplyRequest;
use App\Models\Supplier;
use App\Models\WelfareApplication;
use App\Services\AgentService;
use App\Services\AuditLogService;
use App\Services\DeliveryService;
use App\Services\EmiService;
use App\Services\PaymentService;
use App\Services\ProcurementService;
use App\Services\WelfareService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminErpController extends Controller
{
    public function createArea(Request $request): JsonResponse
    {
        $data = $request->validate([
            'upazila_id' => ['required', 'exists:upazilas,id'],
            'name' => ['required', 'string', 'max:150'],
            'name_bn' => ['nullable', 'string', 'max:150'],
            'area_code' => ['nullable', 'string', 'max:50', 'unique:areas,area_code'],
            'postal_code' => ['nullable', 'string', 'max:20'],
        ]);

        $area = Area::create($data + ['status' => 'active']);

        return response()->json(['data' => $area], 201);
    }

    public function createAgentAndPoint(Request $request, AgentService $agentService): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'point_name' => ['nullable', 'string', 'max:180'],
            'location' => ['required', 'string', 'max:255'],
            'area_id' => ['nullable', 'exists:areas,id'],
            'phone' => ['nullable', 'string', 'max:25'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
            'nid_number' => ['nullable', 'string', 'max:50'],
        ]);

        $result = $agentService->createAgentAndPoint($request->user(), $data);

        return response()->json(['data' => $result], 201);
    }

    public function approveSupplier(Request $request, Supplier $supplier, AuditLogService $audit): JsonResponse
    {
        $supplier->update([
            'approval_status' => 'approved',
            'approved_by' => $request->user()->id,
            'approved_at' => now(),
        ]);
        $audit->log($request->user(), 'supplier_approved', 'suppliers', Supplier::class, $supplier->id);

        return response()->json(['data' => $supplier]);
    }

    public function approveProduct(Request $request, Product $product, AuditLogService $audit): JsonResponse
    {
        $product->update([
            'approval_status' => 'published',
            'approved_by' => $request->user()->id,
            'approved_at' => now(),
        ]);
        $audit->log($request->user(), 'product_published', 'catalog', Product::class, $product->id);

        return response()->json(['data' => $product]);
    }

    public function approveSupplyRequest(Request $request, StockSupplyRequest $supplyRequest, ProcurementService $procurement): JsonResponse
    {
        $data = $request->validate([
            'agent_point_id' => ['required', 'exists:agent_points,id'],
            'admin_note' => ['nullable', 'string', 'max:500'],
        ]);

        $approved = $procurement->approveSupplyRequest($supplyRequest, $request->user(), (int) $data['agent_point_id'], $data['admin_note'] ?? null);

        return response()->json(['data' => $approved]);
    }

    public function approveShipment(Request $request, StockShipment $shipment, ProcurementService $procurement): JsonResponse
    {
        $agentPointId = $request->input('agent_point_id');
        $updated = $procurement->approveShipmentForAgentPoint($shipment, $request->user(), $agentPointId ? (int) $agentPointId : null);

        return response()->json(['data' => $updated]);
    }

    public function verifyStockReceipt(Request $request, StockReceipt $receipt, ProcurementService $procurement): JsonResponse
    {
        $verified = $procurement->verifyAndApproveReceipt($receipt, $request->user());

        return response()->json(['data' => $verified]);
    }

    public function updatePaymentSettings(Request $request): JsonResponse
    {
        $data = $request->validate([
            'setting_name' => ['required', 'string', 'max:120'],
            'scope_type' => ['required', 'in:global,category,product,membership_type'],
            'scope_id' => ['nullable', 'integer'],
            'advance_percentage' => ['required', 'numeric', 'min:0', 'max:100'],
            'minimum_advance_amount' => ['nullable', 'numeric', 'min:0'],
            'maximum_advance_amount' => ['nullable', 'numeric', 'min:0'],
        ]);

        $setting = PaymentSetting::create($data + [
            'effective_from' => now()->toDateString(),
            'status' => 'active',
            'updated_by' => $request->user()->id,
        ]);

        return response()->json(['data' => $setting], 201);
    }

    public function verifyPayment(Request $request, Payment $payment, PaymentService $paymentService): JsonResponse
    {
        $data = $request->validate([
            'approve' => ['required', 'boolean'],
            'rejection_reason' => ['nullable', 'string', 'max:255'],
        ]);

        $updated = $paymentService->verifyPayment($payment, $request->user(), (bool) $data['approve'], $data['rejection_reason'] ?? null);

        return response()->json(['data' => $updated]);
    }

    public function approveDelivery(Request $request, OrderDelivery $delivery, DeliveryService $deliveryService): JsonResponse
    {
        $approved = $deliveryService->approveFinalDelivery($delivery, $request->user());

        return response()->json([
            'data' => $approved,
            'order' => new OrderResource($approved->order->load(['items', 'invoice', 'agentPoint'])),
        ]);
    }

    public function approveSponsorshipAndCreateEmi(Request $request, OverseasCase $case, EmiService $emiService): JsonResponse
    {
        $data = $request->validate([
            'total_sponsored_amount' => ['required', 'numeric', 'gt:0'],
            'total_installments' => ['required', 'integer', 'min:1', 'max:120'],
            'interest_rate' => ['nullable', 'numeric', 'min:0', 'max:50'],
            'grace_period_months' => ['nullable', 'integer', 'min:0', 'max:24'],
        ]);

        $sponsorship = Sponsorship::create([
            'overseas_case_id' => $case->id,
            'member_id' => $case->member_id,
            'sponsorship_number' => 'SPN-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5)),
            'total_sponsored_amount' => $data['total_sponsored_amount'],
            'currency' => 'BDT',
            'amount_bdt' => $data['total_sponsored_amount'],
            'sponsorship_type' => 'overseas_employment',
            'approval_status' => 'approved',
            'approved_by' => $request->user()->id,
            'approved_at' => now(),
        ]);

        $plan = $emiService->createEmiPlan($sponsorship, $request->user(), $data);

        return response()->json(['sponsorship' => $sponsorship, 'emi_plan' => $plan], 201);
    }

    public function verifyEmiPayment(Request $request, EmiInstallment $installment, EmiService $emiService): JsonResponse
    {
        $data = $request->validate([
            'amount' => ['required', 'numeric', 'gt:0'],
            'payment_method' => ['nullable', 'string'],
            'transaction_id' => ['nullable', 'string'],
        ]);

        $payment = $emiService->recordAndVerifyEmiPayment($installment, $request->user(), $data);

        return response()->json(['data' => $payment], 201);
    }

    public function disburseWelfare(Request $request, WelfareApplication $application, WelfareService $welfareService): JsonResponse
    {
        $data = $request->validate([
            'approved_amount' => ['required', 'numeric', 'gt:0'],
            'disbursement_method' => ['nullable', 'string'],
        ]);

        $welfareService->verifyApplication($application, $request->user(), 'passed', 'Verified by Admin');
        $disbursement = $welfareService->approveAndDisburse(
            $application,
            $request->user(),
            (float) $data['approved_amount'],
            $data['disbursement_method'] ?? 'bKash'
        );

        return response()->json(['data' => $disbursement], 201);
    }

    public function financeSummary(): JsonResponse
    {
        return response()->json([
            'accounts' => FinancialAccount::all(),
            'total_credits' => (float) FinancialTransaction::sum('credit'),
            'total_debits' => (float) FinancialTransaction::sum('debit'),
            'recent_transactions' => FinancialTransaction::with('ledgers')->latest()->take(20)->get(),
        ]);
    }

    public function auditLogs(): JsonResponse
    {
        return response()->json([
            'data' => AuditLog::latest()->paginate(30),
        ]);
    }
}
