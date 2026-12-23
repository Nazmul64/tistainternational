<?php

namespace Database\Seeders;

use App\Models\Agent;
use App\Models\AgentFoodDispatch;
use App\Models\AgentPoint;
use App\Models\AgentPointStock;
use App\Models\Area;
use App\Models\Card;
use App\Models\District;
use App\Models\Division;
use App\Models\ExpenseCategory;
use App\Models\FinancialAccount;
use App\Models\Food;
use App\Models\InsuranceProvider;
use App\Models\Member;
use App\Models\MemberMonthlyQuota;
use App\Models\MembershipBenefit;
use App\Models\MembershipCard;
use App\Models\MembershipType;
use App\Models\Order;
use App\Models\Package;
use App\Models\PaymentSetting;
use App\Models\Permission;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductVariant;
use App\Models\Role;
use App\Models\ServiceCategory;
use App\Models\Slider;
use App\Models\StockBatch;
use App\Models\StockMovement;
use App\Models\Supplier;
use App\Models\SystemSetting;
use App\Models\Unit;
use App\Models\Upazila;
use App\Models\User;
use App\Models\WelfareCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ============================================================
        // MODULE 01: RBAC (Roles & Permissions)
        // ============================================================
        $roleMap = [];
        foreach ([
            ['Super Admin', 'super_admin', 'Full system control'],
            ['Admin', 'admin', 'Central ERP administrator'],
            ['Finance Officer', 'finance_officer', 'Payment verification, ledgers & EMI'],
            ['Case Officer', 'case_officer', 'Overseas, scholarship & welfare verification'],
            ['Supplier', 'supplier', 'Product & bulk supply partner'],
            ['Agent', 'agent', 'Area Agent Point operator'],
            ['Customer', 'customer', 'Member & E-Commerce buyer'],
        ] as [$name, $slug, $desc]) {
            $roleMap[$slug] = Role::create(['name' => $name, 'slug' => $slug, 'description' => $desc]);
        }

        $permissions = [
            ['Manage Areas & Agents', 'areas.manage', 'area_agent'],
            ['Approve Suppliers', 'suppliers.approve', 'supplier'],
            ['Approve Products', 'products.approve', 'catalog'],
            ['Approve Supply Requests', 'procurement.approve', 'procurement'],
            ['Verify Stock Receipts', 'inventory.verify', 'inventory'],
            ['Verify Payments', 'payments.verify', 'finance'],
            ['Approve Final Delivery', 'delivery.approve', 'pos'],
            ['Manage Overseas & EMI', 'overseas.manage', 'overseas'],
            ['Manage Welfare', 'welfare.manage', 'welfare'],
            ['View Audit Logs', 'audit.view', 'system'],
        ];
        foreach ($permissions as [$pName, $pSlug, $module]) {
            $perm = Permission::create(['name' => $pName, 'slug' => $pSlug, 'module' => $module]);
            $roleMap['super_admin']->permissions()->attach($perm->id);
            $roleMap['admin']->permissions()->attach($perm->id);
        }

        // 1. Admin User (keeping user's credentials)
        $admin = User::create([
            'name' => 'Tista Super Admin',
            'email' => 'admin@gmail.com',
            'phone' => '01700000000',
            'role' => 'admin',
            'status' => 'active',
            'password' => 'admin@gmail.com',
        ]);
        $admin->roles()->attach([$roleMap['super_admin']->id, $roleMap['admin']->id]);

        // ============================================================
        // MODULE 02: Divisions, Districts, Upazilas, Areas, Agents & Agent Points
        // ============================================================
        $dhakaDiv = Division::create(['name' => 'Dhaka', 'name_bn' => 'ঢাকা', 'status' => 'active']);
        $dhakaDist = District::create(['division_id' => $dhakaDiv->id, 'name' => 'Dhaka', 'name_bn' => 'ঢাকা', 'status' => 'active']);
        $dhanmondiUpz = Upazila::create(['district_id' => $dhakaDist->id, 'name' => 'Dhanmondi', 'name_bn' => 'ধানমন্ডি', 'status' => 'active']);
        $uttaraUpz = Upazila::create(['district_id' => $dhakaDist->id, 'name' => 'Uttara', 'name_bn' => 'উত্তরা', 'status' => 'active']);

        $dhanmondiArea = Area::create([
            'upazila_id' => $dhanmondiUpz->id,
            'name' => 'Dhanmondi 27',
            'name_bn' => 'ধানমন্ডি ২৭',
            'area_code' => 'DHK-DHN-01',
            'postal_code' => '1209',
            'status' => 'active',
        ]);
        $uttaraArea = Area::create([
            'upazila_id' => $uttaraUpz->id,
            'name' => 'Uttara Sector 7',
            'name_bn' => 'উত্তরা সেক্টর ৭',
            'area_code' => 'DHK-UTR-07',
            'postal_code' => '1230',
            'status' => 'active',
        ]);

        $agentUser1 = User::create([
            'name' => 'ধানমন্ডি এজেন্ট পয়েন্ট',
            'email' => 'agent1@tistainternational.com',
            'phone' => '01711111111',
            'address' => 'রোড ২৭, ধানমন্ডি, ঢাকা',
            'role' => 'agent',
            'status' => 'active',
            'password' => 'password123',
        ]);
        $agentUser1->roles()->attach($roleMap['agent']->id);
        $agent1 = Agent::create([
            'user_id' => $agentUser1->id,
            'agent_code' => 'AGT-DHK-001',
            'phone' => '01711111111',
            'address' => 'রোড ২৭, ধানমন্ডি, ঢাকা',
            'status' => 'active',
            'created_by' => $admin->id,
        ]);
        $agentPoint1 = AgentPoint::create([
            'user_id' => $agentUser1->id,
            'agent_id' => $agent1->id,
            'area_id' => $dhanmondiArea->id,
            'point_code' => 'AP-DHK-001',
            'name' => 'ধানমন্ডি এজেন্ট পয়েন্ট',
            'location' => 'রোড ২৭, ধানমন্ডি, ঢাকা',
            'phone' => '01711111111',
            'email' => 'agent1@tistainternational.com',
            'opening_time' => '09:00',
            'closing_time' => '21:00',
            'is_active' => true,
            'status' => 'active',
        ]);
        $agentPoint1->assignedUsers()->attach($agentUser1->id, ['is_primary' => true, 'assigned_at' => now()]);

        $agentUser2 = User::create([
            'name' => 'উত্তরা এজেন্ট পয়েন্ট',
            'email' => 'agent2@tistainternational.com',
            'phone' => '01722222222',
            'address' => 'সেক্টর ৭, উত্তরা, ঢাকা',
            'role' => 'agent',
            'status' => 'active',
            'password' => 'password123',
        ]);
        $agentUser2->roles()->attach($roleMap['agent']->id);
        $agent2 = Agent::create([
            'user_id' => $agentUser2->id,
            'agent_code' => 'AGT-DHK-002',
            'phone' => '01722222222',
            'address' => 'সেক্টর ৭, উত্তরা, ঢাকা',
            'status' => 'active',
            'created_by' => $admin->id,
        ]);
        $agentPoint2 = AgentPoint::create([
            'user_id' => $agentUser2->id,
            'agent_id' => $agent2->id,
            'area_id' => $uttaraArea->id,
            'point_code' => 'AP-DHK-002',
            'name' => 'উত্তরা এজেন্ট পয়েন্ট',
            'location' => 'সেক্টর ৭, উত্তরা, ঢাকা',
            'phone' => '01722222222',
            'email' => 'agent2@tistainternational.com',
            'opening_time' => '09:00',
            'closing_time' => '21:00',
            'is_active' => true,
            'status' => 'active',
        ]);
        $agentPoint2->assignedUsers()->attach($agentUser2->id, ['is_primary' => true, 'assigned_at' => now()]);

        // ============================================================
        // MODULE 03: Membership Types, Benefits, Website Packages & Cards
        // ============================================================
        $regularType = MembershipType::create(['name' => 'Regular Membership', 'slug' => 'regular', 'description' => 'সাধারণ সদস্য']);
        $vipType = MembershipType::create(['name' => 'Tista Membership Card (VIP)', 'slug' => 'vip', 'description' => 'VIP সদস্য — স্বল্পমূল্যে খাদ্য, শিক্ষা ও চিকিৎসা সহায়তা']);
        $goldType = MembershipType::create(['name' => 'Tista Gold Card', 'slug' => 'gold', 'description' => 'গোল্ড কার্ড — স্কলারশিপ, বৈদেশিক কর্মসংস্থান ও EMI সুবিধা']);

        MembershipBenefit::create([
            'membership_type_id' => $vipType->id,
            'benefit_name' => 'Discounted Food Products',
            'benefit_description' => 'স্বল্পমূল্যে তিস্তা খাদ্যপণ্য ক্রয় সুবিধা',
            'benefit_type' => 'discount',
            'benefit_value' => 'VIP Price',
        ]);
        MembershipBenefit::create([
            'membership_type_id' => $goldType->id,
            'benefit_name' => 'Overseas Employment & Scholarship EMI',
            'benefit_description' => 'যোগ্য সদস্যদের জন্য বিদেশে কর্মসংস্থান, স্কলারশিপ ও মাসিক কিস্তি সুবিধা',
            'benefit_type' => 'overseas',
            'benefit_value' => 'Gold Tier',
        ]);

        // Website Packages (Image-Only Auto Carousel on Homepage)
        $goldFront = Package::create([
            'name' => 'Tista Gold Card',
            'card_type' => 'golden',
            'prefix_code' => '2026205',
            'price' => 5000,
            'validity_text' => '12/30',
            'description' => 'Tista Gold Card — বিদেশে স্কলারশিপ, বৈদেশিক কর্মসংস্থান ও স্বল্পমূল্যে খাদ্য সুবিধা।',
            'image' => 'uploads/tista/tista-gold-card-front.jpg',
            'is_active' => true,
            'sort_order' => 1,
        ]);
        Package::create([
            'name' => 'Tista Gold Card Facilities',
            'card_type' => 'golden',
            'prefix_code' => '2026206',
            'price' => 5000,
            'validity_text' => '12/30',
            'description' => 'Tista Gold Card Facilities & Benefits.',
            'image' => 'uploads/tista/tista-gold-card-back.jpg',
            'is_active' => true,
            'sort_order' => 2,
        ]);
        $vipMembership = Package::create([
            'name' => 'Tista Membership Card (VIP)',
            'card_type' => 'premium',
            'prefix_code' => '2026208',
            'price' => 2000,
            'validity_text' => '12/30',
            'description' => 'Tista VIP Membership Card.',
            'image' => 'uploads/tista/tista-membership-card-vip.jpg',
            'is_active' => true,
            'sort_order' => 3,
        ]);

        // Website Hero Sliders
        Slider::create([
            'title' => 'TISTA INTERNATIONAL',
            'subtitle' => 'খাদ্য উৎপাদন, সামাজিক কল্যাণ, বৈদেশিক কর্মসংস্থান ও আন্তর্জাতিক ভ্রমণ সেবার বিশ্বস্ত প্রতিষ্ঠান।',
            'button_text' => 'স্পেশাল অফার দেখুন',
            'button_link' => '/#offers',
            'image' => 'uploads/tista/tista-food-banner.jpg',
            'sort_order' => 1,
            'is_active' => true,
        ]);
        Slider::create([
            'title' => '১০০% প্রাকৃতিক ও বিশুদ্ধ খাদ্যপণ্য',
            'subtitle' => 'তিস্তা ব্র্যান্ডের সয়াবিন তেল, সরিষার তেল, চাল, ডাল, আটা, ময়দা ও খাঁটি মসলা — সবার জন্য সাশ্রয়ী মূল্যে।',
            'button_text' => 'খাদ্যপণ্য দেখুন',
            'button_link' => '/#foods',
            'image' => 'uploads/tista/tista-oils.jpg',
            'sort_order' => 2,
            'is_active' => true,
        ]);
        Slider::create([
            'title' => 'তিস্তা খাঁটি মসলা — ঘরের আসল স্বাদ',
            'subtitle' => 'মরিচ, হলুদ, জিরা ও ধনিয়ার গুঁড়া — বিশুদ্ধতা ও পুষ্টির শতভাগ নিশ্চয়তা।',
            'button_text' => 'অর্ডার করুন',
            'button_link' => '/#foods',
            'image' => 'uploads/tista/tista-spices.jpg',
            'sort_order' => 3,
            'is_active' => true,
        ]);

        foreach ([$goldFront, $vipMembership] as $pkg) {
            for ($i = 0; $i < 6; $i++) {
                Card::create([
                    'package_id' => $pkg->id,
                    'card_type' => $pkg->card_type,
                    'card_number' => Card::generateUniqueNumber($pkg->prefix_code),
                    'valid_until' => $pkg->validity_text,
                    'status' => 'available',
                ]);
            }
        }

        // ============================================================
        // MODULE 04 & 05: Suppliers, Units, Categories, Products & Variants
        // ============================================================
        $supplierUser = User::create([
            'name' => 'তিস্তা ফুড প্রোডাকশন',
            'business_name' => 'Tista Food Production Unit',
            'email' => 'supplier@tistainternational.com',
            'phone' => '01733333333',
            'address' => 'গাজীপুর ইন্ডাস্ট্রিয়াল জোন, ঢাকা',
            'role' => 'supplier',
            'status' => 'active',
            'password' => 'password123',
        ]);
        $supplierUser->roles()->attach($roleMap['supplier']->id);

        $supplier = Supplier::create([
            'user_id' => $supplierUser->id,
            'supplier_code' => 'SUP-TISTA-001',
            'company_name' => 'Tista Food Production Unit',
            'contact_person' => 'রহিম উদ্দিন',
            'phone' => '01733333333',
            'email' => 'supplier@tistainternational.com',
            'business_address' => 'গাজীপুর ইন্ডাস্ট্রিয়াল জোন, ঢাকা',
            'trade_license_number' => 'TL-2026-00981',
            'approval_status' => 'approved',
            'approved_by' => $admin->id,
            'approved_at' => now(),
        ]);

        $kg = Unit::create(['name' => 'Kilogram', 'short_name' => 'KG', 'conversion_factor' => 1]);
        Unit::create(['name' => 'Gram', 'short_name' => 'GM', 'base_unit_id' => $kg->id, 'conversion_factor' => 0.001]);
        Unit::create(['name' => 'Metric Ton', 'short_name' => 'MT', 'base_unit_id' => $kg->id, 'conversion_factor' => 1000]);
        Unit::create(['name' => 'Liter', 'short_name' => 'LTR', 'conversion_factor' => 1]);

        $catRice = ProductCategory::create(['name' => 'Rice & Grain', 'name_bn' => 'চাল ও শস্য', 'slug' => 'rice-grain']);
        $catPulses = ProductCategory::create(['name' => 'Pulses', 'name_bn' => 'ডাল', 'slug' => 'pulses']);
        $catOil = ProductCategory::create(['name' => 'Edible Oil', 'name_bn' => 'ভোজ্য তেল', 'slug' => 'edible-oil']);
        $catSpices = ProductCategory::create(['name' => 'Spices', 'name_bn' => 'মসলা', 'slug' => 'spices']);

        $prodRice = Product::create([
            'supplier_id' => $supplier->id,
            'category_id' => $catRice->id,
            'name' => 'Tista Miniket Rice',
            'name_bn' => 'তিস্তা মিনিকেট চাল',
            'slug' => 'tista-miniket-rice',
            'sku' => 'TISTA-RICE-01',
            'description' => 'সুস্বাদু ও পুষ্টিকর তিস্তা মিনিকেট চাল।',
            'image' => 'uploads/tista/tista-food-banner.jpg',
            'approval_status' => 'published',
            'approved_by' => $admin->id,
            'approved_at' => now(),
            'status' => 'active',
        ]);
        $varRice25 = ProductVariant::create([
            'product_id' => $prodRice->id,
            'sku' => 'TISTA-RICE-25KG',
            'variant_name' => '25 KG Bag',
            'weight' => 25,
            'weight_unit' => 'KG',
            'purchase_price' => 1450,
            'regular_price' => 1700,
            'membership_price' => 1600,
            'gold_price' => 1500,
        ]);

        $prodOil = Product::create([
            'supplier_id' => $supplier->id,
            'category_id' => $catOil->id,
            'name' => 'Tista Soybean Oil',
            'name_bn' => 'তিস্তা সয়াবিন তেল',
            'slug' => 'tista-soybean-oil',
            'sku' => 'TISTA-OIL-01',
            'description' => '১০০% প্রাকৃতিক ও বিশুদ্ধ তিস্তা সয়াবিন তেল।',
            'image' => 'uploads/tista/tista-oils.jpg',
            'approval_status' => 'published',
            'approved_by' => $admin->id,
            'approved_at' => now(),
            'status' => 'active',
        ]);
        $varOil5L = ProductVariant::create([
            'product_id' => $prodOil->id,
            'sku' => 'TISTA-SOY-5L',
            'variant_name' => '5 Liter Bottle',
            'weight' => 5,
            'weight_unit' => 'LTR',
            'purchase_price' => 760,
            'regular_price' => 860,
            'membership_price' => 820,
            'gold_price' => 790,
        ]);

        $prodSpice = Product::create([
            'supplier_id' => $supplier->id,
            'category_id' => $catSpices->id,
            'name' => 'Tista Pure Spice Combo',
            'name_bn' => 'তিস্তা খাঁটি মসলা কম্বো',
            'slug' => 'tista-pure-spice-combo',
            'sku' => 'TISTA-SPC-01',
            'description' => 'মরিচ, হলুদ, জিরা ও ধনিয়ার গুঁড়া (২৫০ গ্রাম × ৪)।',
            'image' => 'uploads/tista/tista-spices.jpg',
            'approval_status' => 'published',
            'approved_by' => $admin->id,
            'approved_at' => now(),
            'status' => 'active',
        ]);
        $varSpice = ProductVariant::create([
            'product_id' => $prodSpice->id,
            'sku' => 'TISTA-SPC-1KG',
            'variant_name' => '4x250g Combo Pack',
            'weight' => 1,
            'weight_unit' => 'KG',
            'purchase_price' => 420,
            'regular_price' => 540,
            'membership_price' => 500,
            'gold_price' => 480,
        ]);

        // Initial Verified Inventory at Agent Point 1 (Dhanmondi)
        foreach ([[$varRice25, 100], [$varOil5L, 80], [$varSpice, 150]] as [$variant, $qty]) {
            AgentPointStock::create([
                'agent_point_id' => $agentPoint1->id,
                'product_id' => $variant->product_id,
                'product_variant_id' => $variant->id,
                'quantity' => $qty,
                'reserved_quantity' => 0,
                'available_quantity' => $qty,
            ]);
            StockBatch::create([
                'agent_point_id' => $agentPoint1->id,
                'product_variant_id' => $variant->id,
                'batch_number' => 'INIT-' . $variant->sku,
                'received_quantity' => $qty,
                'available_quantity' => $qty,
                'purchase_price' => $variant->purchase_price,
                'expiry_date' => now()->addMonths(12)->toDateString(),
                'supplier_id' => $supplier->id,
            ]);
            StockMovement::create([
                'agent_point_id' => $agentPoint1->id,
                'product_variant_id' => $variant->id,
                'movement_type' => 'supplier_receipt',
                'quantity_in' => $qty,
                'quantity_out' => 0,
                'balance_after' => $qty,
                'remarks' => 'Initial verified opening stock',
                'created_by' => $admin->id,
            ]);
        }

        // Legacy Website Food Showcase items (keeps web dashboards working seamlessly)
        $food1 = Food::create([
            'supplier_id' => $supplierUser->id,
            'name' => 'তিস্তা সয়াবিন তেল (৫ লিটার) ও সরিষার তেল (৫০০ গ্রাম)',
            'price' => 980,
            'stock_quantity' => 100,
            'description' => '১০০% প্রাকৃতিক, শুদ্ধ ও স্বাস্থ্যসম্মত তিস্তা সয়াবিন ও সরিষার তেল কম্বো।',
            'image' => 'uploads/tista/tista-oils.jpg',
            'approval_status' => 'approved',
            'is_active' => true,
        ]);
        Food::create([
            'supplier_id' => $supplierUser->id,
            'name' => 'তিস্তা খাঁটি মসলা প্যাক (মরিচ, হলুদ, জিরা, ধনিয়া — ২৫০ গ্রাম × ৪)',
            'price' => 520,
            'stock_quantity' => 120,
            'description' => '১০০% প্রাকৃতিক ও বিশুদ্ধ মরিচ, হলুদ, জিরা এবং ধনিয়ার গুঁড়া ফ্যামিলি কম্বো।',
            'image' => 'uploads/tista/tista-spices.jpg',
            'approval_status' => 'approved',
            'is_active' => true,
        ]);
        Food::create([
            'supplier_id' => $supplierUser->id,
            'name' => 'তিস্তা ফ্যামিলি গ্রোসারি প্যাকেজ (চাল, ডাল, আটা, ময়দা, চিনি, লবণ)',
            'price' => 1850,
            'stock_quantity' => 80,
            'description' => 'মেম্বারদের জন্য স্বল্পমূল্যে তিস্তা ব্র্যান্ডের সম্পূর্ণ মাসিক খাদ্যপণ্য প্যাকেজ।',
            'image' => 'uploads/tista/tista-food-banner.jpg',
            'approval_status' => 'approved',
            'is_active' => true,
        ]);
        Food::create([
            'supplier_id' => $supplierUser->id,
            'name' => 'তিস্তা প্রিমিয়াম মিনিকেট চাল (২৫ কেজি)',
            'price' => 1650,
            'stock_quantity' => 60,
            'description' => 'সুস্বাদু ও পুষ্টিকর তিস্তা ২৫ কেজি চালের বস্তা — অ্যাডমিন অনুমোদনের অপেক্ষায়।',
            'image' => 'uploads/tista/tista-food-banner.jpg',
            'approval_status' => 'pending',
            'is_active' => true,
        ]);
        AgentFoodDispatch::create([
            'food_id' => $food1->id,
            'supplier_id' => $supplierUser->id,
            'agent_point_id' => $agentPoint1->id,
            'quantity' => 30,
            'status' => 'sent_to_agent',
            'note' => 'অ্যাডমিন এপ্রুভ করে ধানমন্ডি এজেন্ট পয়েন্টে পাঠিয়েছেন।',
            'dispatched_at' => now(),
        ]);

        // ============================================================
        // MODULE 08 & 09: Customer, Gold Member, Payment Settings & Finance
        // ============================================================
        $firstCard = Card::where('status', 'available')->first();
        $customer = User::create([
            'name' => 'করিম উদ্দিন',
            'email' => 'customer@tistainternational.com',
            'phone' => '01744444444',
            'customer_uid' => 'TISTA001',
            'address' => 'ধানমন্ডি, ঢাকা',
            'role' => 'customer',
            'status' => 'active',
            'password' => 'password123',
        ]);
        $customer->roles()->attach($roleMap['customer']->id);
        if ($firstCard) {
            $firstCard->update(['status' => 'used', 'user_id' => $customer->id, 'used_at' => now()]);
        }

        $member = Member::create([
            'user_id' => $customer->id,
            'member_code' => 'MEM-2026-0001',
            'address' => 'ধানমন্ডি, ঢাকা',
            'area_id' => $dhanmondiArea->id,
            'registration_date' => now()->toDateString(),
            'status' => 'active',
        ]);
        $memberCard = MembershipCard::create([
            'member_id' => $member->id,
            'membership_type_id' => $goldType->id,
            'card_number' => '2026205000010001',
            'qr_token' => hash('sha256', '2026205000010001|' . Str::random(16)),
            'barcode' => 'TISTA-2026205000010001',
            'issue_date' => now()->toDateString(),
            'expiry_date' => '2030-12-31',
            'card_status' => 'active',
            'issued_by' => $admin->id,
        ]);

        MemberMonthlyQuota::create([
            'member_id' => $member->id,
            'membership_card_id' => $memberCard->id,
            'product_id' => $prodRice->id,
            'quota_month' => now()->month,
            'quota_year' => now()->year,
            'allowed_quantity' => 50,
            'used_quantity' => 0,
            'remaining_quantity' => 50,
        ]);

        PaymentSetting::create([
            'setting_name' => 'Global Default Advance Payment',
            'scope_type' => 'global',
            'advance_percentage' => 20.00,
            'minimum_advance_amount' => 100,
            'effective_from' => now()->toDateString(),
            'status' => 'active',
            'updated_by' => $admin->id,
        ]);

        FinancialAccount::create([
            'account_name' => 'TISTA Main Operating Account',
            'account_type' => 'cash',
            'account_number' => 'TISTA-MAIN-001',
            'opening_balance' => 500000,
            'current_balance' => 500000,
            'currency' => 'BDT',
            'status' => 'active',
        ]);

        foreach (['Transportation Cost', 'Supplier Payment', 'Agent Point Expenses', 'Scholarship Expenses', 'Visa Expenses', 'Medical & Welfare'] as $expCat) {
            ExpenseCategory::create(['name' => $expCat, 'status' => 'active']);
        }

        Order::create([
            'order_number' => 'ORD-' . now()->format('Ymd') . '-0001',
            'customer_id' => $customer->id,
            'member_id' => $member->id,
            'membership_card_id' => $memberCard->id,
            'food_id' => $food1->id,
            'agent_point_id' => $agentPoint1->id,
            'area_id' => $dhanmondiArea->id,
            'quantity' => 1,
            'unit_price' => $food1->price,
            'total_price' => $food1->price,
            'subtotal' => $food1->price,
            'total_amount' => $food1->price,
            'advance_percentage' => 20,
            'advance_amount' => round($food1->price * 0.20, 2),
            'remaining_amount' => round($food1->price * 0.80, 2),
            'status' => 'pending',
            'payment_status' => 'pending',
            'customer_note' => 'বিকালে ধানমন্ডি এজেন্ট পয়েন্ট থেকে সংগ্রহ করবো।',
        ]);

        // ============================================================
        // MODULE 10 & 11: Overseas, Scholarship, Insurance & Social Welfare
        // ============================================================
        foreach ([
            ['Work Permit', 'work-permit'],
            ['Employment Visa', 'employment-visa'],
            ['Student Visa', 'student-visa'],
            ['Visit Visa', 'visit-visa'],
            ['Air Ticketing', 'air-ticketing'],
            ['Travel & Tours', 'travel-tours'],
            ['Scholarship', 'scholarship'],
        ] as [$sName, $sSlug]) {
            ServiceCategory::create(['name' => $sName, 'slug' => $sSlug, 'status' => 'active']);
        }

        InsuranceProvider::create([
            'provider_name' => 'Tista Partner Insurance Ltd.',
            'contact_number' => '09612000111',
            'email' => 'insurance@tistainternational.com.bd',
            'status' => 'active',
        ]);

        foreach (['Education Assistance', 'Medical Assistance', 'Emergency Support', 'Food Assistance', 'Employment Training'] as $wName) {
            WelfareCategory::create(['name' => $wName, 'status' => 'active']);
        }

        // ============================================================
        // MODULE 12: System Settings
        // ============================================================
        SystemSetting::create(['setting_key' => 'company_name', 'setting_value' => 'TISTA INTERNATIONAL', 'setting_group' => 'general', 'updated_by' => $admin->id]);
        SystemSetting::create(['setting_key' => 'default_currency', 'setting_value' => 'BDT', 'setting_group' => 'currency', 'updated_by' => $admin->id]);
    }
}
