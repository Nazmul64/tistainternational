<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('foods', function (Blueprint $table) {
            $table->foreignId('category_id')->nullable()->after('supplier_id')->constrained('product_categories')->nullOnDelete();
            $table->string('unit', 40)->default('KG')->after('stock_quantity');
            $table->date('supply_date')->nullable()->after('unit');
            $table->string('supply_day', 40)->nullable()->after('supply_date');
        });

        // Ensure extra food categories (Atta, Maida, Sugar & Salt, Ginger/Onion) exist
        $extraCats = [
            ['name' => 'Atta (Flour)', 'name_bn' => 'আটা', 'slug' => 'atta-flour'],
            ['name' => 'Maida', 'name_bn' => 'ময়দা', 'slug' => 'maida'],
            ['name' => 'Sugar & Salt', 'name_bn' => 'চিনি ও লবণ', 'slug' => 'sugar-salt'],
            ['name' => 'Ginger, Garlic & Raw Spices', 'name_bn' => 'আদা, রসুন ও কাঁচা মসলা', 'slug' => 'ginger-raw-spices'],
        ];

        foreach ($extraCats as $cat) {
            if (! DB::table('product_categories')->where('slug', $cat['slug'])->exists()) {
                DB::table('product_categories')->insert([
                    'name' => $cat['name'],
                    'name_bn' => $cat['name_bn'],
                    'slug' => $cat['slug'],
                    'status' => 'active',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('foods', function (Blueprint $table) {
            $table->dropForeign(['category_id']);
            $table->dropColumn(['category_id', 'unit', 'supply_date', 'supply_day']);
        });
    }
};
