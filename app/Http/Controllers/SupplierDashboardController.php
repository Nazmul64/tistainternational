<?php

namespace App\Http\Controllers;

use App\Models\AgentFoodDispatch;
use App\Models\Food;
use App\Models\ProductCategory;
use App\Models\SupplierPayment;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SupplierDashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user()->load('supplier');
        $foods = Food::with('category')->where('supplier_id', $user->id)->latest()->get();
        $categories = ProductCategory::where('status', 'active')->orderBy('name')->get();
        $dispatches = AgentFoodDispatch::with(['food', 'agentPoint'])
            ->where('supplier_id', $user->id)
            ->latest()
            ->get();

        $approvedFoods = $foods->where('approval_status', 'approved');
        $totalSupplyValue = (float) $approvedFoods->sum(fn ($f) => (float) $f->price * (float) $f->stock_quantity);
        $payments = $user->supplier
            ? SupplierPayment::where('supplier_id', $user->supplier->id)->latest()->get()
            : collect();
        $totalPaid = (float) $payments->sum('paid_amount');
        $remainingDue = max(0, $totalSupplyValue - $totalPaid);

        return view('supplier.dashboard', compact(
            'user', 'foods', 'categories', 'dispatches',
            'totalSupplyValue', 'totalPaid', 'remainingDue', 'payments'
        ));
    }

    public function storeFood(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'category_id' => ['nullable', 'exists:product_categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:1'],
            'stock_quantity' => ['required', 'numeric', 'min:1'],
            'unit' => ['nullable', 'string', 'max:40'],
            'supply_date' => ['nullable', 'date'],
            'description' => ['nullable', 'string', 'max:1000'],
            'image' => ['required', 'image', 'max:4096'],
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/foods'), $filename);
            $imagePath = 'uploads/foods/' . $filename;
        }

        $supplyDate = ! empty($data['supply_date']) ? Carbon::parse($data['supply_date']) : now();

        Food::create([
            'supplier_id' => $request->user()->id,
            'category_id' => $data['category_id'] ?? null,
            'name' => $data['name'],
            'price' => $data['price'],
            'stock_quantity' => (int) round((float) $data['stock_quantity']),
            'unit' => ! empty($data['unit']) ? $data['unit'] : 'Metric Ton',
            'supply_date' => $supplyDate->toDateString(),
            'supply_day' => $this->bengaliDayName($supplyDate),
            'description' => $data['description'] ?? null,
            'image' => $imagePath,
            'approval_status' => 'pending',
            'is_active' => true,
        ]);

        return redirect()->route('supplier.dashboard')
            ->with('success', 'মাল/খাদ্যপণ্য অ্যাডমিনের অনুমোদনের জন্য পাঠানো হয়েছে। অ্যাডমিন এপ্রুভ করে এজেন্ট পয়েন্টে পাঠিয়ে দেবেন।');
    }

    public function updateFood(Request $request, Food $food): RedirectResponse
    {
        abort_unless($food->supplier_id === $request->user()->id, 403);

        $data = $request->validate([
            'category_id' => ['nullable', 'exists:product_categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:1'],
            'stock_quantity' => ['required', 'numeric', 'min:1'],
            'unit' => ['nullable', 'string', 'max:40'],
            'supply_date' => ['nullable', 'date'],
            'description' => ['nullable', 'string', 'max:1000'],
            'image' => ['nullable', 'image', 'max:4096'],
        ]);

        $supplyDate = ! empty($data['supply_date']) ? Carbon::parse($data['supply_date']) : ($food->supply_date ?? now());

        $updateData = [
            'category_id' => $data['category_id'] ?: null,
            'name' => $data['name'],
            'price' => $data['price'],
            'stock_quantity' => (int) round((float) $data['stock_quantity']),
            'unit' => ! empty($data['unit']) ? $data['unit'] : $food->unit,
            'supply_date' => $supplyDate->toDateString(),
            'supply_day' => $this->bengaliDayName($supplyDate),
            'description' => $data['description'] ?? null,
            // Resubmitting sends it back to Admin for approval
            'approval_status' => 'pending',
            'admin_note' => 'সাপ্লাইয়ার কর্তৃক এডিট করে পুনরায় সাবমিট করা হয়েছে।',
        ];

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/foods'), $filename);
            $updateData['image'] = 'uploads/foods/' . $filename;
        }

        $food->update($updateData);

        return redirect()->route('supplier.dashboard')
            ->with('success', "পণ্য ({$food->name}) এডিট করে পুনরায় অ্যাডমিনের অনুমোদনের জন্য পাঠানো হয়েছে!");
    }

    private function bengaliDayName(Carbon $date): string
    {
        return match ($date->dayOfWeek) {
            Carbon::SATURDAY => 'শনিবার',
            Carbon::SUNDAY => 'রবিবার',
            Carbon::MONDAY => 'সোমবার',
            Carbon::TUESDAY => 'মঙ্গলবার',
            Carbon::WEDNESDAY => 'বুধবার',
            Carbon::THURSDAY => 'বৃহস্পতিবার',
            Carbon::FRIDAY => 'শুক্রবার',
        };
    }
}
