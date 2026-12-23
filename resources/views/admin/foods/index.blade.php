@extends('layouts.admin')

@section('page_title', 'খাবার অনুমোদন (Supplier Approval) ও এজেন্ট পয়েন্টে পাঠানো')

@section('content')
<!-- Add Food Directly -->
<div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
    <h2 class="font-bold text-slate-900 mb-4">অ্যাডমিন থেকে সরাসরি নতুন খাবার যুক্ত করুন</h2>
    <form method="POST" action="{{ route('admin.foods.store') }}" enctype="multipart/form-data" class="grid md:grid-cols-5 gap-3 items-end">
        @csrf
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">খাবারের নাম *</label>
            <input type="text" name="name" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">প্রাইস (৳) *</label>
            <input type="number" name="price" min="1" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">স্টক *</label>
            <input type="number" name="stock_quantity" value="25" min="1" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">ছবি *</label>
            <input type="file" name="image" accept="image/*" required class="w-full rounded-xl border border-slate-300 px-3 py-1.5 text-xs">
        </div>
        <div>
            <button type="submit" class="w-full py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-sm">খাবার যোগ করুন</button>
        </div>
    </form>
</div>

<!-- All Foods (Supplier Submissions & Approved) -->
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-200 font-bold text-slate-900">সাপ্লাইয়ার ও অ্যাডমিনের সকল খাবার</div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-xs text-slate-600 uppercase">
                <tr>
                    <th class="px-4 py-3">খাবার</th>
                    <th class="px-4 py-3">সাপ্লাইয়ার</th>
                    <th class="px-4 py-3">প্রাইস / স্টক</th>
                    <th class="px-4 py-3">স্ট্যাটাস</th>
                    <th class="px-4 py-3">এপ্রুভ ও এজেন্ট পয়েন্টে পাঠান</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($foods as $food)
                    <tr>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                @if($food->image)
                                    <img src="{{ asset($food->image) }}" class="w-12 h-12 rounded-lg object-cover border">
                                @endif
                                <div>
                                    <div class="font-bold text-slate-900">{{ $food->name }}</div>
                                    @if($food->category)
                                        <span class="inline-block px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 text-[11px] font-semibold">{{ $food->category->name_bn ?: $food->category->name }}</span>
                                    @endif
                                    @if($food->supply_date)
                                        <div class="text-[11px] text-slate-500 mt-0.5">তারিখ: {{ $food->supply_date->format('d M Y') }} ({{ $food->supply_day }})</div>
                                    @endif
                                    <div class="text-xs text-slate-500">{{ \Illuminate\Support\Str::limit($food->description, 40) }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-xs">{{ $food->supplier?->business_name ?: ($food->supplier?->name ?? 'Admin') }}</td>
                        <td class="px-4 py-3">
                            <div class="font-bold text-emerald-700">৳{{ number_format($food->price, 0) }}</div>
                            <div class="text-xs text-slate-500">স্টক: {{ $food->stock_quantity }} {{ $food->unit ?: 'KG' }}</div>
                        </td>
                        <td class="px-4 py-3">
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold
                                @if($food->approval_status === 'approved') bg-emerald-100 text-emerald-800
                                @elseif($food->approval_status === 'rejected') bg-red-100 text-red-800
                                @else bg-amber-100 text-amber-800 @endif">
                                {{ $food->approval_status }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            @if($food->approval_status === 'pending')
                                <form method="POST" action="{{ route('admin.foods.approve', $food) }}" class="flex flex-wrap items-center gap-2">
                                    @csrf @method('PATCH')
                                    <select name="agent_point_id" class="rounded-lg border border-slate-300 px-2 py-1 text-xs">
                                        <option value="">(ঐচ্ছিক) এজেন্ট পয়েন্টে পাঠান</option>
                                        @foreach($agentPoints as $point)
                                            <option value="{{ $point->id }}">{{ $point->name }}</option>
                                        @endforeach
                                    </select>
                                    <input type="number" name="dispatch_quantity" value="{{ $food->stock_quantity }}" min="1" class="w-16 rounded-lg border border-slate-300 px-2 py-1 text-xs">
                                    <input type="text" name="vehicle_info" placeholder="গাড়ি/ট্রাক নং" class="w-28 rounded-lg border border-slate-300 px-2 py-1 text-xs">
                                    <button type="submit" class="px-3 py-1 rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-semibold">এপ্রুভ ও পাঠান</button>
                                </form>
                                <form method="POST" action="{{ route('admin.foods.reject', $food) }}" class="mt-1">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="px-2.5 py-1 rounded-lg bg-red-100 hover:bg-red-200 text-red-700 text-xs font-semibold">রিজেক্ট</button>
                                </form>
                            @elseif($food->approval_status === 'approved')
                                <form method="POST" action="{{ route('admin.foods.dispatch', $food) }}" class="flex flex-wrap items-center gap-2">
                                    @csrf
                                    <select name="agent_point_id" required class="rounded-lg border border-slate-300 px-2 py-1 text-xs">
                                        <option value="">এজেন্ট পয়েন্ট বাছাই করুন</option>
                                        @foreach($agentPoints as $point)
                                            <option value="{{ $point->id }}">{{ $point->name }}</option>
                                        @endforeach
                                    </select>
                                    <input type="number" name="quantity" value="10" min="1" required class="w-16 rounded-lg border border-slate-300 px-2 py-1 text-xs">
                                    <input type="text" name="vehicle_info" placeholder="গাড়ি নং" class="w-28 rounded-lg border border-slate-300 px-2 py-1 text-xs">
                                    <button type="submit" class="px-3 py-1 rounded-lg bg-amber-500 hover:bg-amber-400 text-slate-950 text-xs font-semibold">এজেন্টে পাঠান</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">কোনো খাবার পাওয়া যায়নি।</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Dispatch History -->
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-200 font-bold text-slate-900">এজেন্ট পয়েন্টে পাঠানো খাবারের ইতিহাস</div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-xs text-slate-600 uppercase">
                <tr>
                    <th class="px-4 py-3">খাবার ও গাড়ি</th>
                    <th class="px-4 py-3">এজেন্ট পয়েন্ট</th>
                    <th class="px-4 py-3">পাঠানো / প্রাপ্ত</th>
                    <th class="px-4 py-3">স্ট্যাটাস ও এজেন্ট মেসেজ</th>
                    <th class="px-4 py-3">সময়</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($dispatches as $dispatch)
                    <tr>
                        <td class="px-4 py-3">
                            <div class="font-medium">{{ $dispatch->food?->name }}</div>
                            @if($dispatch->vehicle_info)
                                <div class="text-xs text-slate-500">গাড়ি: {{ $dispatch->vehicle_info }}</div>
                            @endif
                        </td>
                        <td class="px-4 py-3">{{ $dispatch->agentPoint?->name }} ({{ $dispatch->agentPoint?->location }})</td>
                        <td class="px-4 py-3 font-bold">{{ $dispatch->quantity }} / {{ $dispatch->received_quantity ?? 'পেন্ডিং' }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $dispatch->status === 'received_by_agent' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                {{ $dispatch->status === 'received_by_agent' ? 'মাল বুঝে পেয়েছে' : 'পেন্ডিং (গাড়িতে)' }}
                            </span>
                            @if($dispatch->agent_comment)
                                <div class="text-xs text-emerald-800 font-medium mt-1">💬 {{ $dispatch->agent_comment }}</div>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-xs text-slate-500">{{ $dispatch->created_at->format('d M Y, h:i A') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-6 text-center text-slate-500">এখনো কোনো ডিসপ্যাচ হয়নি।</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
