<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        $categories = ProductCategory::latest()->get();

        return view('admin.categories.index', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'name_bn' => ['required', 'string', 'max:150'],
        ]);

        ProductCategory::create([
            'name' => $data['name'],
            'name_bn' => $data['name_bn'],
            'slug' => Str::slug($data['name']) . '-' . strtolower(Str::random(4)),
            'status' => 'active',
        ]);

        return back()->with('success', "নতুন ক্যাটাগরি ({$data['name_bn']}) সফলভাবে যুক্ত করা হয়েছে!");
    }

    public function update(Request $request, ProductCategory $category): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'name_bn' => ['required', 'string', 'max:150'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        $category->update($data);

        return back()->with('success', "ক্যাটাগরি ({$category->name_bn}) সফলভাবে আপডেট করা হয়েছে।");
    }

    public function destroy(ProductCategory $category): RedirectResponse
    {
        $category->delete();

        return back()->with('success', 'ক্যাটাগরি মুছে ফেলা হয়েছে।');
    }
}
