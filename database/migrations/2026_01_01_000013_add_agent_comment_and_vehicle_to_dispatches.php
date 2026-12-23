<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('agent_food_dispatches', function (Blueprint $table) {
            $table->string('vehicle_info')->nullable()->after('quantity');
            $table->decimal('unit_price', 18, 2)->default(0)->after('vehicle_info');
            $table->decimal('total_amount', 18, 2)->default(0)->after('unit_price');
            $table->integer('received_quantity')->nullable()->after('total_amount');
            $table->text('agent_comment')->nullable()->after('note');
            $table->foreignId('received_by')->nullable()->after('agent_comment')->constrained('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('agent_food_dispatches', function (Blueprint $table) {
            $table->dropForeign(['received_by']);
            $table->dropColumn(['vehicle_info', 'unit_price', 'total_amount', 'received_quantity', 'agent_comment', 'received_by']);
        });
    }
};
