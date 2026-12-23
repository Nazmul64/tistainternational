<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Card;
use App\Models\Package;
use App\Models\SystemSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CardController extends Controller
{
    public function index(Request $request): View
    {
        $packages = Package::orderBy('sort_order')->get();
        $query = Card::with(['package', 'user'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }
        if ($request->filled('card_type')) {
            $query->where('card_type', $request->string('card_type'));
        }

        $cards = $query->paginate(25)->withQueryString();

        $cardPrices = [
            'golden' => (float) (SystemSetting::where('setting_key', 'card_price_golden')->value('setting_value') ?? 5000),
            'premium' => (float) (SystemSetting::where('setting_key', 'card_price_premium')->value('setting_value') ?? 2000),
            'property' => (float) (SystemSetting::where('setting_key', 'card_price_property')->value('setting_value') ?? 10000),
            'share' => (float) (SystemSetting::where('setting_key', 'card_price_share')->value('setting_value') ?? 5000),
            'sme' => (float) (SystemSetting::where('setting_key', 'card_price_sme')->value('setting_value') ?? 3000),
        ];

        return view('admin.cards.index', compact('cards', 'packages', 'cardPrices'));
    }

    public function saveCardPrices(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'card_price_golden' => ['required', 'numeric', 'min:0'],
            'card_price_premium' => ['required', 'numeric', 'min:0'],
            'card_price_property' => ['required', 'numeric', 'min:0'],
            'card_price_share' => ['required', 'numeric', 'min:0'],
            'card_price_sme' => ['required', 'numeric', 'min:0'],
        ]);

        foreach ($data as $key => $val) {
            SystemSetting::updateOrCreate(
                ['setting_key' => $key],
                [
                    'setting_value' => (string) $val,
                    'setting_group' => 'card_prices',
                    'updated_by' => $request->user()->id,
                ]
            );
        }

        return back()->with('success', 'সব কার্ড টাইপের প্রাইস সফলভাবে সেভ করা হয়েছে!');
    }

    public function generate(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'package_id' => ['nullable', 'exists:packages,id'],
            'card_type' => ['required', 'string', 'max:50'],
            'quantity' => ['required', 'integer', 'min:1', 'max:100'],
            'valid_until' => ['nullable', 'string', 'max:32'],
        ]);

        $package = ! empty($data['package_id']) ? Package::find($data['package_id']) : null;

        $prefixMap = [
            'golden' => '2026205',
            'premium' => '2026208',
            'property' => '2026207',
            'share' => '2026206',
            'sme' => '2026204',
        ];

        $prefix = $package?->prefix_code ?? ($prefixMap[$data['card_type']] ?? '2026205');
        $validUntil = $data['valid_until'] ?: ($package?->validity_text ?? '12/30');

        $typePrice = (float) (SystemSetting::where('setting_key', 'card_price_' . ($package?->card_type ?? $data['card_type']))->value('setting_value')
            ?? ($package?->price ?? 0));

        $generated = [];
        for ($i = 0; $i < $data['quantity']; $i++) {
            $number = Card::generateUniqueNumber($prefix);
            $generated[] = Card::create([
                'package_id' => $package?->id,
                'card_type' => $package?->card_type ?? $data['card_type'],
                'price' => $typePrice,
                'card_number' => $number,
                'valid_until' => $validUntil,
                'status' => 'available',
            ]);
        }

        $count = count($generated);
        $first = $generated[0]->card_number ?? '';

        return back()->with('success', "{$count}টি নতুন কার্ড নাম্বার অটোমেটিক জেনারেট হয়েছে (শুরু: {$first})।");
    }

    public function update(Request $request, Card $card): RedirectResponse
    {
        $data = $request->validate([
            'card_number' => ['required', 'string', 'max:64', 'unique:cards,card_number,' . $card->id],
            'package_id' => ['nullable', 'exists:packages,id'],
            'card_type' => ['required', 'string', 'max:50'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'valid_until' => ['required', 'string', 'max:32'],
            'status' => ['required', 'in:available,used,inactive'],
        ]);

        $card->update([
            'card_number' => trim($data['card_number']),
            'package_id' => $data['package_id'] ?: null,
            'card_type' => $data['card_type'],
            'price' => $data['price'] ?? $card->price,
            'valid_until' => $data['valid_until'],
            'status' => $card->user_id ? 'used' : $data['status'],
        ]);

        return back()->with('success', "কার্ড ({$card->card_number}) সফলভাবে আপডেট করা হয়েছে।");
    }

    public function toggle(Card $card): RedirectResponse
    {
        if ($card->status === 'used') {
            return back()->with('error', 'ব্যবহৃত কার্ড নিষ্ক্রিয় করা যাবে না।');
        }

        $card->update([
            'status' => $card->status === 'available' ? 'inactive' : 'available',
        ]);

        return back()->with('success', 'কার্ড স্ট্যাটাস আপডেট করা হয়েছে।');
    }

    public function destroy(Card $card): RedirectResponse
    {
        if ($card->status === 'used') {
            return back()->with('error', 'ব্যবহৃত কার্ড মুছে ফেলা যাবে না।');
        }

        $card->delete();

        return back()->with('success', 'কার্ডটি মুছে ফেলা হয়েছে।');
    }
}
