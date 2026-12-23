@extends('layouts.app')

@section('title', 'এজেন্ট পয়েন্ট ড্যাশবোর্ড - ' . ($siteSettings['site_name'] ?? 'TISTA INTERNATIONAL'))

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    <div class="bg-gradient-to-r from-[#064e2b] to-[#0a5c2e] text-white rounded-2xl p-6 shadow-lg border-2 border-amber-400/60 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <span class="text-xs uppercase font-bold tracking-wider text-amber-300">এজেন্ট পয়েন্ট ড্যাশবোর্ড</span>
            <h1 class="text-2xl font-bold mt-1">{{ $agentPoint?->name ?? $user->name }}</h1>
            <p class="text-sm text-emerald-200 mt-1">লোকেশন: {{ $agentPoint?->location ?? 'N/A' }} | ইমেইল: {{ $user->email }}</p>
        </div>
        <div class="flex gap-3 text-center">
            <div class="bg-white/10 px-4 py-2.5 rounded-xl">
                <div class="text-xl font-bold text-amber-300">{{ $orders->count() }}</div>
                <div class="text-xs text-emerald-200">কাস্টমার অর্ডার</div>
            </div>
            <div class="bg-white/10 px-4 py-2.5 rounded-xl">
                <div class="text-xl font-bold text-emerald-300">{{ $dispatches->where('status', 'sent_to_agent')->count() }}</div>
                <div class="text-xs text-emerald-200">পেন্ডিং মাল</div>
            </div>
            <div class="bg-white/10 px-4 py-2.5 rounded-xl">
                <div class="text-xl font-bold text-white">{{ $settlements->count() }}</div>
                <div class="text-xs text-emerald-200">হিসাব এন্ট্রি</div>
            </div>
        </div>
    </div>

    <!-- Incoming Dispatches from Admin (with Receive + Comment to Admin & Supplier!) -->
    <div class="bg-white rounded-2xl border-2 border-amber-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 bg-amber-50/50">
            <h2 class="text-lg font-bold text-[#064e2b]">গাড়িতে পাঠানো মাল রিসিভ করুন (অ্যাডমিন ও সাপ্লাইয়ার মেসেজসহ)</h2>
            <p class="text-xs text-slate-600">মাল হাতে পাওয়ার পর প্রাপ্ত পরিমাণ ও কমেন্ট লিখে এপ্রুভ করলে অ্যাডমিন ও সাপ্লাইয়ার—উভয়েই মেসেজটি দেখতে পাবেন।</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-xs text-slate-600 uppercase">
                    <tr>
                        <th class="px-4 py-3">মাল ও গাড়ির তথ্য</th>
                        <th class="px-4 py-3">সাপ্লাইয়ার</th>
                        <th class="px-4 py-3">পাঠানো পরিমাণ</th>
                        <th class="px-4 py-3">স্ট্যাটাস</th>
                        <th class="px-4 py-3">মাল বুঝে পাওয়ার কমেন্ট ও এপ্রুভ</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($dispatches as $dispatch)
                        <tr>
                            <td class="px-4 py-3">
                                <div class="font-bold text-slate-900">{{ $dispatch->food?->name }}</div>
                                @if($dispatch->vehicle_info)
                                    <div class="text-xs text-slate-500">গাড়ি: {{ $dispatch->vehicle_info }}</div>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-xs">{{ $dispatch->supplier?->business_name ?: ($dispatch->supplier?->name ?? 'Admin') }}</td>
                            <td class="px-4 py-3 font-bold text-[#064e2b]">{{ $dispatch->quantity }} {{ $dispatch->food?->unit ?: '' }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $dispatch->status === 'received_by_agent' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                    {{ $dispatch->status === 'received_by_agent' ? 'রিসিভ সম্পন্ন' : 'পেন্ডিং' }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                @if($dispatch->status !== 'received_by_agent')
                                    <form method="POST" action="{{ route('agent.dispatches.receive', $dispatch) }}" class="flex flex-wrap items-center gap-2">
                                        @csrf @method('PATCH')
                                        <input type="number" name="received_quantity" value="{{ $dispatch->quantity }}" min="1" class="w-16 rounded-lg border border-slate-300 px-2 py-1 text-xs" title="প্রাপ্ত পরিমাণ">
                                        <input type="text" name="agent_comment" required placeholder="যেমন: হ্যাঁ, সব মাল বুইঝা পাইছি" class="w-52 rounded-lg border border-slate-300 px-2.5 py-1 text-xs">
                                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-[#064e2b] hover:bg-[#0a5c2e] text-amber-300 text-xs font-bold">মাল বুঝে পেয়েছি</button>
                                    </form>
                                @else
                                    <div class="text-xs text-emerald-800 font-semibold">✔ প্রাপ্ত: {{ $dispatch->received_quantity ?? $dispatch->quantity }}</div>
                                    @if($dispatch->agent_comment)
                                        <div class="text-xs text-slate-600 mt-0.5">💬 {{ $dispatch->agent_comment }}</div>
                                    @endif
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">কোনো মাল এখনো আসেনি।</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Agent Daily Sales / Settlement Entry to Admin -->
    <div class="grid lg:grid-cols-3 gap-6">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
            <h2 class="text-lg font-bold text-[#064e2b] mb-1">দৈনিক বিক্রয় ও হিসাব এন্ট্রি (অ্যাডমিনে যাবে)</h2>
            <p class="text-xs text-slate-500 mb-4">আপনার এজেন্ট পয়েন্টের বিক্রয়, ক্যাশ কালেকশন ও জমার হিসাব এখান থেকে এন্ট্রি করুন।</p>
            <form method="POST" action="{{ route('agent.settlements.store') }}" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-semibold mb-1">তারিখ *</label>
                    <input type="date" name="settlement_date" value="{{ date('Y-m-d') }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold mb-1">মোট বিক্রয় (৳) *</label>
                        <input type="number" name="total_sales" min="0" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1">নগদ আদায় (৳) *</label>
                        <input type="number" name="cash_collected" min="0" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold mb-1">অনলাইন আদায় (৳)</label>
                        <input type="number" name="online_collected" value="0" min="0" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1">অ্যাডমিনে জমা (৳)</label>
                        <input type="number" name="deposited_amount" value="0" min="0" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    </div>
                </div>
                <button type="submit" class="w-full py-2.5 rounded-xl bg-[#064e2b] hover:bg-[#0a5c2e] text-amber-300 font-bold text-sm">অ্যাডমিন প্যানেলে জমা দিন</button>
            </form>
        </div>

        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200 font-bold text-[#064e2b]">আমার হিসাব এন্ট্রি হিস্ট্রি</div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 text-xs text-slate-600 uppercase">
                        <tr>
                            <th class="px-4 py-3">তারিখ</th>
                            <th class="px-4 py-3">মোট বিক্রয়</th>
                            <th class="px-4 py-3">নগদ / অনলাইন</th>
                            <th class="px-4 py-3">জমা / বাকি</th>
                            <th class="px-4 py-3">অ্যাডমিন স্ট্যাটাস</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($settlements as $st)
                            <tr>
                                <td class="px-4 py-3 text-xs">{{ $st->settlement_date }}</td>
                                <td class="px-4 py-3 font-bold text-[#064e2b]">৳{{ number_format($st->total_sales, 0) }}</td>
                                <td class="px-4 py-3 text-xs">৳{{ number_format($st->cash_collected, 0) }} / ৳{{ number_format($st->online_collected, 0) }}</td>
                                <td class="px-4 py-3 text-xs">জমা: ৳{{ number_format($st->deposited_amount, 0) }} | বাকি: ৳{{ number_format($st->pending_amount, 0) }}</td>
                                <td class="px-4 py-3">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $st->status === 'approved' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                        {{ $st->status }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-4 py-6 text-center text-slate-500">এখনো কোনো হিসাব এন্ট্রি দেওয়া হয়নি।</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Incoming Customer Orders -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200">
            <h2 class="text-lg font-bold text-[#064e2b]">এই এজেন্ট পয়েন্টের কাস্টমার অর্ডারসমূহ</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-xs text-slate-600 uppercase">
                    <tr>
                        <th class="px-4 py-3">অর্ডার নং</th>
                        <th class="px-4 py-3">কাস্টমার ও কার্ড</th>
                        <th class="px-4 py-3">খাবার</th>
                        <th class="px-4 py-3">পরিমাণ ও মোট</th>
                        <th class="px-4 py-3">স্ট্যাটাস</th>
                        <th class="px-4 py-3">অ্যাকশন</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($orders as $order)
                        <tr>
                            <td class="px-4 py-3 font-mono font-semibold">{{ $order->order_number }}</td>
                            <td class="px-4 py-3">
                                <div class="font-medium">{{ $order->customer?->name }}</div>
                                <div class="text-xs text-slate-500">{{ $order->customer?->phone }} | কার্ড: {{ $order->customer?->card?->card_number ?? 'N/A' }}</div>
                            </td>
                            <td class="px-4 py-3 font-medium">{{ $order->food?->name }}</td>
                            <td class="px-4 py-3">
                                <div class="font-bold">{{ $order->quantity }}টি (৳{{ number_format($order->total_price, 0) }})</div>
                                @if($order->advance_amount > 0)
                                    <div class="text-[11px] text-amber-800 font-semibold">অ্যাডভান্স: ৳{{ number_format($order->advance_amount, 0) }} | বাকি: ৳{{ number_format($order->remaining_amount, 0) }}</div>
                                @endif
                                @if($pay = $order->payments->first())
                                    <div class="text-[11px] text-slate-500">{{ $pay->payment_method }} | TXN: {{ $pay->transaction_id }}</div>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold
                                    @if($order->status === 'completed') bg-emerald-100 text-emerald-800
                                    @elseif($order->status === 'ready_at_agent') bg-blue-100 text-blue-800
                                    @else bg-amber-100 text-amber-800 @endif">
                                    {{ $order->status }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <form method="POST" action="{{ route('agent.orders.status', $order) }}" class="flex items-center gap-2">
                                    @csrf @method('PATCH')
                                    <select name="status" class="rounded-lg border border-slate-300 px-2 py-1 text-xs">
                                        <option value="ready_at_agent" @selected($order->status === 'ready_at_agent')>পিকআপের জন্য প্রস্তুত</option>
                                        <option value="completed" @selected($order->status === 'completed')>ডেলিভারি সম্পন্ন</option>
                                        <option value="cancelled" @selected($order->status === 'cancelled')>বাতিল</option>
                                    </select>
                                    <button type="submit" class="px-3 py-1 rounded-lg bg-[#064e2b] text-amber-300 text-xs font-semibold">আপডেট</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-8 text-center text-slate-500">কোনো কাস্টমার অর্ডার এখনো আসেনি।</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
