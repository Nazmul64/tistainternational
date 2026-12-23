<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('slug', 120)->unique();
            $table->text('description')->nullable();
            $table->string('status', 32)->default('active');
            $table->timestamps();
        });

        Schema::create('service_applications', function (Blueprint $table) {
            $table->id();
            $table->string('application_number', 64)->unique();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('member_id')->constrained('members')->cascadeOnDelete();
            $table->foreignId('membership_card_id')->nullable()->constrained('membership_cards')->nullOnDelete();
            $table->foreignId('service_category_id')->constrained('service_categories')->cascadeOnDelete();
            $table->string('destination_country', 100);
            $table->string('passport_number', 64)->nullable();
            $table->text('application_details')->nullable();
            $table->string('status', 40)->default('submitted')->index();
            $table->foreignId('assigned_officer')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('applied_at')->nullable();
            $table->timestamps();
        });

        Schema::create('application_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained('service_applications')->cascadeOnDelete();
            $table->string('document_type', 64);
            $table->string('document_name', 150);
            $table->string('document_path');
            $table->string('verification_status', 32)->default('pending');
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('overseas_cases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained('service_applications')->cascadeOnDelete();
            $table->foreignId('member_id')->constrained('members')->cascadeOnDelete();
            $table->string('case_number', 64)->unique();
            $table->string('employer_name', 180)->nullable();
            $table->string('employer_country', 100)->nullable();
            $table->string('university_name', 180)->nullable();
            $table->string('course_name', 180)->nullable();
            $table->string('visa_type', 64)->nullable();
            $table->string('visa_status', 40)->default('processing');
            $table->date('expected_departure_date')->nullable();
            $table->date('actual_departure_date')->nullable();
            $table->date('joining_date')->nullable();
            $table->string('case_status', 40)->default('open')->index();
            $table->foreignId('assigned_officer')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('overseas_case_expenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('overseas_case_id')->constrained('overseas_cases')->cascadeOnDelete();
            $table->string('expense_type', 64);
            $table->text('expense_description')->nullable();
            $table->decimal('amount', 18, 2);
            $table->string('currency', 10)->default('BDT');
            $table->decimal('exchange_rate', 12, 6)->default(1);
            $table->decimal('amount_bdt', 18, 2);
            $table->date('expense_date');
            $table->string('receipt_document')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('sponsorships', function (Blueprint $table) {
            $table->id();
            $table->foreignId('overseas_case_id')->constrained('overseas_cases')->cascadeOnDelete();
            $table->foreignId('member_id')->constrained('members')->cascadeOnDelete();
            $table->string('sponsorship_number', 64)->unique();
            $table->decimal('total_sponsored_amount', 18, 2);
            $table->string('currency', 10)->default('BDT');
            $table->decimal('amount_bdt', 18, 2);
            $table->string('sponsorship_type', 50)->default('overseas_employment'); // overseas_employment, scholarship
            $table->string('approval_status', 32)->default('pending')->index(); // pending, approved, rejected
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
        });

        Schema::create('emi_plans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sponsorship_id')->constrained('sponsorships')->cascadeOnDelete();
            $table->foreignId('member_id')->constrained('members')->cascadeOnDelete();
            $table->decimal('principal_amount', 18, 2);
            $table->string('currency', 10)->default('BDT');
            $table->unsignedInteger('total_installments');
            $table->decimal('installment_amount', 18, 2);
            $table->string('interest_type', 32)->default('none'); // none, flat, reducing
            $table->decimal('interest_rate', 5, 2)->default(0);
            $table->decimal('total_payable', 18, 2);
            $table->unsignedInteger('grace_period_months')->default(0);
            $table->date('start_date');
            $table->date('end_date');
            $table->string('status', 32)->default('active')->index(); // active, closed, defaulted
            $table->timestamps();
        });

        Schema::create('emi_installments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('emi_plan_id')->constrained('emi_plans')->cascadeOnDelete();
            $table->unsignedInteger('installment_number');
            $table->date('due_date')->index();
            $table->decimal('principal_amount', 18, 2);
            $table->decimal('interest_amount', 18, 2)->default(0);
            $table->decimal('total_amount', 18, 2);
            $table->decimal('paid_amount', 18, 2)->default(0);
            $table->decimal('remaining_amount', 18, 2);
            $table->string('status', 32)->default('pending')->index(); // pending, partially_paid, paid, overdue
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });

        Schema::create('emi_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('emi_installment_id')->constrained('emi_installments')->cascadeOnDelete();
            $table->foreignId('member_id')->constrained('members')->cascadeOnDelete();
            $table->string('payment_number', 64)->unique();
            $table->decimal('amount', 18, 2);
            $table->string('payment_method', 50);
            $table->string('transaction_id', 120)->unique();
            $table->string('payment_proof')->nullable();
            $table->string('payment_status', 32)->default('pending_verification')->index();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
        });

        Schema::create('insurance_providers', function (Blueprint $table) {
            $table->id();
            $table->string('provider_name', 150);
            $table->string('contact_number', 30)->nullable();
            $table->string('email', 191)->nullable();
            $table->string('status', 32)->default('active');
            $table->timestamps();
        });

        Schema::create('insurance_policies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('member_id')->constrained('members')->cascadeOnDelete();
            $table->foreignId('overseas_case_id')->nullable()->constrained('overseas_cases')->nullOnDelete();
            $table->foreignId('insurance_provider_id')->constrained('insurance_providers')->cascadeOnDelete();
            $table->string('policy_number', 80)->unique();
            $table->decimal('coverage_amount', 18, 2);
            $table->string('currency', 10)->default('BDT');
            $table->date('start_date');
            $table->date('expiry_date')->index();
            $table->string('document_path')->nullable();
            $table->string('status', 32)->default('active')->index();
            $table->timestamps();
        });

        Schema::create('insurance_claims', function (Blueprint $table) {
            $table->id();
            $table->foreignId('insurance_policy_id')->constrained('insurance_policies')->cascadeOnDelete();
            $table->string('claim_number', 64)->unique();
            $table->decimal('claim_amount', 18, 2);
            $table->text('claim_reason');
            $table->string('document_path')->nullable();
            $table->string('claim_status', 32)->default('submitted')->index();
            $table->decimal('approved_amount', 18, 2)->default(0);
            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();
        });

        Schema::create('welfare_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->text('description')->nullable();
            $table->text('eligibility_rules')->nullable();
            $table->string('status', 32)->default('active');
            $table->timestamps();
        });

        Schema::create('welfare_applications', function (Blueprint $table) {
            $table->id();
            $table->string('application_number', 64)->unique();
            $table->foreignId('member_id')->constrained('members')->cascadeOnDelete();
            $table->foreignId('membership_card_id')->nullable()->constrained('membership_cards')->nullOnDelete();
            $table->foreignId('category_id')->constrained('welfare_categories')->cascadeOnDelete();
            $table->string('application_title', 200);
            $table->text('application_details');
            $table->decimal('requested_amount', 18, 2)->default(0);
            $table->string('application_status', 40)->default('submitted')->index(); // submitted, card_verification, field_verification, admin_review, approved, rejected, distributed
            $table->foreignId('assigned_officer')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();
        });

        Schema::create('welfare_verifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('welfare_application_id')->constrained('welfare_applications')->cascadeOnDelete();
            $table->foreignId('verified_by')->constrained('users')->cascadeOnDelete();
            $table->string('verification_type', 50)->default('field_verification');
            $table->string('verification_result', 32)->default('passed'); // passed, failed, needs_info
            $table->text('remarks')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
        });

        Schema::create('welfare_disbursements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('welfare_application_id')->constrained('welfare_applications')->cascadeOnDelete();
            $table->foreignId('member_id')->constrained('members')->cascadeOnDelete();
            $table->decimal('approved_amount', 18, 2);
            $table->decimal('disbursed_amount', 18, 2);
            $table->string('disbursement_method', 50);
            $table->string('transaction_reference', 120)->nullable();
            $table->foreignId('disbursed_by')->constrained('users')->cascadeOnDelete();
            $table->timestamp('disbursed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('welfare_disbursements');
        Schema::dropIfExists('welfare_verifications');
        Schema::dropIfExists('welfare_applications');
        Schema::dropIfExists('welfare_categories');
        Schema::dropIfExists('insurance_claims');
        Schema::dropIfExists('insurance_policies');
        Schema::dropIfExists('insurance_providers');
        Schema::dropIfExists('emi_payments');
        Schema::dropIfExists('emi_installments');
        Schema::dropIfExists('emi_plans');
        Schema::dropIfExists('sponsorships');
        Schema::dropIfExists('overseas_case_expenses');
        Schema::dropIfExists('overseas_cases');
        Schema::dropIfExists('application_documents');
        Schema::dropIfExists('service_applications');
        Schema::dropIfExists('service_categories');
    }
};
