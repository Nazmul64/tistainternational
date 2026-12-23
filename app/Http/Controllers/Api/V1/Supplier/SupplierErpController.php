<?php

namespace App\Http\Controllers\Api\V1\Supplier;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSupplyRequest;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\StockSupplyRequest;
use App\Services\ProcurementService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SupplierErpController extends Controller
{
    public function submitProduct(Request $request): JsonResponse
    {
        $supplier = $request->user()->supplier;
        if (! $supplier || $supplier->approval_status !== 'approved') {
            return response()->json(['message' => 'Supplier account must be approved by Admin first.'], 403);
        }

        $data = $request->validate([
            'category_id' => ['required', 'exists:product_categories,id'],
            'name' => ['required', 'string', 'max:200'],
            'name_bn' => ['nullable', 'string', 'max:200'],
            'description' => ['nullable', 'string'],
            'variant_name' => ['required', 'string', 'max:150'],
            'weight' => ['required', 'numeric', 'gt:0'],
            'weight_unit' => ['required', 'string', 'max:32'],
            'purchase_price' => ['required', 'numeric', 'gt:0'],
            'regular_price' => ['required', 'numeric', 'gt:0'],
            'membership_price' => ['required', 'numeric', 'gt:0'],
            'gold_price' => ['required', 'numeric', 'gt:0'],
        ]);

        $product = Product::create([
            'supplier_id' => $supplier->id,
            'category_id' => $data['category_id'],
            'name' => $data['name'],
            'name_bn' => $data['name_bn'] ?? null,
            'slug' => Str::slug($data['name']) . '-' . strtolower(Str::random(5)),
            'sku' => 'SKU-' . strtoupper(Str::random(7)),
            'description' => $data['description'] ?? null,
            'approval_status' => 'pending_approval',
            'status' => 'active',
        ]);

        $variant = ProductVariant::create([
            'product_id' => $product->id,
            'sku' => $product->sku . '-V1',
            'variant_name' => $data['variant_name'],
            'weight' => $data['weight'],
            'weight_unit' => $data['weight_unit'],
            'purchase_price' => $data['purchase_price'],
            'regular_price' => $data['regular_price'],
            'membership_price' => $data['membership_price'],
            'gold_price' => $data['gold_price'],
            'status' => 'active',
        ]);

        return response()->json(['data' => $product->load('variants')], 201);
    }

    public function storeSupplyRequest(StoreSupplyRequest $request, ProcurementService $procurement): JsonResponse
    {
        $supplier = $request->user()->supplier;
        if (! $supplier) {
            return response()->json(['message' => 'Supplier profile not found.'], 404);
        }

        $supplyRequest = $procurement->createSupplyRequest($supplier, $request->user(), $request->validated());

        return response()->json(['data' => $supplyRequest], 201);
    }

    public function dispatchShipment(Request $request, StockSupplyRequest $supplyRequest, ProcurementService $procurement): JsonResponse
    {
        $supplier = $request->user()->supplier;
        if (! $supplier || $supplyRequest->supplier_id !== $supplier->id) {
            return response()->json(['message' => 'Forbidden: supply request does not belong to this supplier.'], 403);
        }

        $data = $request->validate([
            'challan_number' => ['nullable', 'string', 'max:64'],
            'vehicle_number' => ['nullable', 'string', 'max:64'],
            'driver_info' => ['nullable', 'string', 'max:255'],
            'delivery_note' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_variant_id' => ['required', 'exists:product_variants,id'],
            'items.*.dispatched_quantity' => ['required', 'numeric', 'gt:0'],
            'items.*.unit' => ['nullable', 'string', 'max:32'],
            'items.*.batch_number' => ['nullable', 'string', 'max:64'],
            'items.*.expiry_date' => ['nullable', 'date'],
        ]);

        $shipment = $procurement->dispatchShipment($supplyRequest, $request->user(), $data);

        return response()->json(['data' => $shipment], 201);
    }
}
