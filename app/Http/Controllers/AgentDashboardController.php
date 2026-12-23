<?php

namespace App\Http\Controllers;

use App\Models\AgentFoodDispatch;
use App\Models\AgentSettlement;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AgentDashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $agentPoint = $user->agentPoint;

        $orders = $agentPoint
            ? Order::with(['customer.card', 'food', 'payments'])
                ->where('agent_point_id', $agentPoint->id)
                ->latest()
                ->get()
            : collect();

        $dispatches = $agentPoint
            ? AgentFoodDispatch::with(['food.category', 'supplier'])
                ->where('agent_point_id', $agentPoint->id)
                ->latest()
                ->get()
            : collect();

        $settlements = $agentPoint
            ? AgentSettlement::where('agent_point_id', $agentPoint->id)->latest()->get()
            : collect();

        return view('agent.dashboard', compact('user', 'agentPoint', 'orders', 'dispatches', 'settlements'));
    }

    public function updateOrderStatus(Request $request, Order $order): RedirectResponse
    {
        $agentPoint = $request->user()->agentPoint;

        if (! $agentPoint || $order->agent_point_id !== $agentPoint->id) {
            abort(403);
        }

        $data = $request->validate([
            'status' => ['required', 'in:ready_at_agent,completed,cancelled'],
        ]);

        $order->update(['status' => $data['status']]);

        return back()->with('success', "অর্ডার ({$order->order_number}) স্ট্যাটাস আপডেট করা হয়েছে।");
    }

    public function receiveDispatch(Request $request, AgentFoodDispatch $dispatch): RedirectResponse
    {
        $agentPoint = $request->user()->agentPoint;

        if (! $agentPoint || $dispatch->agent_point_id !== $agentPoint->id) {
            abort(403);
        }

        $data = $request->validate([
            'received_quantity' => ['nullable', 'integer', 'min:1'],
            'agent_comment' => ['nullable', 'string', 'max:500'],
        ]);

        $dispatch->update([
            'status' => 'received_by_agent',
            'received_quantity' => $data['received_quantity'] ?? $dispatch->quantity,
            'agent_comment' => ! empty($data['agent_comment']) ? $data['agent_comment'] : 'হ্যাঁ, সব মাল সঠিকভাবে বুঝে পেয়েছি।',
            'received_by' => $request->user()->id,
            'received_at' => now(),
        ]);

        return back()->with('success', 'মাল বুঝে পাওয়ার কনফার্মেশন ও মেসেজ অ্যাডমিন এবং সাপ্লাইয়ারের কাছে পাঠানো হয়েছে!');
    }

    public function storeSettlement(Request $request): RedirectResponse
    {
        $agentPoint = $request->user()->agentPoint;
        abort_unless($agentPoint !== null, 403);

        $data = $request->validate([
            'settlement_date' => ['required', 'date'],
            'total_sales' => ['required', 'numeric', 'min:0'],
            'cash_collected' => ['required', 'numeric', 'min:0'],
            'online_collected' => ['nullable', 'numeric', 'min:0'],
            'deposited_amount' => ['nullable', 'numeric', 'min:0'],
        ]);

        $online = (float) ($data['online_collected'] ?? 0);
        $deposited = (float) ($data['deposited_amount'] ?? 0);
        $pending = max(0, (float) $data['cash_collected'] + $online - $deposited);

        AgentSettlement::create([
            'agent_point_id' => $agentPoint->id,
            'settlement_date' => $data['settlement_date'],
            'total_sales' => $data['total_sales'],
            'cash_collected' => $data['cash_collected'],
            'online_collected' => $online,
            'deposited_amount' => $deposited,
            'pending_amount' => $pending,
            'status' => 'pending',
        ]);

        return back()->with('success', 'এজেন্ট পয়েন্টের দৈনিক বিক্রয় ও হিসাব এন্ট্রি অ্যাডমিন প্যানেলে পাঠানো হয়েছে!');
    }
}
