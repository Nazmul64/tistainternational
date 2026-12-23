@extends('layouts.admin')

@section('page_title', 'সকল কাস্টমার অর্ডার')

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-200 font-bold text-slate-900">কাস্টমার অর্ডার তালিকা ({{ $orders->count() }})</div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-xs text-slate-600 uppercase">
                <tr>
                    <th class="px-4 py-3">অর্ডার নং</th>
                    <th class="px-4 py-3">কাস্টমার ও কার্ড</th>
                    <th class="px-4 py-3">খাবার ও মূল্য</th>
                    <th class="px-4 py-3">নির্বাচিত এজেন্ট পয়েন্ট</th>
                    <th class="px-4 py-3">স্ট্যাটাস</th>
                    <th class="px-4 py-3">স্ট্যাটাস আপডেট</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($orders as $order)
                    <tr>
                        <td class="px-4 py-3 font-mono font-bold">{{ $order->order_number }}</td>
                        <td class="px-4 py-3">
                            <div class="font-medium">{{ $order->customer?->name }}</div>
                            <div class="text-xs text-slate-500">{{ $order->customer?->phone }} | কার্ড: {{ $order->customer?->card?->card_number ?? 'N/A' }}</div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="font-medium">{{ $order->food?->name }} &times; {{ $order->quantity }}</div>
                            <div class="text-xs font-bold text-emerald-700">মোট: ৳{{ number_format($order->total_price, 0) }}</div>
                            @if($order->advance_amount > 0)
                                <div class="text-[11px] text-amber-800 font-semibold">অ্যাডভান্স ({{ $order->advance_percentage }}%): ৳{{ number_format($order->advance_amount, 0) }} | বাকি: ৳{{ number_format($order->remaining_amount, 0) }}</div>
                            @endif
                            @if($pay = $order->payments->first())
                                <div class="text-[11px] text-slate-600 mt-0.5">
                                    {{ $pay->payment_method }} | সেন্ডার: {{ $pay->sender_number }} | TXN: <span class="font-mono font-bold">{{ $pay->transaction_id }}</span>
                                    @if($pay->payment_proof)
                                        <a href="{{ asset($pay->payment_proof) }}" target="_blank" class="text-blue-600 underline ml-1">স্ক্রিনশট</a>
                                    @endif
                                </div>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <div class="font-medium">{{ $order->agentPoint?->name }}</div>
                            <div class="text-xs text-slate-500">{{ $order->agentPoint?->location }}</div>
                        </td>
                        <td class="px-4 py-3">
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold
                                @if($order->status === 'completed') bg-emerald-100 text-emerald-800
                                @elseif($order->status === 'ready_at_agent') bg-blue-100 text-blue-800
                                @elseif($order->status === 'approved_by_admin') bg-indigo-100 text-indigo-800
                                @elseif($order->status === 'cancelled') bg-red-100 text-red-800
                                @else bg-amber-100 text-amber-800 @endif">
                                {{ $order->status }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <form method="POST" action="{{ route('admin.orders.status', $order) }}" class="flex items-center gap-2">
                                @csrf @method('PATCH')
                                <select name="status" class="rounded-lg border border-slate-300 px-2 py-1 text-xs">
                                    <option value="pending" @selected($order->status === 'pending')>Pending</option>
                                    <option value="approved_by_admin" @selected($order->status === 'approved_by_admin')>Approved by Admin</option>
                                    <option value="ready_at_agent" @selected($order->status === 'ready_at_agent')>Ready at Agent</option>
                                    <option value="completed" @selected($order->status === 'completed')>Completed</option>
                                    <option value="cancelled" @selected($order->status === 'cancelled')>Cancelled</option>
                                </select>
                                <button type="submit" class="px-3 py-1 rounded-lg bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold">সেভ</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-8 text-center text-slate-500">এখনো কোনো অর্ডার পাওয়া যায়নি।</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
