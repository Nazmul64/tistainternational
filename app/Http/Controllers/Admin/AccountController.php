<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AgentSettlement;
use App\Models\Food;
use App\Models\Order;
use App\Models\Supplier;
use App\Models\SupplierPayment;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function index(): View
    {
        $supplierUsers = User::with('supplier')->where('role', 'supplier')->get();

        $supplierSummaries = $supplierUsers->map(function (User $u) {
            $approvedFoods = Food::where('supplier_id', $u->id)->where('approval_status', 'approved')->get();
            $totalSupplyValue = $approvedFoods->sum(fn ($f) => (float) $f->price * (float) $f->stock_quantity);
            $supplierId = $u->supplier?->id;
            $totalPaid = $supplierId
                ? (float) SupplierPayment::where('supplier_id', $supplierId)->sum('paid_amount')
                : 0.0;

            return [
                'user' => $u,
                'supplier_id' => $supplierId,
                'approved_count' => $approvedFoods->count(),
                'total_supply_value' => $totalSupplyValue,
                'total_paid' => $totalPaid,
                'remaining_due' => max(0, $totalSupplyValue - $totalPaid),
            ];
        });

        $recentPayments = SupplierPayment::with('supplier')->latest()->take(20)->get();
        $agentSettlements = AgentSettlement::with('agentPoint')->latest()->take(30)->get();

        $totalSales = (float) Order::where('status', '!=', 'cancelled')->sum('total_price');
        $totalSupplierPurchase = (float) $supplierSummaries->sum('total_supply_value');
        $totalSupplierPaid = (float) $supplierSummaries->sum('total_paid');
        $totalSupplierDue = (float) $supplierSummaries->sum('remaining_due');

        return view('admin.accounts.index', compact(
            'supplierSummaries', 'recentPayments', 'agentSettlements',
            'totalSales', 'totalSupplierPurchase', 'totalSupplierPaid', 'totalSupplierDue'
        ));
    }

    public function storeSupplierPayment(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'supplier_user_id' => ['required', 'exists:users,id'],
            'paid_amount' => ['required', 'numeric', 'min:1'],
            'payment_method' => ['required', 'string', 'max:50'],
            'transaction_reference' => ['nullable', 'string', 'max:120'],
            'payment_date' => ['nullable', 'date'],
        ]);

        $supplierUser = User::with('supplier')->findOrFail($data['supplier_user_id']);
        $supplier = $supplierUser->supplier ?: Supplier::create([
            'user_id' => $supplierUser->id,
            'supplier_code' => 'SUP-' . strtoupper(Str::random(6)),
            'company_name' => $supplierUser->business_name ?: $supplierUser->name,
            'contact_person' => $supplierUser->name,
            'phone' => $supplierUser->phone ?: '01700000000',
            'email' => $supplierUser->email,
            'approval_status' => 'approved',
            'approved_by' => $request->user()->id,
            'approved_at' => now(),
        ]);

        SupplierPayment::create([
            'supplier_id' => $supplier->id,
            'total_amount' => $data['paid_amount'],
            'paid_amount' => $data['paid_amount'],
            'remaining_amount' => 0,
            'payment_method' => $data['payment_method'],
            'transaction_reference' => $data['transaction_reference'] ?: ('SUP-PAY-' . strtoupper(Str::random(6))),
            'payment_date' => $data['payment_date'] ?: now()->toDateString(),
            'payment_status' => 'paid',
            'paid_by' => $request->user()->id,
        ]);

        return back()->with('success', "সাপ্লাইয়ার ({$supplier->company_name})-কে ৳" . number_format((float) $data['paid_amount'], 0) . ' পেমেন্ট রেকর্ড করা হয়েছে!');
    }

    public function approveSettlement(Request $request, AgentSettlement $settlement): RedirectResponse
    {
        $settlement->update([
            'status' => 'approved',
            'approved_by' => $request->user()->id,
        ]);

        return back()->with('success', 'এজেন্ট পয়েন্টের হিসাব এন্ট্রি অনুমোদিত হয়েছে!');
    }
}
