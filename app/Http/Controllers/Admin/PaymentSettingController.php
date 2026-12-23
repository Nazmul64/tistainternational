<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaymentMethod;
use App\Models\PaymentSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentSettingController extends Controller
{
    public function index(): View
    {
        $globalSetting = PaymentSetting::where('scope_type', 'global')
            ->where('status', 'active')
            ->latest('id')
            ->first();

        $advancePercentage = $globalSetting ? (float) $globalSetting->advance_percentage : 10.0;
        $methods = PaymentMethod::latest()->get();

        return view('admin.payment-settings.index', compact('advancePercentage', 'methods'));
    }

    public function updateAdvance(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'advance_percentage' => ['required', 'numeric', 'min:0', 'max:100'],
        ]);

        PaymentSetting::updateOrCreate(
            ['scope_type' => 'global', 'status' => 'active'],
            [
                'setting_name' => 'Global Default Advance Payment',
                'advance_percentage' => $data['advance_percentage'],
                'effective_from' => now()->toDateString(),
                'updated_by' => $request->user()->id,
            ]
        );

        return back()->with('success', "অ্যাডভান্স পেমেন্ট {$data['advance_percentage']}% সফলভাবে সেট করা হয়েছে!");
    }

    public function storeMethod(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'account_number' => ['required', 'string', 'max:50'],
            'account_type' => ['required', 'string', 'max:40'],
            'instruction' => ['nullable', 'string', 'max:255'],
        ]);

        PaymentMethod::create($data + ['is_active' => true]);

        return back()->with('success', "পেমেন্ট মেথড ({$data['name']} - {$data['account_number']}) যুক্ত করা হয়েছে!");
    }

    public function updateMethod(Request $request, PaymentMethod $method): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'account_number' => ['required', 'string', 'max:50'],
            'account_type' => ['required', 'string', 'max:40'],
            'instruction' => ['nullable', 'string', 'max:255'],
        ]);

        $method->update($data);

        return back()->with('success', "পেমেন্ট মেথড ({$method->name}) আপডেট করা হয়েছে!");
    }

    public function toggleMethod(PaymentMethod $method): RedirectResponse
    {
        $method->update(['is_active' => ! $method->is_active]);

        return back()->with('success', 'পেমেন্ট মেথড স্ট্যাটাস আপডেট হয়েছে।');
    }

    public function destroyMethod(PaymentMethod $method): RedirectResponse
    {
        $method->delete();

        return back()->with('success', 'পেমেন্ট মেথড মুছে ফেলা হয়েছে।');
    }
}
