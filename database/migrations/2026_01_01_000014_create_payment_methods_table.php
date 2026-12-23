<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_methods', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('account_number', 50);
            $table->string('account_type', 40)->default('Personal'); // Personal, Merchant, Agent, Bank
            $table->string('instruction')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        DB::table('payment_methods')->insert([
            [
                'name' => 'bKash',
                'account_number' => '01711-000000',
                'account_type' => 'Personal',
                'instruction' => 'এই বিকাশ নাম্বারে Send Money করে আপনার নাম্বার ও ট্রানজ্যাকশন আইডি দিন।',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Nagad',
                'account_number' => '01811-000000',
                'account_type' => 'Personal',
                'instruction' => 'এই নগদ নাম্বারে Send Money করে আপনার নাম্বার ও ট্রানজ্যাকশন আইডি দিন।',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_methods');
    }
};
