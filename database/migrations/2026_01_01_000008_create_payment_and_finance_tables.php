<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_settings', function (Blueprint $table) {
            $table->id();
            $table->string('setting_name', 120);
            $table->string('scope_type', 40)->default('global')->index(); // global, category, product, membership_type
            $table->unsignedBigInteger('scope_id')->nullable();
            $table->decimal('advance_percentage', 5, 2)->default(20.00);
            $table->decimal('minimum_advance_amount', 18, 2)->default(0);
            $table->decimal('maximum_advance_amount', 18, 2)->nullable();
            $table->date('effective_from')->nullable();
            $table->string('status', 32)->default('active')->index();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->string('payment_number', 64)->unique();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('payment_type', 40)->default('advance'); // advance, remaining, full
            $table->decimal('amount', 18, 2);
            $table->string('payment_method', 50); // bKash, Nagad, Rocket, Bank Transfer, Cash
            $table->string('sender_number', 30)->nullable();
            $table->string('transaction_id', 120)->unique();
            $table->string('payment_proof')->nullable();
            $table->string('payment_status', 40)->default('pending_verification')->index(); // pending, submitted, pending_verification, verified, rejected, refunded
            $table->timestamp('submitted_at')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->string('rejection_reason')->nullable();
            $table->timestamps();
        });

        Schema::create('financial_accounts', function (Blueprint $table) {
            $table->id();
            $table->string('account_name', 150);
            $table->string('account_type', 50)->index(); // asset, liability, revenue, expense, cash, bank, mobile_banking
            $table->string('account_number', 80)->nullable()->unique();
            $table->decimal('opening_balance', 18, 2)->default(0);
            $table->decimal('current_balance', 18, 2)->default(0);
            $table->string('currency', 10)->default('BDT');
            $table->string('status', 32)->default('active');
            $table->timestamps();
        });

        Schema::create('financial_transactions', function (Blueprint $table) {
            $table->id();
            $table->string('transaction_number', 64)->unique();
            $table->foreignId('account_id')->constrained('financial_accounts')->cascadeOnDelete();
            $table->string('transaction_type', 60)->index(); // advance_payment, order_sale, supplier_payment, expense, refund, emi_payment, welfare_disbursement, reversal
            $table->string('reference_type', 100)->nullable();
            $table->unsignedBigInteger('reference_id')->nullable();
            $table->decimal('debit', 18, 2)->default(0);
            $table->decimal('credit', 18, 2)->default(0);
            $table->decimal('balance_after', 18, 2)->default(0);
            $table->string('currency', 10)->default('BDT');
            $table->decimal('exchange_rate', 12, 6)->default(1);
            $table->date('transaction_date');
            $table->text('description')->nullable();
            $table->boolean('is_reversal')->default(false);
            $table->foreignId('reversed_transaction_id')->nullable()->constrained('financial_transactions')->nullOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('financial_ledgers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaction_id')->constrained('financial_transactions')->cascadeOnDelete();
            $table->string('ledger_type', 60)->index();
            $table->string('debit_account', 120);
            $table->string('credit_account', 120);
            $table->decimal('amount', 18, 2);
            $table->string('description')->nullable();
            $table->timestamps();
        });

        Schema::create('expense_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('status', 32)->default('active');
            $table->timestamps();
        });

        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('expense_category_id')->constrained('expense_categories')->cascadeOnDelete();
            $table->foreignId('agent_point_id')->nullable()->constrained('agent_points')->nullOnDelete();
            $table->decimal('amount', 18, 2);
            $table->date('expense_date');
            $table->text('description')->nullable();
            $table->string('attachment')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('status', 32)->default('approved')->index();
            $table->timestamps();
        });

        Schema::create('refunds', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payment_id')->constrained('payments')->cascadeOnDelete();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->decimal('amount', 18, 2);
            $table->text('reason');
            $table->string('refund_status', 32)->default('pending')->index();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('refunded_at')->nullable();
            $table->timestamps();
        });

        Schema::create('supplier_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('supplier_id')->constrained('suppliers')->cascadeOnDelete();
            $table->foreignId('supply_request_id')->nullable()->constrained('stock_supply_requests')->nullOnDelete();
            $table->decimal('total_amount', 18, 2);
            $table->decimal('paid_amount', 18, 2)->default(0);
            $table->decimal('remaining_amount', 18, 2)->default(0);
            $table->string('payment_method', 50)->nullable();
            $table->string('transaction_reference', 120)->nullable();
            $table->date('payment_date')->nullable();
            $table->string('payment_status', 32)->default('unpaid')->index(); // unpaid, partially_paid, paid, overdue, on_hold
            $table->foreignId('paid_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('agent_settlements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agent_point_id')->constrained('agent_points')->cascadeOnDelete();
            $table->date('settlement_date');
            $table->decimal('total_sales', 18, 2)->default(0);
            $table->decimal('cash_collected', 18, 2)->default(0);
            $table->decimal('online_collected', 18, 2)->default(0);
            $table->decimal('deposited_amount', 18, 2)->default(0);
            $table->decimal('pending_amount', 18, 2)->default(0);
            $table->string('status', 32)->default('pending')->index();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('agent_settlements');
        Schema::dropIfExists('supplier_payments');
        Schema::dropIfExists('refunds');
        Schema::dropIfExists('expenses');
        Schema::dropIfExists('expense_categories');
        Schema::dropIfExists('financial_ledgers');
        Schema::dropIfExists('financial_transactions');
        Schema::dropIfExists('financial_accounts');
        Schema::dropIfExists('payments');
        Schema::dropIfExists('payment_settings');
    }
};
