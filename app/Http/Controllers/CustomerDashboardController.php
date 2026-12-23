<?php

namespace App\Http\Controllers;

use App\Models\AgentPoint;
use App\Models\Food;
use App\Models\Member;
use App\Models\Order;
use App\Models\OverseasCase;
use App\Models\ServiceApplication;
use App\Models\ServiceCategory;
use App\Models\WelfareApplication;
use App\Models\WelfareCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CustomerDashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user()->load(['card.package', 'member.activeCard.membershipType']);
        $foods = Food::with('supplier')
            ->where('approval_status', 'approved')
            ->where('is_active', true)
            ->latest()
            ->get();
        $agentPoints = AgentPoint::where('is_active', true)->orderBy('name')->get();
        $orders = Order::with(['food', 'agentPoint'])
            ->where('customer_id', $user->id)
            ->latest()
            ->get();

        $welfareCategories = WelfareCategory::where('status', 'active')->get();
        $serviceCategories = ServiceCategory::where('status', 'active')->get();

        $member = $user->member;
        $welfareApplications = $member
            ? WelfareApplication::with(['category', 'disbursement'])->where('member_id', $member->id)->latest()->get()
            : collect();
        $overseasApplications = $member
            ? ServiceApplication::with(['category', 'overseasCase'])->where('member_id', $member->id)->latest()->get()
            : collect();

        return view('customer.dashboard', compact(
            'user', 'foods', 'agentPoints', 'orders',
            'welfareCategories', 'serviceCategories',
            'welfareApplications', 'overseasApplications'
        ));
    }

    public function storeOrder(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'food_id' => ['required', 'exists:foods,id'],
            'agent_point_id' => ['required', 'exists:agent_points,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:100'],
            'customer_note' => ['nullable', 'string', 'max:255'],
        ]);

        $food = Food::where('id', $data['food_id'])
            ->where('approval_status', 'approved')
            ->where('is_active', true)
            ->firstOrFail();

        $agentPoint = AgentPoint::where('id', $data['agent_point_id'])
            ->where('is_active', true)
            ->firstOrFail();

        $orderNumber = 'ORD-' . now()->format('Ymd') . '-' . str_pad((string) (Order::max('id') + 1), 4, '0', STR_PAD_LEFT);

        Order::create([
            'order_number' => $orderNumber,
            'customer_id' => $request->user()->id,
            'food_id' => $food->id,
            'agent_point_id' => $agentPoint->id,
            'quantity' => $data['quantity'],
            'unit_price' => $food->price,
            'total_price' => $food->price * $data['quantity'],
            'subtotal' => $food->price * $data['quantity'],
            'total_amount' => $food->price * $data['quantity'],
            'status' => 'pending',
            'customer_note' => $data['customer_note'] ?? null,
        ]);

        return redirect()->route('customer.dashboard')
            ->with('success', "আপনার অর্ডার ({$orderNumber}) সফলভাবে জমা হয়েছে! অ্যাডমিন ও নির্বাচিত এজেন্ট পয়েন্টে ({$agentPoint->name}) পাঠিয়ে দেওয়া হয়েছে।");
    }

    public function storeWelfareApplication(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'category_id' => ['required', 'exists:welfare_categories,id'],
            'application_title' => ['required', 'string', 'max:200'],
            'application_details' => ['required', 'string', 'max:2000'],
            'requested_amount' => ['nullable', 'numeric', 'min:0'],
        ]);

        $member = $this->ensureMember($request);

        $app = WelfareApplication::create([
            'application_number' => 'WLF-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5)),
            'member_id' => $member->id,
            'membership_card_id' => $member->activeCard?->id,
            'category_id' => $data['category_id'],
            'application_title' => $data['application_title'],
            'application_details' => $data['application_details'],
            'requested_amount' => $data['requested_amount'] ?? 0,
            'application_status' => 'submitted',
            'submitted_at' => now(),
        ]);

        return redirect()->route('customer.dashboard')
            ->with('success', "আপনার সামাজিক কল্যাণ/চিকিৎসা/শিক্ষা আবেদন ({$app->application_number}) অ্যাডমিনের কাছে সফলভাবে জমা হয়েছে!");
    }

    public function storeOverseasApplication(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'service_category_id' => ['required', 'exists:service_categories,id'],
            'destination_country' => ['required', 'string', 'max:100'],
            'passport_number' => ['nullable', 'string', 'max:64'],
            'application_details' => ['required', 'string', 'max:2000'],
        ]);

        $member = $this->ensureMember($request);

        $app = ServiceApplication::create([
            'application_number' => 'OVR-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5)),
            'user_id' => $request->user()->id,
            'member_id' => $member->id,
            'membership_card_id' => $member->activeCard?->id,
            'service_category_id' => $data['service_category_id'],
            'destination_country' => $data['destination_country'],
            'passport_number' => $data['passport_number'] ?? null,
            'application_details' => $data['application_details'],
            'status' => 'submitted',
            'applied_at' => now(),
        ]);

        OverseasCase::create([
            'application_id' => $app->id,
            'member_id' => $member->id,
            'case_number' => 'CASE-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5)),
            'employer_country' => $data['destination_country'],
            'case_status' => 'open',
        ]);

        return redirect()->route('customer.dashboard')
            ->with('success', "আপনার বিদেশে কর্মসংস্থান/স্কলারশিপ/ভিসা আবেদন ({$app->application_number}) সফলভাবে জমা হয়েছে!");
    }

    private function ensureMember(Request $request): Member
    {
        $user = $request->user();

        return $user->member ?: Member::create([
            'user_id' => $user->id,
            'member_code' => 'MEM-' . now()->format('Y') . '-' . strtoupper(Str::random(5)),
            'address' => $user->address,
            'registration_date' => now()->toDateString(),
            'status' => 'active',
        ]);
    }
}
