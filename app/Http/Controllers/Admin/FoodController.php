<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AgentFoodDispatch;
use App\Models\AgentPoint;
use App\Models\Food;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class FoodController extends Controller
{
    public function index(): View
    {
        $foods = Food::with(['supplier', 'category'])->latest()->get();
        $agentPoints = AgentPoint::where('is_active', true)->orderBy('name')->get();
        $dispatches = AgentFoodDispatch::with(['food', 'supplier', 'agentPoint'])->latest()->take(30)->get();

        return view('admin.foods.index', compact('foods', 'agentPoints', 'dispatches'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:1'],
            'stock_quantity' => ['required', 'integer', 'min:1'],
            'description' => ['nullable', 'string', 'max:1000'],
            'image' => ['required', 'image', 'max:4096'],
        ]);

        $file = $request->file('image');
        $filename = time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('uploads/foods'), $filename);

        Food::create([
            'supplier_id' => $request->user()->id,
            'name' => $data['name'],
            'price' => $data['price'],
            'stock_quantity' => $data['stock_quantity'],
            'description' => $data['description'] ?? null,
            'image' => 'uploads/foods/' . $filename,
            'approval_status' => 'approved',
            'is_active' => true,
        ]);

        return back()->with('success', 'নতুন খাবার সরাসরি যুক্ত ও অনুমোদিত হয়েছে।');
    }

    public function approve(Request $request, Food $food): RedirectResponse
    {
        $data = $request->validate([
            'agent_point_id' => ['nullable', 'exists:agent_points,id'],
            'dispatch_quantity' => ['nullable', 'integer', 'min:1'],
            'admin_note' => ['nullable', 'string', 'max:255'],
        ]);

        $food->update([
            'approval_status' => 'approved',
            'is_active' => true,
            'admin_note' => $data['admin_note'] ?? $food->admin_note,
        ]);

        $msg = "খাবার ({$food->name}) অনুমোদিত হয়েছে এবং ফ্রন্টএন্ডে প্রদর্শিত হচ্ছে।";

        if (! empty($data['agent_point_id'])) {
            $qty = $data['dispatch_quantity'] ?? max(1, (int) $food->stock_quantity);
            AgentFoodDispatch::create([
                'food_id' => $food->id,
                'supplier_id' => $food->supplier_id,
                'agent_point_id' => $data['agent_point_id'],
                'quantity' => $qty,
                'vehicle_info' => $request->input('vehicle_info'),
                'unit_price' => $food->price,
                'total_amount' => (float) $food->price * $qty,
                'status' => 'sent_to_agent',
                'note' => $data['admin_note'] ?? 'অ্যাডমিন এপ্রুভ করে গাড়ি দিয়ে এজেন্ট পয়েন্টে পাঠিয়েছেন।',
                'dispatched_at' => now(),
            ]);

            $agent = AgentPoint::find($data['agent_point_id']);
            $msg = "খাবার ({$food->name}) অনুমোদিত হয়ে এজেন্ট পয়েন্টে ({$agent?->name}) পাঠানো হয়েছে।";
        }

        return back()->with('success', $msg);
    }

    public function reject(Request $request, Food $food): RedirectResponse
    {
        $food->update([
            'approval_status' => 'rejected',
            'is_active' => false,
            'admin_note' => $request->input('admin_note', 'অ্যাডমিন কর্তৃক বাতিল করা হয়েছে।'),
        ]);

        return back()->with('success', "খাবার ({$food->name}) রিজেক্ট করা হয়েছে।");
    }

    public function dispatchToAgent(Request $request, Food $food): RedirectResponse
    {
        $data = $request->validate([
            'agent_point_id' => ['required', 'exists:agent_points,id'],
            'quantity' => ['required', 'integer', 'min:1'],
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        AgentFoodDispatch::create([
            'food_id' => $food->id,
            'supplier_id' => $food->supplier_id,
            'agent_point_id' => $data['agent_point_id'],
            'quantity' => $data['quantity'],
            'vehicle_info' => $request->input('vehicle_info'),
            'unit_price' => $food->price,
            'total_amount' => (float) $food->price * (int) $data['quantity'],
            'status' => 'sent_to_agent',
            'note' => $data['note'] ?? null,
            'dispatched_at' => now(),
        ]);

        $agent = AgentPoint::find($data['agent_point_id']);

        return back()->with('success', "{$food->name} ({$data['quantity']}টি) এজেন্ট পয়েন্টে ({$agent?->name}) পাঠানো হয়েছে।");
    }

    public function destroy(Food $food): RedirectResponse
    {
        $food->delete();

        return back()->with('success', 'খাবারটি মুছে ফেলা হয়েছে।');
    }
}
