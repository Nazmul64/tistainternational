<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_supply_requests', function (Blueprint $table) {
            $table->id();
            $table->string('request_number', 64)->unique();
            $table->foreignId('supplier_id')->constrained('suppliers')->cascadeOnDelete();
            $table->foreignId('agent_point_id')->nullable()->constrained('agent_points')->nullOnDelete();
            $table->foreignId('requested_by')->constrained('users')->cascadeOnDelete();
            $table->date('request_date');
            $table->date('expected_delivery_date')->nullable();
            $table->decimal('total_amount', 18, 2)->default(0);
            $table->string('status', 40)->default('pending_admin_approval')->index();
            $table->text('delivery_note')->nullable();
            $table->text('admin_note')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
        });

        Schema::create('stock_supply_request_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('supply_request_id')->constrained('stock_supply_requests')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->foreignId('product_variant_id')->constrained('product_variants')->cascadeOnDelete();
            $table->decimal('requested_quantity', 18, 3);
            $table->decimal('approved_quantity', 18, 3)->default(0);
            $table->string('unit', 32)->default('KG');
            $table->decimal('purchase_price', 18, 2);
            $table->decimal('total_amount', 18, 2);
            $table->timestamps();
        });

        Schema::create('stock_shipments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('supply_request_id')->constrained('stock_supply_requests')->cascadeOnDelete();
            $table->string('shipment_number', 64)->unique();
            $table->string('challan_number', 64)->unique();
            $table->foreignId('supplier_id')->constrained('suppliers')->cascadeOnDelete();
            $table->foreignId('agent_point_id')->nullable()->constrained('agent_points')->nullOnDelete();
            $table->date('dispatch_date');
            $table->date('expected_arrival_date')->nullable();
            $table->text('delivery_note')->nullable();
            $table->string('transport_reference')->nullable();
            $table->string('vehicle_number', 64)->nullable();
            $table->string('driver_info')->nullable();
            $table->string('challan_document')->nullable();
            $table->foreignId('dispatched_by')->constrained('users')->cascadeOnDelete();
            $table->string('status', 40)->default('dispatched')->index(); // dispatched, sent_to_agent_point, partially_received, received, disputed, completed
            $table->foreignId('admin_approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('admin_approved_at')->nullable();
            $table->timestamps();
        });

        Schema::create('stock_shipment_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shipment_id')->constrained('stock_shipments')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->foreignId('product_variant_id')->constrained('product_variants')->cascadeOnDelete();
            $table->decimal('dispatched_quantity', 18, 3);
            $table->string('unit', 32)->default('KG');
            $table->string('batch_number', 64)->nullable();
            $table->date('expiry_date')->nullable();
            $table->timestamps();
        });

        Schema::create('stock_receipts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shipment_id')->constrained('stock_shipments')->cascadeOnDelete();
            $table->foreignId('agent_point_id')->constrained('agent_points')->cascadeOnDelete();
            $table->foreignId('received_by')->constrained('users')->cascadeOnDelete();
            $table->date('received_date');
            $table->integer('total_items')->default(0);
            $table->text('remarks')->nullable();
            $table->json('proof_images')->nullable();
            $table->string('status', 40)->default('pending_admin_approval')->index(); // receiving_submitted, pending_admin_approval, approved, rejected, disputed
            $table->timestamp('submitted_at')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
        });

        Schema::create('stock_receipt_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('receipt_id')->constrained('stock_receipts')->cascadeOnDelete();
            $table->foreignId('shipment_item_id')->constrained('stock_shipment_items')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->foreignId('product_variant_id')->constrained('product_variants')->cascadeOnDelete();
            $table->decimal('dispatched_quantity', 18, 3);
            $table->decimal('received_quantity', 18, 3);
            $table->decimal('damaged_quantity', 18, 3)->default(0);
            $table->decimal('rejected_quantity', 18, 3)->default(0);
            $table->decimal('shortage_quantity', 18, 3)->default(0);
            $table->decimal('accepted_quantity', 18, 3);
            $table->string('remarks')->nullable();
            $table->timestamps();
        });

        Schema::create('agent_point_stocks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agent_point_id')->constrained('agent_points')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->foreignId('product_variant_id')->constrained('product_variants')->cascadeOnDelete();
            $table->decimal('quantity', 18, 3)->default(0);
            $table->decimal('reserved_quantity', 18, 3)->default(0);
            $table->decimal('available_quantity', 18, 3)->default(0);
            $table->timestamps();
            $table->unique(['agent_point_id', 'product_variant_id'], 'ap_stock_point_variant_unique');
        });

        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agent_point_id')->constrained('agent_points')->cascadeOnDelete();
            $table->foreignId('product_variant_id')->constrained('product_variants')->cascadeOnDelete();
            $table->string('movement_type', 40)->index(); // supplier_receipt, customer_delivery, customer_return, stock_adjustment, damaged_stock, stock_transfer_in, stock_transfer_out
            $table->string('reference_type', 100)->nullable();
            $table->unsignedBigInteger('reference_id')->nullable();
            $table->decimal('quantity_in', 18, 3)->default(0);
            $table->decimal('quantity_out', 18, 3)->default(0);
            $table->decimal('balance_after', 18, 3)->default(0);
            $table->string('remarks')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index(['agent_point_id', 'product_variant_id']);
        });

        Schema::create('stock_batches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agent_point_id')->constrained('agent_points')->cascadeOnDelete();
            $table->foreignId('product_variant_id')->constrained('product_variants')->cascadeOnDelete();
            $table->string('batch_number', 64)->index();
            $table->decimal('received_quantity', 18, 3);
            $table->decimal('available_quantity', 18, 3);
            $table->decimal('purchase_price', 18, 2)->default(0);
            $table->date('manufacturing_date')->nullable();
            $table->date('expiry_date')->nullable()->index();
            $table->foreignId('supplier_id')->nullable()->constrained('suppliers')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('stock_transfers', function (Blueprint $table) {
            $table->id();
            $table->string('transfer_number', 64)->unique();
            $table->foreignId('from_agent_point_id')->constrained('agent_points')->cascadeOnDelete();
            $table->foreignId('to_agent_point_id')->constrained('agent_points')->cascadeOnDelete();
            $table->string('status', 40)->default('transfer_requested')->index();
            $table->foreignId('requested_by')->constrained('users')->cascadeOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('received_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('remarks')->nullable();
            $table->timestamps();
        });

        Schema::create('stock_transfer_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('stock_transfer_id')->constrained('stock_transfers')->cascadeOnDelete();
            $table->foreignId('product_variant_id')->constrained('product_variants')->cascadeOnDelete();
            $table->decimal('quantity', 18, 3);
            $table->decimal('received_quantity', 18, 3)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_transfer_items');
        Schema::dropIfExists('stock_transfers');
        Schema::dropIfExists('stock_batches');
        Schema::dropIfExists('stock_movements');
        Schema::dropIfExists('agent_point_stocks');
        Schema::dropIfExists('stock_receipt_items');
        Schema::dropIfExists('stock_receipts');
        Schema::dropIfExists('stock_shipment_items');
        Schema::dropIfExists('stock_shipments');
        Schema::dropIfExists('stock_supply_request_items');
        Schema::dropIfExists('stock_supply_requests');
    }
};
