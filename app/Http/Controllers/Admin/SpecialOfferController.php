<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SpecialOffer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SpecialOfferController extends Controller
{
    public function index(): View
    {
        $offers = SpecialOffer::orderBy('sort_order')->orderByDesc('id')->get();

        return view('admin.offers.index', compact('offers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer'],
            'image' => ['required', 'image', 'max:5120'],
        ]);

        $dir = public_path('uploads/offers');
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $file = $request->file('image');
        $filename = time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
        $file->move($dir, $filename);

        SpecialOffer::create([
            'title' => $data['title'] ?? null,
            'image' => 'uploads/offers/' . $filename,
            'sort_order' => $data['sort_order'] ?? 0,
            'is_active' => true,
        ]);

        return back()->with('success', 'নতুন স্পেশাল অফার ইমেজ সফলভাবে যুক্ত করা হয়েছে!');
    }

    public function update(Request $request, SpecialOffer $offer): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer'],
            'image' => ['nullable', 'image', 'max:5120'],
        ]);

        $updateData = [
            'title' => $data['title'] ?? $offer->title,
            'sort_order' => $data['sort_order'] ?? $offer->sort_order,
        ];

        if ($request->hasFile('image')) {
            $dir = public_path('uploads/offers');
            if (! is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $file = $request->file('image');
            $filename = time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $filename);
            $updateData['image'] = 'uploads/offers/' . $filename;
        }

        $offer->update($updateData);

        return back()->with('success', 'স্পেশাল অফার সফলভাবে আপডেট করা হয়েছে!');
    }

    public function toggle(SpecialOffer $offer): RedirectResponse
    {
        $offer->update(['is_active' => ! $offer->is_active]);

        return back()->with('success', 'স্পেশাল অফার স্ট্যাটাস আপডেট করা হয়েছে।');
    }

    public function destroy(SpecialOffer $offer): RedirectResponse
    {
        $offer->delete();

        return back()->with('success', 'স্পেশাল অফার মুছে ফেলা হয়েছে।');
    }
}
