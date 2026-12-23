@extends('layouts.app')

@section('title', 'কাস্টমার ড্যাশবোর্ড - ' . ($siteSettings['site_name'] ?? 'TISTA INTERNATIONAL'))

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-10">
    <!-- Customer Card Header -->
    <div class="bg-gradient-to-r from-[#064e2b] to-[#0a5c2e] text-white rounded-2xl p-6 shadow-lg border-2 border-amber-400/60 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <span class="text-xs uppercase tracking-wider text-amber-300 font-bold">কাস্টমার ও মেম্বার ড্যাশবোর্ড</span>
            <h1 class="text-2xl font-bold mt-1">স্বাগতম, {{ $user->name }}</h1>
            <p class="text-sm text-emerald-200 mt-1">ইউজার আইডি: <span class="font-mono font-semibold text-white">{{ $user->customer_uid }}</span> | ফোন: {{ $user->phone }}</p>
        </div>
        @if($user->card)
            <div class="bg-white/10 border border-amber-400/60 rounded-xl px-5 py-3 text-right">
                <div class="text-xs text-amber-300 uppercase font-bold">{{ $user->card->card_type }} কার্ড</div>
                <div class="font-mono text-lg font-bold tracking-wider text-white">{{ $user->card->card_number }}</div>
                <div class="text-xs text-emerald-200">মেয়াদ: {{ $user->card->valid_until }}</div>
            </div>
        @endif
    </div>

    <!-- Order Food Section -->
    <div>
        <h2 class="text-2xl font-bold text-[#064e2b] mb-4">খাদ্যপণ্য অর্ডার করুন (এজেন্ট পয়েন্ট সিলেক্ট করে)</h2>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($foods as $food)
                <div class="bg-white rounded-2xl border border-amber-200 shadow-sm overflow-hidden flex flex-col">
                    <div class="h-48 bg-amber-50/40 p-2">
                        @if($food->image)
                            <img src="{{ asset($food->image) }}" alt="{{ $food->name }}" class="w-full h-full object-contain rounded-xl">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-slate-400">ছবি নেই</div>
                        @endif
                    </div>
                    <div class="p-5 flex-1 flex flex-col justify-between">
                        <div>
                            <div class="flex items-start justify-between gap-2">
                                <h3 class="text-lg font-bold text-[#064e2b]">{{ $food->name }}</h3>
                                <span class="text-lg font-extrabold text-[#064e2b] whitespace-nowrap">৳{{ number_format($food->price, 0) }}</span>
                            </div>
                            @if($food->description)
                                <p class="text-sm text-slate-600 mt-1">{{ $food->description }}</p>
                            @endif
                        </div>

                        <form method="POST" action="{{ route('customer.orders.store') }}" class="mt-4 pt-4 border-t border-slate-100 space-y-3">
                            @csrf
                            <input type="hidden" name="food_id" value="{{ $food->id }}">

                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">এজেন্ট পয়েন্ট সিলেক্ট করুন *</label>
                                <select name="agent_point_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                                    <option value="">-- এজেন্ট পয়েন্ট বাছাই করুন --</option>
                                    @foreach($agentPoints as $point)
                                        <option value="{{ $point->id }}">{{ $point->name }} ({{ $point->location }})</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">পরিমাণ *</label>
                                    <input type="number" name="quantity" value="1" min="1" max="50" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">নোট (ঐচ্ছিক)</label>
                                    <input type="text" name="customer_note" placeholder="নোট" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                                </div>
                            </div>

                            <button type="submit" class="w-full py-2.5 rounded-xl bg-[#064e2b] hover:bg-[#0a5c2e] text-amber-300 text-sm font-bold transition">
                                অর্ডার কনফার্ম করুন
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-white p-8 rounded-2xl text-center text-slate-500 border border-slate-200">
                    বর্তমানে কোনো খাদ্যপণ্য অর্ডারের জন্য উপলব্ধ নেই।
                </div>
            @endforelse
        </div>
    </div>

    <!-- Gold & Membership Card Holder Benefits Application Forms -->
    <div id="apply-benefits" class="space-y-6">
        <div>
            <span class="text-xs font-bold uppercase text-amber-700">GOLD &amp; MEMBERSHIP BENEFITS</span>
            <h2 class="text-2xl font-extrabold text-[#064e2b]">বিনামূল্যে চিকিৎসা, শিক্ষা, স্কলারশিপ ও বিদেশে কর্মসংস্থানের আবেদন ফর্ম</h2>
        </div>

        <div class="grid lg:grid-cols-2 gap-6">
            <!-- Welfare / Medical / Education Application Form -->
            <div class="bg-white rounded-2xl border-2 border-emerald-200 shadow-sm p-6">
                <h3 class="text-lg font-bold text-[#064e2b] mb-1">১. বিনামূল্যে চিকিৎসা, শিক্ষা ও সামাজিক কল্যাণ আবেদন</h3>
                <p class="text-xs text-slate-500 mb-4">আপনার কার্ডের আওতায় চিকিৎসা, শিক্ষা, খাদ্য বা জরুরি সহায়তার জন্য আবেদন করুন।</p>

                <form method="POST" action="{{ route('customer.welfare.store') }}" class="space-y-3">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">সহায়তার ধরন *</label>
                        <select name="category_id" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                            <option value="">-- ক্যাটাগরি সিলেক্ট করুন --</option>
                            @foreach($welfareCategories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">আবেদনের বিষয় *</label>
                        <input type="text" name="application_title" required placeholder="যেমন: বিনামূল্যে চিকিৎসা সহায়তা / শিক্ষা বৃত্তি" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">প্রয়োজনীয় অর্থের পরিমাণ (৳, ঐচ্ছিক)</label>
                        <input type="number" name="requested_amount" min="0" value="0" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">বিস্তারিত বিবরণ *</label>
                        <textarea name="application_details" rows="3" required placeholder="আপনার প্রয়োজনের বিস্তারিত লিখুন..." class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"></textarea>
                    </div>
                    <button type="submit" class="w-full py-2.5 rounded-xl bg-[#064e2b] hover:bg-[#0a5c2e] text-amber-300 font-bold text-sm transition">
                        কল্যাণ আবেদন জমা দিন
                    </button>
                </form>
            </div>

            <!-- Overseas Employment / Scholarship / Visa Application Form -->
            <div class="bg-white rounded-2xl border-2 border-amber-300 shadow-sm p-6">
                <h3 class="text-lg font-bold text-[#064e2b] mb-1">২. বিদেশে কর্মসংস্থান, স্কলারশিপ ও ভিসা আবেদন (গোল্ড অফার)</h3>
                <p class="text-xs text-slate-500 mb-4">Work Permit, Student Visa, Scholarship, Visit Visa ও Air Ticketing সেবার জন্য আবেদন করুন।</p>

                <form method="POST" action="{{ route('customer.overseas.store') }}" class="space-y-3">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">সার্ভিস সিলেক্ট করুন *</label>
                        <select name="service_category_id" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                            <option value="">-- সার্ভিস বাছাই করুন --</option>
                            @foreach($serviceCategories as $scat)
                                <option value="{{ $scat->id }}">{{ $scat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="grid sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">গন্তব্য দেশ *</label>
                            <input type="text" name="destination_country" required placeholder="যেমন: Malaysia / UK / Canada" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">পাসপোর্ট নাম্বার (ঐচ্ছিক)</label>
                            <input type="text" name="passport_number" placeholder="A01234567" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm font-mono">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">বিস্তারিত তথ্য (শিক্ষাগত যোগ্যতা / কাজের অভিজ্ঞতা) *</label>
                        <textarea name="application_details" rows="3" required placeholder="আপনার শিক্ষাগত যোগ্যতা, অভিজ্ঞতা ও পছন্দের কোর্স/চাকরি লিখুন..." class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"></textarea>
                    </div>
                    <button type="submit" class="w-full py-2.5 rounded-xl gold-btn text-[#053b1f] font-extrabold text-sm shadow transition">
                        বিদেশ / স্কলারশিপ আবেদন জমা দিন
                    </button>
                </form>
            </div>
        </div>

        <!-- My Submitted Applications -->
        @if($welfareApplications->count() > 0 || $overseasApplications->count() > 0)
            <div class="grid lg:grid-cols-2 gap-6">
                <div class="bg-white rounded-2xl border border-slate-200 p-5">
                    <h4 class="font-bold text-[#064e2b] mb-3">আমার কল্যাণ/চিকিৎসা/শিক্ষা আবেদন</h4>
                    <div class="space-y-2 text-sm">
                        @forelse($welfareApplications as $wa)
                            <div class="p-3 rounded-xl bg-slate-50 border flex items-center justify-between">
                                <div>
                                    <div class="font-semibold">{{ $wa->application_title }}</div>
                                    <div class="text-xs text-slate-500">{{ $wa->application_number }} • {{ $wa->category?->name }}</div>
                                </div>
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">{{ $wa->application_status }}</span>
                            </div>
                        @empty
                            <p class="text-xs text-slate-400">কোনো আবেদন নেই।</p>
                        @endforelse
                    </div>
                </div>
                <div class="bg-white rounded-2xl border border-slate-200 p-5">
                    <h4 class="font-bold text-[#064e2b] mb-3">আমার বিদেশ/স্কলারশিপ আবেদন</h4>
                    <div class="space-y-2 text-sm">
                        @forelse($overseasApplications as $oa)
                            <div class="p-3 rounded-xl bg-slate-50 border flex items-center justify-between">
                                <div>
                                    <div class="font-semibold">{{ $oa->category?->name }} — {{ $oa->destination_country }}</div>
                                    <div class="text-xs text-slate-500">{{ $oa->application_number }}</div>
                                </div>
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-800">{{ $oa->status }}</span>
                            </div>
                        @empty
                            <p class="text-xs text-slate-400">কোনো আবেদন নেই।</p>
                        @endforelse
                    </div>
                </div>
            </div>
        @endif
    </div>

    <!-- Order History -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200">
            <h2 class="text-lg font-bold text-[#064e2b]">আমার অর্ডারসমূহ</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-600 uppercase text-xs">
                    <tr>
                        <th class="px-6 py-3">অর্ডার নং</th>
                        <th class="px-6 py-3">খাবার</th>
                        <th class="px-6 py-3">এজেন্ট পয়েন্ট</th>
                        <th class="px-6 py-3">পরিমাণ</th>
                        <th class="px-6 py-3">মোট টাকা</th>
                        <th class="px-6 py-3">স্ট্যাটাস</th>
                        <th class="px-6 py-3">তারিখ</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($orders as $order)
                        <tr>
                            <td class="px-6 py-3 font-mono font-semibold">{{ $order->order_number }}</td>
                            <td class="px-6 py-3 font-medium">{{ $order->food?->name }}</td>
                            <td class="px-6 py-3">
                                <div class="font-medium">{{ $order->agentPoint?->name }}</div>
                                <div class="text-xs text-slate-500">{{ $order->agentPoint?->location }}</div>
                            </td>
                            <td class="px-6 py-3">{{ $order->quantity }}</td>
                            <td class="px-6 py-3 font-bold text-emerald-700">৳{{ number_format($order->total_price, 0) }}</td>
                            <td class="px-6 py-3">
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold
                                    @if($order->status === 'completed') bg-emerald-100 text-emerald-800
                                    @elseif($order->status === 'ready_at_agent') bg-blue-100 text-blue-800
                                    @elseif($order->status === 'approved_by_admin') bg-indigo-100 text-indigo-800
                                    @elseif($order->status === 'cancelled') bg-red-100 text-red-800
                                    @else bg-amber-100 text-amber-800 @endif">
                                    {{ $order->status }}
                                </span>
                            </td>
                            <td class="px-6 py-3 text-slate-500">{{ $order->created_at->format('d M Y, h:i A') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-slate-500">আপনি এখনো কোনো অর্ডার করেননি।</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
