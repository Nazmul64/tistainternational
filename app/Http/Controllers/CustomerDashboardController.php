<?php

namespace App\Http\Controllers;

use App\Models\AgentPoint;
use App\Models\Food;
use App\Models\Member;
use App\Models\Order;
use App\Models\OverseasCase;
use App\Models\Payment;
use App\Models\PaymentMethod;
use App\Models\PaymentSetting;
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
        $orderQuery = Order::with(['food', 'agentPoint', 'payments'])
            ->where('customer_id', $user->id)
            ->latest();

        if ($request->filled('order_status')) {
            $orderQuery->where('status', $request->string('order_status'));
        }
        if ($request->filled('from_date')) {
            $orderQuery->whereDate('created_at', '>=', $request->string('from_date'));
        }
        if ($request->filled('to_date')) {
            $orderQuery->whereDate('created_at', '<=', $request->string('to_date'));
        }

        $orders = $orderQuery->get();

        $globalSetting = PaymentSetting::where('scope_type', 'global')->where('status', 'active')->latest('id')->first();
        $advancePercentage = $globalSetting ? (float) $globalSetting->advance_percentage : 10.0;
        $paymentMethods = PaymentMethod::where('is_active', true)->get();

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
            'advancePercentage', 'paymentMethods',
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
            'payment_method_id' => ['nullable', 'exists:payment_methods,id'],
            'sender_number' => ['nullable', 'string', 'max:30'],
            'transaction_id' => ['nullable', 'string', 'max:120'],
            'payment_proof' => ['nullable', 'image', 'max:4096'],
        ]);

        if (! empty($data['transaction_id']) && Payment::where('transaction_id', trim($data['transaction_id']))->exists()) {
            return back()->withInput()->withErrors(['transaction_id' => 'এই ট্রানজ্যাকশন আইডি ইতিমধ্যে ব্যবহৃত হয়েছে!']);
        }

        $food = Food::where('id', $data['food_id'])
            ->where('approval_status', 'approved')
            ->where('is_active', true)
            ->firstOrFail();

        $agentPoint = AgentPoint::where('id', $data['agent_point_id'])
            ->where('is_active', true)
            ->firstOrFail();

        $globalSetting = PaymentSetting::where('scope_type', 'global')->where('status', 'active')->latest('id')->first();
        $advancePct = $globalSetting ? (float) $globalSetting->advance_percentage : 10.0;

        $totalPrice = round((float) $food->price * (int) $data['quantity'], 2);
        $advanceAmount = round($totalPrice * ($advancePct / 100), 2);
        $remainingAmount = round($totalPrice - $advanceAmount, 2);

        $orderNumber = 'ORD-' . now()->format('Ymd') . '-' . str_pad((string) (Order::max('id') + 1), 4, '0', STR_PAD_LEFT);

        $hasPayment = ! empty($data['transaction_id']);

        $order = Order::create([
            'order_number' => $orderNumber,
            'customer_id' => $request->user()->id,
            'food_id' => $food->id,
            'agent_point_id' => $agentPoint->id,
            'quantity' => $data['quantity'],
            'unit_price' => $food->price,
            'total_price' => $totalPrice,
            'subtotal' => $totalPrice,
            'total_amount' => $totalPrice,
            'advance_percentage' => $advancePct,
            'advance_amount' => $advanceAmount,
            'paid_advance' => $hasPayment ? $advanceAmount : 0,
            'remaining_amount' => $remainingAmount,
            'status' => 'pending',
            'payment_status' => $hasPayment ? 'submitted' : 'pending',
            'customer_note' => $data['customer_note'] ?? null,
        ]);

        if ($hasPayment) {
            $proofPath = null;
            if ($request->hasFile('payment_proof')) {
                $dir = public_path('uploads/payments');
                if (! is_dir($dir)) {
                    mkdir($dir, 0755, true);
                }
                $file = $request->file('payment_proof');
                $filename = 'pay_' . time() . '_' . Str::random(6) . '.' . $file->getClientOriginalExtension();
                $file->move($dir, $filename);
                $proofPath = 'uploads/payments/' . $filename;
            }

            $method = ! empty($data['payment_method_id']) ? PaymentMethod::find($data['payment_method_id']) : null;

            Payment::create([
                'payment_number' => 'PAY-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6)),
                'order_id' => $order->id,
                'user_id' => $request->user()->id,
                'payment_type' => 'advance',
                'amount' => $advanceAmount,
                'payment_method' => $method ? "{$method->name} ({$method->account_number})" : 'Mobile Banking',
                'sender_number' => $data['sender_number'] ?? null,
                'transaction_id' => trim($data['transaction_id']),
                'payment_proof' => $proofPath,
                'payment_status' => 'pending_verification',
                'submitted_at' => now(),
            ]);
        }

        return redirect()->route('customer.dashboard')
            ->with('success', "আপনার অর্ডার ({$orderNumber}) অ্যাডভান্স পেমেন্টসহ সফলভাবে জমা হয়েছে! নির্বাচিত এজেন্ট পয়েন্টে ({$agentPoint->name}) পাঠিয়ে দেওয়া হয়েছে।");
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

    public function updateProfilePicture(Request $request): RedirectResponse
    {
        $request->validate([
            'profile_picture' => ['required', 'image', 'max:4096'],
        ]);

        $dir = public_path('uploads/profiles');
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $file = $request->file('profile_picture');
        $filename = 'avatar_' . $request->user()->id . '_' . time() . '.' . $file->getClientOriginalExtension();
        $file->move($dir, $filename);

        $request->user()->update([
            'profile_picture' => 'uploads/profiles/' . $filename,
        ]);

        return back()->with('success', 'আপনার প্রোফাইল পিকচার সফলভাবে আপডেট করা হয়েছে!');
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
