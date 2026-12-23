<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('membership_types', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('slug', 100)->unique();
            $table->text('description')->nullable();
            $table->string('status', 32)->default('active');
            $table->timestamps();
        });

        Schema::create('members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('member_code', 50)->unique();
            $table->date('date_of_birth')->nullable();
            $table->string('gender', 20)->nullable();
            $table->string('address')->nullable();
            $table->foreignId('area_id')->nullable()->constrained('areas')->nullOnDelete();
            $table->date('registration_date')->nullable();
            $table->string('status', 32)->default('active')->index();
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('membership_cards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('member_id')->nullable()->constrained('members')->nullOnDelete();
            $table->foreignId('membership_type_id')->constrained('membership_types')->cascadeOnDelete();
            $table->string('card_number', 32)->unique();
            $table->string('qr_token', 128)->unique();
            $table->string('barcode', 64)->unique();
            $table->date('issue_date')->nullable();
            $table->date('expiry_date')->nullable();
            $table->string('card_status', 32)->default('available')->index(); // available, active, suspended, blocked, expired
            $table->foreignId('issued_by')->nullable()->constrained('users')->nullOnDelete();
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('membership_benefits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('membership_type_id')->constrained('membership_types')->cascadeOnDelete();
            $table->string('benefit_name', 150);
            $table->text('benefit_description')->nullable();
            $table->string('benefit_type', 50)->default('general');
            $table->string('benefit_value', 100)->nullable();
            $table->string('status', 32)->default('active');
            $table->timestamps();
        });

        Schema::create('card_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('membership_card_id')->constrained('membership_cards')->cascadeOnDelete();
            $table->string('transaction_type', 64);
            $table->unsignedBigInteger('reference_id')->nullable();
            $table->string('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('card_transactions');
        Schema::dropIfExists('membership_benefits');
        Schema::dropIfExists('membership_cards');
        Schema::dropIfExists('members');
        Schema::dropIfExists('membership_types');
    }
};
