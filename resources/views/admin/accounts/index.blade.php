@extends('layouts.admin')

@section('page_title', 'সাপ্লাইয়ার ও এজেন্ট পয়েন্ট হিসাব-নিকাশ (Accounts & Ledger)')

@section('content')
<!-- Financial Summary Cards -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
        <div class="text-xs text-slate-500">মোট সাপ্লাইয়ার ক্রয় (অনুমোদিত)</div>
        <div class="text-2xl font-extrabold text-[#064e2b] mt-1">৳{{ number_format($totalSupplierPurchase, 0) }}</div>
    </div>
    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
        <div class="text-xs text-slate-500">সাপ্লাইয়ারকে পরিশোধিত (Paid)</div>
        <div class="text-2xl font-extrabold text-emerald-700 mt-1">৳{{ number_format($totalSupplierPaid, 0) }}</div>
    </div>
    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
        <div class="text-xs text-slate-500">সাপ্লাইয়ার বাকি (Due)</div>
        <div class="text-2xl font-extrabold text-red-600 mt-1">৳{{ number_format($totalSupplierDue, 0) }}</div>
    </div>
    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
        <div class="text-xs text-slate-500">মোট কাস্টমার বিক্রয়</div>
        <div class="text-2xl font-extrabold text-amber-600 mt-1">৳{{ number_format($totalSales, 0) }}</div>
    </div>
</div>

<div class="grid lg:grid-cols-3 gap-6">
    <!-- Record Supplier Payment -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
        <h2 class="font-bold text-[#064e2b] mb-3">সাপ্লাইয়ারকে পেমেন্ট এন্ট্রি করুন</h2>
        <form method="POST" action="{{ route('admin.accounts.supplier-payments.store') }}" class="space-y-3">
            @csrf
            <div>
                <label class="block text-xs font-semibold mb-1">সাপ্লাইয়ার সিলেক্ট করুন *</label>
                <select name="supplier_user_id" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    <option value="">-- সাপ্লাইয়ার বাছাই করুন --</option>
                    @foreach($supplierSummaries as $row)
                        <option value="{{ $row['user']->id }}">{{ $row['user']->business_name ?: $row['user']->name }} (বাকি: ৳{{ number_format($row['remaining_due'], 0) }})</option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold mb-1">পরিমাণ (৳) *</label>
                    <input type="number" name="paid_amount" min="1" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1">পেমেন্ট মাধ্যম *</label>
                    <select name="payment_method" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                        <option value="Bank Transfer">Bank Transfer</option>
                        <option value="Cash">Cash</option>
                        <option value="bKash">bKash</option>
                        <option value="Nagad">Nagad</option>
                    </select>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold mb-1">রেফারেন্স / TXN</label>
                    <input type="text" name="transaction_reference" placeholder="ঐচ্ছিক" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1">তারিখ</label>
                    <input type="date" name="payment_date" value="{{ date('Y-m-d') }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
            </div>
            <button type="submit" class="w-full py-2.5 rounded-xl bg-[#064e2b] hover:bg-[#0a5c2e] text-amber-300 font-bold text-sm">পেমেন্ট সেভ করুন</button>
        </form>
    </div>

    <!-- Supplier-wise Ledger -->
    <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200 font-bold text-[#064e2b]">সাপ্লাইয়ার ভিত্তিক ক্রয়, পেমেন্ট ও বাকি হিসাব</div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-xs text-slate-600 uppercase">
                    <tr>
                        <th class="px-4 py-3">সাপ্লাইয়ার</th>
                        <th class="px-4 py-3">অনুমোদিত মাল</th>
                        <th class="px-4 py-3">মোট মূল্য</th>
                        <th class="px-4 py-3">পরিশোধিত</th>
                        <th class="px-4 py-3">বাকি (Due)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($supplierSummaries as $row)
                        <tr>
                            <td class="px-4 py-3 font-bold">{{ $row['user']->business_name ?: $row['user']->name }}</td>
                            <td class="px-4 py-3">{{ $row['approved_count'] }} টি</td>
                            <td class="px-4 py-3 font-bold text-slate-900">৳{{ number_format($row['total_supply_value'], 0) }}</td>
                            <td class="px-4 py-3 font-bold text-emerald-700">৳{{ number_format($row['total_paid'], 0) }}</td>
                            <td class="px-4 py-3 font-bold text-red-600">৳{{ number_format($row['remaining_due'], 0) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-6 text-center text-slate-500">কোনো সাপ্লাইয়ার নেই।</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Agent Point Daily Sales & Entries -->
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-200 font-bold text-[#064e2b]">এজেন্ট পয়েন্ট থেকে পাঠানো দৈনিক বিক্রয় ও হিসাব এন্ট্রি</div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-xs text-slate-600 uppercase">
                <tr>
                    <th class="px-4 py-3">তারিখ</th>
                    <th class="px-4 py-3">এজেন্ট পয়েন্ট</th>
                    <th class="px-4 py-3">মোট বিক্রয়</th>
                    <th class="px-4 py-3">নগদ / অনলাইন</th>
                    <th class="px-4 py-3">জমা / বাকি</th>
                    <th class="px-4 py-3">স্ট্যাটাস</th>
                    <th class="px-4 py-3">অ্যাকশন</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($agentSettlements as $st)
                    <tr>
                        <td class="px-4 py-3 text-xs">{{ $st->settlement_date }}</td>
                        <td class="px-4 py-3 font-bold">{{ $st->agentPoint?->name }}</td>
                        <td class="px-4 py-3 font-bold text-[#064e2b]">৳{{ number_format($st->total_sales, 0) }}</td>
                        <td class="px-4 py-3 text-xs">ক্যাশ: ৳{{ number_format($st->cash_collected, 0) }} | অনলাইন: ৳{{ number_format($st->online_collected, 0) }}</td>
                        <td class="px-4 py-3 text-xs">জমা: ৳{{ number_format($st->deposited_amount, 0) }} | বাকি: <span class="text-red-600 font-bold">৳{{ number_format($st->pending_amount, 0) }}</span></td>
                        <td class="px-4 py-3">
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $st->status === 'approved' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                {{ $st->status }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            @if($st->status !== 'approved')
                                <form method="POST" action="{{ route('admin.accounts.settlements.approve', $st) }}">
                                    @csrf @method('PATCH')
                                    <button class="px-3 py-1 rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-semibold">এপ্রুভ করুন</button>
                                </form>
                            @else
                                <span class="text-xs text-emerald-700 font-semibold">অনুমোদিত</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-4 py-8 text-center text-slate-500">এজেন্ট পয়েন্ট থেকে এখনো কোনো হিসাব এন্ট্রি আসেনি।</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
