@extends('layouts.admin')

@section('page_title', 'অ্যাডমিন ড্যাশবোর্ড ওভারভিউ')

@section('content')
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
        <div class="text-xs text-slate-500">সক্রিয় প্যাকেজ কার্ড</div>
        <div class="text-2xl font-bold text-slate-900 mt-1">{{ $stats['active_packages'] }} / {{ $stats['packages'] }}</div>
    </div>
    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
        <div class="text-xs text-slate-500">অটো কার্ড (Available / Used)</div>
        <div class="text-2xl font-bold text-amber-600 mt-1">{{ $stats['cards_available'] }} / {{ $stats['cards_used'] }}</div>
    </div>
    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
        <div class="text-xs text-slate-500">এজেন্ট পয়েন্ট / কাস্টমার / সাপ্লাইয়ার</div>
        <div class="text-2xl font-bold text-emerald-700 mt-1">{{ $stats['agent_points'] }} / {{ $stats['customers'] }} / {{ $stats['suppliers'] }}</div>
    </div>
    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
        <div class="text-xs text-slate-500">পেন্ডিং খাবার / পেন্ডিং অর্ডার</div>
        <div class="text-2xl font-bold text-red-600 mt-1">{{ $stats['pending_foods'] }} / {{ $stats['pending_orders'] }}</div>
    </div>
</div>

<div class="grid lg:grid-cols-2 gap-6">
    <!-- Pending Supplier Foods -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
            <h2 class="font-bold text-slate-900">সাপ্লাইয়ারদের পেন্ডিং খাবার</h2>
            <a href="{{ route('admin.foods.index') }}" class="text-xs text-emerald-700 font-semibold hover:underline">সব দেখুন &rarr;</a>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse($pendingFoods as $food)
                <div class="p-4 flex items-center justify-between gap-3">
                    <div>
                        <div class="font-semibold text-slate-900">{{ $food->name }}</div>
                        <div class="text-xs text-slate-500">সাপ্লাইয়ার: {{ $food->supplier?->business_name ?: $food->supplier?->name }} | ৳{{ number_format($food->price, 0) }}</div>
                    </div>
                    <a href="{{ route('admin.foods.index') }}" class="px-3 py-1.5 rounded-lg bg-amber-500 text-slate-950 text-xs font-semibold">রিভিউ করুন</a>
                </div>
            @empty
                <div class="p-6 text-center text-sm text-slate-500">কোনো পেন্ডিং খাবার নেই।</div>
            @endforelse
        </div>
    </div>

    <!-- Recent Orders -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
            <h2 class="font-bold text-slate-900">সাম্প্রতিক কাস্টমার অর্ডার</h2>
            <a href="{{ route('admin.orders.index') }}" class="text-xs text-emerald-700 font-semibold hover:underline">সব দেখুন &rarr;</a>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse($recentOrders as $order)
                <div class="p-4 flex items-center justify-between gap-3 text-sm">
                    <div>
                        <div class="font-semibold">{{ $order->order_number }} — {{ $order->food?->name }} ({{ $order->quantity }}টি)</div>
                        <div class="text-xs text-slate-500">কাস্টমার: {{ $order->customer?->name }} | এজেন্ট: {{ $order->agentPoint?->name }}</div>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">{{ $order->status }}</span>
                </div>
            @empty
                <div class="p-6 text-center text-sm text-slate-500">এখনো কোনো অর্ডার আসেনি।</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
