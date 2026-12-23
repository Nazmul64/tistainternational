<?php

namespace App\Http\Controllers\Api\V1\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOrderRequest;
use App\Http\Requests\SubmitPaymentRequest;
use App\Http\Resources\OrderResource;
use App\Http\Resources\ProductResource;
use App\Models\AgentPoint;
use App\Models\Division;
use App\Models\Order;
use App\Models\OverseasCase;
use App\Models\Product;
use App\Models\ServiceApplication;
use App\Models\WelfareApplication;
use App\Services\OrderService;
use App\Services\PaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CustomerErpController extends Controller
{
    public function products(): JsonResponse
    {
        $products = Product::with(['category', 'variants'])
            ->whereIn('approval_status', ['approved', 'published'])
            ->where('status', 'active')
            ->get();

        return response()->json(['data' => ProductResource::collection($products)]);
    }

    public function areasAndAgentPoints(Request $request): JsonResponse
    {
        $divisions = Division::with('districts.upazilas.areas.agentPoints')->where('status', 'active')->get();
        $agentPoints = AgentPoint::where('is_active', true)
            ->when($request->filled('area_id'), fn ($q) => $q->where('area_id', $request->integer('area_id')))
            ->get();

        return response()->json(['divisions' => $divisions, 'agent_points' => $agentPoints]);
    }

    public function storeOrder(StoreOrderRequest $request, OrderService $orderService): JsonResponse
    {
        $order = $orderService->createOrder(
            customer: $request->user(),
            agentPointId: (int) $request->validated('agent_point_id'),
            items: $request->validated('items'),
            customerNote: $request->validated('customer_note')
        );

        return response()->json(['data' => new OrderResource($order)], 201);
    }

    public function submitPayment(SubmitPaymentRequest $request, Order $order, PaymentService $paymentService): JsonResponse
    {
        if ($order->customer_id !== $request->user()->id) {
            return response()->json(['message' => 'Forbidden: order does not belong to you.'], 403);
        }

        $payment = $paymentService->submitAdvancePayment($order, $request->user(), $request->validated());

        return response()->json(['data' => $payment], 201);
    }

    public function applyOverseas(Request $request): JsonResponse
    {
        $member = $request->user()->member;
        if (! $member) {
            return response()->json(['message' => 'Active membership profile required.'], 422);
        }

        $data = $request->validate([
            'service_category_id' => ['required', 'exists:service_categories,id'],
            'destination_country' => ['required', 'string', 'max:100'],
            'passport_number' => ['nullable', 'string', 'max:64'],
            'application_details' => ['nullable', 'string'],
        ]);

        $app = ServiceApplication::create([
            'application_number' => 'OVR-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5)),
            'user_id' => $request->user()->id,
            'member_id' => $member->id,
            'membership_card_id' => $member->activeCard?->id,
            'service_category_id' => $data['service_category_id'],
            'destination_country' => $data['destination_country'],
            'passport_number' => $data['passport_number'] ?? null,
            'application_details' => $data['application_details'] ?? null,
            'status' => 'submitted',
            'applied_at' => now(),
        ]);

        $case = OverseasCase::create([
            'application_id' => $app->id,
            'member_id' => $member->id,
            'case_number' => 'CASE-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5)),
            'employer_country' => $data['destination_country'],
            'case_status' => 'open',
        ]);

        return response()->json(['application' => $app, 'overseas_case' => $case], 201);
    }

    public function applyWelfare(Request $request): JsonResponse
    {
        $member = $request->user()->member;
        if (! $member) {
            return response()->json(['message' => 'Active membership profile required.'], 422);
        }

        $data = $request->validate([
            'category_id' => ['required', 'exists:welfare_categories,id'],
            'application_title' => ['required', 'string', 'max:200'],
            'application_details' => ['required', 'string'],
            'requested_amount' => ['nullable', 'numeric', 'min:0'],
        ]);

        $app = WelfareApplication::create([
            'application_number' => 'WLF-APP-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5)),
            'member_id' => $member->id,
            'membership_card_id' => $member->activeCard?->id,
            'category_id' => $data['category_id'],
            'application_title' => $data['application_title'],
            'application_details' => $data['application_details'],
            'requested_amount' => $data['requested_amount'] ?? 0,
            'application_status' => 'submitted',
            'submitted_at' => now(),
        ]);

        return response()->json(['data' => $app], 201);
    }

    public function emiDashboard(Request $request): JsonResponse
    {
        $member = $request->user()->member;
        if (! $member) {
            return response()->json(['emi_plans' => []]);
        }

        return response()->json([
            'emi_plans' => $member->emiPlans()->with('installments')->get(),
        ]);
    }
}
