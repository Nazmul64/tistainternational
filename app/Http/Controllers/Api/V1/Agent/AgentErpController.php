<?php

namespace App\Http\Controllers\Api\V1\Agent;

use App\Http\Controllers\Controller;
use App\Http\Requests\SubmitDeliveryRequest;
use App\Http\Requests\SubmitReceiptRequest;
use App\Http\Resources\AgentPointStockResource;
use App\Http\Resources\OrderResource;
use App\Models\AgentPointStock;
use App\Models\Order;
use App\Models\StockShipment;
use App\Services\DeliveryService;
use App\Services\ProcurementService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AgentErpController extends Controller
{
    public function stocks(Request $request): JsonResponse
    {
        $agentPoint = $request->user()->agentPoint;
        if (! $agentPoint) {
            return response()->json(['message' => 'No assigned Agent Point.'], 404);
        }

        $stocks = AgentPointStock::with(['product', 'variant'])
            ->where('agent_point_id', $agentPoint->id)
            ->get();

        return response()->json([
            'agent_point' => $agentPoint->only(['id', 'name', 'location', 'point_code']),
            'data' => AgentPointStockResource::collection($stocks),
        ]);
    }

    public function submitReceipt(SubmitReceiptRequest $request, StockShipment $shipment, ProcurementService $procurement): JsonResponse
    {
        $agentPoint = $request->user()->agentPoint;
        if (! $agentPoint || $shipment->agent_point_id !== $agentPoint->id) {
            return response()->json(['message' => 'Forbidden: shipment is not assigned to your Agent Point.'], 403);
        }

        $receipt = $procurement->submitAgentReceipt($shipment, $request->user(), $request->validated());

        return response()->json(['data' => $receipt], 201);
    }

    public function searchOrders(Request $request): JsonResponse
    {
        $agentPoint = $request->user()->agentPoint;
        if (! $agentPoint) {
            return response()->json(['message' => 'No assigned Agent Point.'], 404);
        }

        $q = trim((string) $request->query('q', ''));
        $orders = Order::with(['customer', 'membershipCard.membershipType', 'items', 'payments'])
            ->where('agent_point_id', $agentPoint->id)
            ->when($q !== '', function ($query) use ($q) {
                $query->where('order_number', 'like', "%{$q}%")
                    ->orWhereHas('customer', fn ($c) => $c->where('phone', 'like', "%{$q}%")->orWhere('name', 'like', "%{$q}%"))
                    ->orWhereHas('membershipCard', fn ($c) => $c->where('card_number', 'like', "%{$q}%")->orWhere('qr_token', $q));
            })
            ->latest()
            ->get();

        return response()->json(['data' => OrderResource::collection($orders)]);
    }

    public function submitDelivery(SubmitDeliveryRequest $request, Order $order, DeliveryService $deliveryService): JsonResponse
    {
        $agentPoint = $request->user()->agentPoint;
        if (! $agentPoint || $order->agent_point_id !== $agentPoint->id) {
            return response()->json(['message' => 'Forbidden: order is not assigned to your Agent Point.'], 403);
        }

        $delivery = $deliveryService->submitAgentDelivery($order, $request->user(), $request->validated());

        return response()->json(['data' => $delivery], 201);
    }
}
