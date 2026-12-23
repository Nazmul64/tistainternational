<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(): View
    {
        $orders = Order::with(['customer.card', 'food', 'agentPoint', 'payments'])->latest()->get();

        return view('admin.orders.index', compact('orders'));
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,approved_by_admin,ready_at_agent,completed,cancelled'],
            'admin_note' => ['nullable', 'string', 'max:255'],
        ]);

        $order->update([
            'status' => $data['status'],
            'admin_note' => $data['admin_note'] ?? $order->admin_note,
        ]);

        return back()->with('success', "অর্ডার ({$order->order_number}) স্ট্যাটাস আপডেট হয়েছে।");
    }
}
