<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Package;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PackageController extends Controller
{
    public function index(): View
    {
        $packages = Package::withCount('cards')->orderBy('sort_order')->orderByDesc('id')->get();

        return view('admin.packages.index', compact('packages'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'card_type' => ['required', 'string', 'max:50'],
            'prefix_code' => ['required', 'string', 'max:16'],
            'price' => ['required', 'numeric', 'min:0'],
            'validity_text' => ['nullable', 'string', 'max:50'],
            'description' => ['nullable', 'string', 'max:1000'],
            'sort_order' => ['nullable', 'integer'],
            'image' => ['required', 'image', 'max:5120'],
        ]);

        $file = $request->file('image');
        $filename = time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('uploads/packages'), $filename);

        Package::create([
            'name' => $data['name'],
            'card_type' => $data['card_type'],
            'prefix_code' => preg_replace('/[^0-9]/', '', $data['prefix_code']) ?: '2026205',
            'price' => $data['price'],
            'validity_text' => $data['validity_text'] ?: '12/30',
            'description' => $data['description'] ?? null,
            'sort_order' => $data['sort_order'] ?? 0,
            'image' => 'uploads/packages/' . $filename,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return back()->with('success', 'নতুন প্যাকেজ কার্ড সফলভাবে আপলোড ও সক্রিয় করা হয়েছে।');
    }

    public function update(Request $request, Package $package): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'card_type' => ['required', 'string', 'max:50'],
            'prefix_code' => ['required', 'string', 'max:16'],
            'price' => ['required', 'numeric', 'min:0'],
            'validity_text' => ['nullable', 'string', 'max:50'],
            'description' => ['nullable', 'string', 'max:1000'],
            'sort_order' => ['nullable', 'integer'],
            'image' => ['nullable', 'image', 'max:5120'],
        ]);

        $updateData = [
            'name' => $data['name'],
            'card_type' => $data['card_type'],
            'prefix_code' => preg_replace('/[^0-9]/', '', $data['prefix_code']) ?: $package->prefix_code,
            'price' => $data['price'],
            'validity_text' => $data['validity_text'] ?: $package->validity_text,
            'description' => $data['description'] ?? null,
            'sort_order' => $data['sort_order'] ?? $package->sort_order,
        ];

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/packages'), $filename);
            $updateData['image'] = 'uploads/packages/' . $filename;
        }

        $package->update($updateData);

        return back()->with('success', 'প্যাকেজ কার্ড সফলভাবে আপডেট করা হয়েছে।');
    }

    public function toggle(Package $package): RedirectResponse
    {
        $package->update(['is_active' => ! $package->is_active]);

        return back()->with('success', 'প্যাকেজ কার্ড স্ট্যাটাস পরিবর্তন করা হয়েছে।');
    }

    public function destroy(Package $package): RedirectResponse
    {
        $package->delete();

        return back()->with('success', 'প্যাকেজ কার্ড মুছে ফেলা হয়েছে।');
    }
}
