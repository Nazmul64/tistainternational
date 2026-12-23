<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('suppliers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('supplier_code', 50)->unique();
            $table->string('company_name', 180);
            $table->string('contact_person', 150);
            $table->string('phone', 25);
            $table->string('email', 191)->nullable();
            $table->string('business_address')->nullable();
            $table->string('trade_license_number', 100)->nullable();
            $table->string('trade_license_document')->nullable();
            $table->string('nid_document')->nullable();
            $table->string('tin_number', 64)->nullable();
            $table->string('bank_account')->nullable();
            $table->string('logo')->nullable();
            $table->string('approval_status', 32)->default('pending')->index(); // pending, approved, rejected, suspended
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('supplier_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('supplier_id')->constrained('suppliers')->cascadeOnDelete();
            $table->string('document_type', 64);
            $table->string('document_path');
            $table->string('verification_status', 32)->default('pending');
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
        });

        Schema::create('product_categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parent_id')->nullable()->constrained('product_categories')->nullOnDelete();
            $table->string('name', 150);
            $table->string('name_bn', 150)->nullable();
            $table->string('slug', 160)->unique();
            $table->string('image')->nullable();
            $table->string('status', 32)->default('active')->index();
            $table->timestamps();
        });

        Schema::create('units', function (Blueprint $table) {
            $table->id();
            $table->string('name', 64);
            $table->string('short_name', 20)->unique();
            $table->foreignId('base_unit_id')->nullable()->constrained('units')->nullOnDelete();
            $table->decimal('conversion_factor', 18, 6)->default(1);
            $table->string('status', 32)->default('active');
            $table->timestamps();
        });

        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('supplier_id')->nullable()->constrained('suppliers')->nullOnDelete();
            $table->foreignId('category_id')->constrained('product_categories')->cascadeOnDelete();
            $table->string('name', 200);
            $table->string('name_bn', 200)->nullable();
            $table->string('slug', 220)->unique();
            $table->string('sku', 80)->nullable()->unique();
            $table->text('description')->nullable();
            $table->string('brand_name', 120)->default('TISTA INTERNATIONAL');
            $table->string('image')->nullable();
            $table->string('approval_status', 32)->default('pending_approval')->index(); // draft, pending_approval, approved, published, rejected, inactive
            $table->string('rejection_reason')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->string('status', 32)->default('active')->index();
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('product_variants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->string('sku', 80)->unique();
            $table->string('variant_name', 150);
            $table->decimal('weight', 18, 3)->default(1);
            $table->string('weight_unit', 32)->default('KG');
            $table->decimal('purchase_price', 18, 2)->default(0);
            $table->decimal('regular_price', 18, 2)->default(0);
            $table->decimal('membership_price', 18, 2)->default(0);
            $table->decimal('gold_price', 18, 2)->default(0);
            $table->decimal('minimum_order_quantity', 18, 3)->default(1);
            $table->decimal('min_stock_alert', 18, 3)->default(10);
            $table->string('status', 32)->default('active')->index();
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('product_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->string('image_path');
            $table->boolean('is_primary')->default(false);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('member_monthly_quotas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('member_id')->constrained('members')->cascadeOnDelete();
            $table->foreignId('membership_card_id')->constrained('membership_cards')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->unsignedTinyInteger('quota_month');
            $table->unsignedSmallInteger('quota_year');
            $table->decimal('allowed_quantity', 18, 3)->default(0);
            $table->decimal('used_quantity', 18, 3)->default(0);
            $table->decimal('remaining_quantity', 18, 3)->default(0);
            $table->timestamps();
            $table->unique(['member_id', 'product_id', 'quota_month', 'quota_year'], 'member_product_month_year_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('member_monthly_quotas');
        Schema::dropIfExists('product_images');
        Schema::dropIfExists('product_variants');
        Schema::dropIfExists('products');
        Schema::dropIfExists('units');
        Schema::dropIfExists('product_categories');
        Schema::dropIfExists('supplier_documents');
        Schema::dropIfExists('suppliers');
    }
};
