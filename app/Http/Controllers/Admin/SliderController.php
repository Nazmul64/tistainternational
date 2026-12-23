<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Slider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SliderController extends Controller
{
    public function index(): View
    {
        $sliders = Slider::orderBy('sort_order')->orderByDesc('id')->get();

        return view('admin.sliders.index', compact('sliders'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'sort_order' => ['nullable', 'integer'],
            'image' => ['required', 'image', 'max:5120'],
        ]);

        $file = $request->file('image');
        $filename = time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('uploads/sliders'), $filename);

        Slider::create([
            'title' => 'Slider ' . (Slider::count() + 1),
            'subtitle' => null,
            'button_text' => null,
            'button_link' => null,
            'sort_order' => $data['sort_order'] ?? 0,
            'image' => 'uploads/sliders/' . $filename,
            'is_active' => true,
        ]);

        return back()->with('success', 'নতুন স্লাইডার ইমেজ সফলভাবে আপলোড করা হয়েছে।');
    }

    public function update(Request $request, Slider $slider): RedirectResponse
    {
        $data = $request->validate([
            'sort_order' => ['nullable', 'integer'],
            'image' => ['nullable', 'image', 'max:5120'],
        ]);

        $updateData = [
            'sort_order' => $data['sort_order'] ?? $slider->sort_order,
        ];

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/sliders'), $filename);
            $updateData['image'] = 'uploads/sliders/' . $filename;
        }

        $slider->update($updateData);

        return back()->with('success', 'স্লাইডার সফলভাবে আপডেট করা হয়েছে।');
    }

    public function toggle(Slider $slider): RedirectResponse
    {
        $slider->update(['is_active' => ! $slider->is_active]);

        return back()->with('success', 'স্লাইডার স্ট্যাটাস আপডেট করা হয়েছে।');
    }

    public function destroy(Slider $slider): RedirectResponse
    {
        $slider->delete();

        return back()->with('success', 'স্লাইডার মুছে ফেলা হয়েছে।');
    }
}
