<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AgentFoodDispatch;
use App\Models\AgentPoint;
use App\Models\Card;
use App\Models\Food;
use App\Models\Order;
use App\Models\Package;
use App\Models\Slider;
use App\Models\User;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'packages' => Package::count(),
            'active_packages' => Package::where('is_active', true)->count(),
            'sliders' => Slider::where('is_active', true)->count(),
            'cards_total' => Card::count(),
            'cards_available' => Card::where('status', 'available')->count(),
            'cards_used' => Card::where('status', 'used')->count(),
            'customers' => User::where('role', 'customer')->count(),
            'suppliers' => User::where('role', 'supplier')->count(),
            'agent_points' => AgentPoint::count(),
            'pending_foods' => Food::where('approval_status', 'pending')->count(),
            'approved_foods' => Food::where('approval_status', 'approved')->count(),
            'total_orders' => Order::count(),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'dispatches' => AgentFoodDispatch::count(),
        ];

        $recentOrders = Order::with(['customer', 'food', 'agentPoint'])->latest()->take(6)->get();
        $pendingFoods = Food::with('supplier')->where('approval_status', 'pending')->latest()->take(6)->get();

        return view('admin.dashboard', compact('stats', 'recentOrders', 'pendingFoods'));
    }
}
