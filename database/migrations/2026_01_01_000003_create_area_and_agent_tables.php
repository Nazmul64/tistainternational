<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('divisions', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('name_bn', 120)->nullable();
            $table->string('status', 32)->default('active')->index();
            $table->timestamps();
        });

        Schema::create('districts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('division_id')->constrained('divisions')->cascadeOnDelete();
            $table->string('name', 120);
            $table->string('name_bn', 120)->nullable();
            $table->string('status', 32)->default('active')->index();
            $table->timestamps();
        });

        Schema::create('upazilas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('district_id')->constrained('districts')->cascadeOnDelete();
            $table->string('name', 120);
            $table->string('name_bn', 120)->nullable();
            $table->string('status', 32)->default('active')->index();
            $table->timestamps();
        });

        Schema::create('areas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('upazila_id')->constrained('upazilas')->cascadeOnDelete();
            $table->string('name', 150);
            $table->string('name_bn', 150)->nullable();
            $table->string('area_code', 50)->nullable()->unique();
            $table->string('postal_code', 20)->nullable();
            $table->text('description')->nullable();
            $table->string('status', 32)->default('active')->index();
            $table->timestamps();
        });

        Schema::create('agents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('agent_code', 50)->unique();
            $table->string('phone', 25)->nullable();
            $table->string('address')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('nid_number', 50)->nullable();
            $table->string('status', 32)->default('active')->index();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->softDeletes();
            $table->timestamps();
        });

        // Enhance existing agent_points table with full ERP columns
        Schema::table('agent_points', function (Blueprint $table) {
            $table->foreignId('agent_id')->nullable()->after('user_id')->constrained('agents')->nullOnDelete();
            $table->foreignId('area_id')->nullable()->after('agent_id')->constrained('areas')->nullOnDelete();
            $table->string('point_code', 50)->nullable()->unique()->after('area_id');
            $table->string('email', 191)->nullable()->after('phone');
            $table->decimal('latitude', 10, 7)->nullable()->after('email');
            $table->decimal('longitude', 10, 7)->nullable()->after('latitude');
            $table->string('opening_time', 20)->nullable()->after('longitude');
            $table->string('closing_time', 20)->nullable()->after('opening_time');
            $table->string('status', 32)->default('active')->after('is_active')->index();
            $table->softDeletes();
        });

        Schema::create('agent_point_users', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agent_point_id')->constrained('agent_points')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->boolean('is_primary')->default(true);
            $table->timestamp('assigned_at')->nullable();
            $table->timestamps();
            $table->unique(['agent_point_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('agent_point_users');
        Schema::table('agent_points', function (Blueprint $table) {
            $table->dropForeign(['agent_id']);
            $table->dropForeign(['area_id']);
            $table->dropColumn([
                'agent_id', 'area_id', 'point_code', 'email',
                'latitude', 'longitude', 'opening_time', 'closing_time', 'status', 'deleted_at',
            ]);
        });
        Schema::dropIfExists('agents');
        Schema::dropIfExists('areas');
        Schema::dropIfExists('upazilas');
        Schema::dropIfExists('districts');
        Schema::dropIfExists('divisions');
    }
};
