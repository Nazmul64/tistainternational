<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('carts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('agent_point_id')->nullable()->constrained('agent_points')->nullOnDelete();
            $table->string('status', 32)->default('active')->index();
            $table->timestamps();
        });

        Schema::create('cart_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cart_id')->constrained('carts')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->foreignId('product_variant_id')->constrained('product_variants')->cascadeOnDelete();
            $table->decimal('quantity', 18, 3);
            $table->decimal('unit_price', 18, 2);
            $table->decimal('subtotal', 18, 2);
            $table->timestamps();
        });

        // Enhance orders table with full ERP e-commerce & advance payment columns
        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('member_id')->nullable()->after('customer_id')->constrained('members')->nullOnDelete();
            $table->foreignId('membership_card_id')->nullable()->after('member_id')->constrained('membership_cards')->nullOnDelete();
            $table->foreignId('area_id')->nullable()->after('agent_point_id')->constrained('areas')->nullOnDelete();
            $table->decimal('subtotal', 18, 2)->default(0)->after('total_price');
            $table->decimal('discount_amount', 18, 2)->default(0)->after('subtotal');
            $table->decimal('total_amount', 18, 2)->default(0)->after('discount_amount');
            $table->decimal('advance_percentage', 5, 2)->default(0)->after('total_amount');
            $table->decimal('advance_amount', 18, 2)->default(0)->after('advance_percentage');
            $table->decimal('paid_advance', 18, 2)->default(0)->after('advance_amount');
            $table->decimal('remaining_amount', 18, 2)->default(0)->after('paid_advance');
            $table->string('payment_status', 40)->default('pending')->after('status')->index();
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->foreignId('product_variant_id')->constrained('product_variants')->cascadeOnDelete();
            $table->string('product_name', 200);
            $table->string('variant_name', 150);
            $table->decimal('quantity', 18, 3);
            $table->decimal('delivered_quantity', 18, 3)->default(0);
            $table->decimal('unit_price', 18, 2);
            $table->decimal('discount_amount', 18, 2)->default(0);
            $table->decimal('subtotal', 18, 2);
            $table->decimal('total', 18, 2);
            $table->timestamps();
        });

        Schema::create('order_status_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->string('old_status', 50)->nullable();
            $table->string('new_status', 50);
            $table->foreignId('changed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('remarks')->nullable();
            $table->timestamps();
        });

        Schema::create('order_deliveries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->foreignId('agent_point_id')->constrained('agent_points')->cascadeOnDelete();
            $table->foreignId('delivered_by')->constrained('users')->cascadeOnDelete();
            $table->date('delivery_date');
            $table->string('customer_verification_method', 50)->default('card_qr');
            $table->boolean('customer_otp_verified')->default(false);
            $table->decimal('final_bill_amount', 18, 2)->default(0);
            $table->decimal('actual_collected_amount', 18, 2)->default(0);
            $table->text('remarks')->nullable();
            $table->string('delivery_status', 40)->default('pending_admin_approval')->index(); // pending_admin_approval, approved, rejected
            $table->timestamp('submitted_for_approval_at')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
        });

        Schema::create('order_delivery_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('delivery_id')->constrained('order_deliveries')->cascadeOnDelete();
            $table->foreignId('order_item_id')->constrained('order_items')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->foreignId('product_variant_id')->constrained('product_variants')->cascadeOnDelete();
            $table->decimal('ordered_quantity', 18, 3);
            $table->decimal('delivered_quantity', 18, 3);
            $table->decimal('unit_price', 18, 2);
            $table->decimal('total_amount', 18, 2);
            $table->string('remarks')->nullable();
            $table->timestamps();
        });

        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_number', 64)->unique();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->foreignId('delivery_id')->nullable()->constrained('order_deliveries')->nullOnDelete();
            $table->foreignId('customer_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('agent_point_id')->constrained('agent_points')->cascadeOnDelete();
            $table->decimal('total_amount', 18, 2);
            $table->decimal('advance_paid', 18, 2)->default(0);
            $table->decimal('remaining_paid', 18, 2)->default(0);
            $table->string('qr_token', 128)->unique();
            $table->timestamp('issued_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoices');
        Schema::dropIfExists('order_delivery_items');
        Schema::dropIfExists('order_deliveries');
        Schema::dropIfExists('order_status_histories');
        Schema::dropIfExists('order_items');
        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['member_id']);
            $table->dropForeign(['membership_card_id']);
            $table->dropForeign(['area_id']);
            $table->dropColumn([
                'member_id', 'membership_card_id', 'area_id', 'subtotal',
                'discount_amount', 'total_amount', 'advance_percentage',
                'advance_amount', 'paid_advance', 'remaining_amount', 'payment_status',
            ]);
        });
        Schema::dropIfExists('cart_items');
        Schema::dropIfExists('carts');
    }
};
