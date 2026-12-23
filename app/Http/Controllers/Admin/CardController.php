<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Card;
use App\Models\Package;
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

        return view('admin.cards.index', compact('cards', 'packages'));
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

        $generated = [];
        for ($i = 0; $i < $data['quantity']; $i++) {
            $number = Card::generateUniqueNumber($prefix);
            $generated[] = Card::create([
                'package_id' => $package?->id,
                'card_type' => $package?->card_type ?? $data['card_type'],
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
            'valid_until' => ['required', 'string', 'max:32'],
            'status' => ['required', 'in:available,used,inactive'],
        ]);

        $card->update([
            'card_number' => trim($data['card_number']),
            'package_id' => $data['package_id'] ?: null,
            'card_type' => $data['card_type'],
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
