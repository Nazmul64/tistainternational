<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cards', function (Blueprint $table) {
            $table->decimal('price', 18, 2)->default(0)->after('card_type');
        });

        // Default card type prices in system_settings
        $defaults = [
            'card_price_golden' => '5000',
            'card_price_premium' => '2000',
            'card_price_property' => '10000',
            'card_price_share' => '5000',
            'card_price_sme' => '3000',
        ];

        foreach ($defaults as $key => $val) {
            if (! DB::table('system_settings')->where('setting_key', $key)->exists()) {
                DB::table('system_settings')->insert([
                    'setting_key' => $key,
                    'setting_value' => $val,
                    'setting_group' => 'card_prices',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        // Backfill existing cards' price based on card_type
        foreach (['golden' => 5000, 'premium' => 2000, 'property' => 10000, 'share' => 5000, 'sme' => 3000] as $type => $price) {
            DB::table('cards')->where('card_type', $type)->where('price', 0)->update(['price' => $price]);
        }
    }

    public function down(): void
    {
        Schema::table('cards', function (Blueprint $table) {
            $table->dropColumn('price');
        });
    }
};
