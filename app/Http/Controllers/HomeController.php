<?php

namespace App\Http\Controllers;

use App\Models\AgentPoint;
use App\Models\Card;
use App\Models\Food;
use App\Models\Member;
use App\Models\OverseasCase;
use App\Models\Package;
use App\Models\ServiceApplication;
use App\Models\ServiceCategory;
use App\Models\Slider;
use App\Models\SpecialOffer;
use App\Models\User;
use App\Models\WelfareApplication;
use App\Models\WelfareCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $sliders = Slider::where('is_active', true)->orderBy('sort_order')->orderByDesc('id')->get();
        $packages = Package::where('is_active', true)->orderBy('sort_order')->orderByDesc('id')->get();
        $specialOffers = SpecialOffer::where('is_active', true)->orderBy('sort_order')->orderByDesc('id')->get();
        $foods = Food::with('supplier')
            ->where('approval_status', 'approved')
            ->where('is_active', true)
            ->latest()
            ->get();
        $agentPoints = AgentPoint::where('is_active', true)->orderBy('name')->get();
        $welfareCategories = WelfareCategory::where('status', 'active')->get();
        $serviceCategories = ServiceCategory::where('status', 'active')->get();

        return view('home', compact(
            'sliders', 'packages', 'specialOffers', 'foods', 'agentPoints',
            'welfareCategories', 'serviceCategories'
        ));
    }

    public function about(): View
    {
        return view('about');
    }

    public function showApplicationPage(string $type): View
    {
        $validTypes = ['education', 'medical', 'welfare', 'overseas'];
        if (! in_array($type, $validTypes, true)) {
            abort(404);
        }

        $welfareCategories = WelfareCategory::where('status', 'active')->get();
        $serviceCategories = ServiceCategory::where('status', 'active')->get();

        $meta = match ($type) {
            'education' => [
                'badgeText' => 'বিনামূল্যে শিক্ষা সহায়তা',
                'pageTitle' => 'শিক্ষা সহায়তা ও বৃত্তি আবেদন ফর্ম',
                'pageSubtitle' => 'টিস্টা মেম্বারশিপ ও গোল্ড কার্ডধারী সদস্যদের জন্য বিনামূল্যে শিক্ষা ও স্কলারশিপ সহায়তা আবেদন।',
                'defaultTitle' => 'বিনামূল্যে শিক্ষা সহায়তা আবেদন',
                'catMatch' => 'Education',
            ],
            'medical' => [
                'badgeText' => 'বিনামূল্যে চিকিৎসা সেবা',
                'pageTitle' => 'চিকিৎসা সহায়তা আবেদন ফর্ম',
                'pageSubtitle' => 'সদস্য ও পরিবারের জরুরি চিকিৎসা ও স্বাস্থ্যসেবা সহায়তার জন্য নিচের ফর্মটি পূরণ করুন।',
                'defaultTitle' => 'বিনামূল্যে চিকিৎসা সহায়তা আবেদন',
                'catMatch' => 'Medical',
            ],
            'overseas' => [
                'badgeText' => 'গোল্ড কার্ড স্পেশাল অফার',
                'pageTitle' => 'বিদেশে কর্মসংস্থান, স্কলারশিপ ও ভিসা আবেদন',
                'pageSubtitle' => 'Work Permit, Employment Visa, Student Visa, Scholarship ও Air Ticketing সেবার জন্য আবেদন করুন।',
                'defaultTitle' => '',
                'catMatch' => '',
            ],
            default => [
                'badgeText' => 'সামাজিক ও মানবিক সহায়তা',
                'pageTitle' => 'সামাজিক কল্যাণ আবেদন ফর্ম',
                'pageSubtitle' => 'অসহায় ও সুবিধাবঞ্চিত সদস্যদের খাদ্য, প্রশিক্ষণ ও জরুরি সামাজিক সহায়তার জন্য আবেদন করুন।',
                'defaultTitle' => 'সামাজিক কল্যাণ সহায়তা আবেদন',
                'catMatch' => 'Emergency',
            ],
        };

        $defaultCategoryId = $meta['catMatch']
            ? $welfareCategories->first(fn ($c) => stripos($c->name, $meta['catMatch']) !== false)?->id
            : null;

        return view('apply.form', array_merge($meta, [
            'type' => $type,
            'welfareCategories' => $welfareCategories,
            'serviceCategories' => $serviceCategories,
            'defaultCategoryId' => $defaultCategoryId,
        ]));
    }

    public function submitPublicWelfare(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'applicant_name' => ['required', 'string', 'max:150'],
            'applicant_phone' => ['required', 'string', 'max:30'],
            'card_number' => ['nullable', 'string', 'max:64'],
            'category_id' => ['required', 'exists:welfare_categories,id'],
            'application_title' => ['required', 'string', 'max:200'],
            'requested_amount' => ['nullable', 'numeric', 'min:0'],
            'application_details' => ['required', 'string', 'max:2000'],
        ]);

        $member = $this->resolveOrCreateMember($request, $data['applicant_name'], $data['applicant_phone'], $data['card_number'] ?? null);

        $app = WelfareApplication::create([
            'application_number' => 'WLF-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5)),
            'member_id' => $member->id,
            'membership_card_id' => $member->activeCard?->id,
            'category_id' => $data['category_id'],
            'application_title' => $data['application_title'],
            'application_details' => trim($data['application_details']) . (! empty($data['card_number']) ? " (Card: {$data['card_number']})" : ''),
            'requested_amount' => $data['requested_amount'] ?? 0,
            'application_status' => 'submitted',
            'submitted_at' => now(),
        ]);

        return back()
            ->with('success', "আপনার চিকিৎসা/শিক্ষা/কল্যাণ আবেদন ({$app->application_number}) সফলভাবে অ্যাডমিনের কাছে জমা হয়েছে!");
    }

    public function submitPublicOverseas(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'applicant_name' => ['required', 'string', 'max:150'],
            'applicant_phone' => ['required', 'string', 'max:30'],
            'card_number' => ['nullable', 'string', 'max:64'],
            'service_category_id' => ['required', 'exists:service_categories,id'],
            'destination_country' => ['required', 'string', 'max:100'],
            'passport_number' => ['nullable', 'string', 'max:64'],
            'application_details' => ['required', 'string', 'max:2000'],
        ]);

        $member = $this->resolveOrCreateMember($request, $data['applicant_name'], $data['applicant_phone'], $data['card_number'] ?? null);

        $app = ServiceApplication::create([
            'application_number' => 'OVR-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5)),
            'user_id' => $member->user_id,
            'member_id' => $member->id,
            'membership_card_id' => $member->activeCard?->id,
            'service_category_id' => $data['service_category_id'],
            'destination_country' => $data['destination_country'],
            'passport_number' => $data['passport_number'] ?? null,
            'application_details' => trim($data['application_details']) . (! empty($data['card_number']) ? " (Card: {$data['card_number']})" : ''),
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

        return back()
            ->with('success', "আপনার বিদেশে কর্মসংস্থান/স্কলারশিপ/ভিসা আবেদন ({$app->application_number}) সফলভাবে জমা হয়েছে!");
    }

    private function resolveOrCreateMember(Request $request, string $name, string $phone, ?string $cardNumber): Member
    {
        $user = $request->user();

        if (! $user && $cardNumber) {
            $card = Card::where('card_number', trim($cardNumber))->whereNotNull('user_id')->first();
            $user = $card?->user;
        }

        if (! $user) {
            $user = User::where('phone', trim($phone))->first();
        }

        if (! $user) {
            $user = User::create([
                'name' => $name,
                'phone' => trim($phone),
                'role' => 'customer',
                'status' => 'active',
                'password' => Str::random(16),
            ]);
        }

        return $user->member ?: Member::create([
            'user_id' => $user->id,
            'member_code' => 'MEM-' . now()->format('Y') . '-' . strtoupper(Str::random(5)),
            'address' => $user->address,
            'registration_date' => now()->toDateString(),
            'status' => 'active',
        ]);
    }
}
