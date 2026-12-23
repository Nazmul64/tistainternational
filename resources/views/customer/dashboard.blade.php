@extends('layouts.app')

@section('title', 'কাস্টমার ড্যাশবোর্ড - ' . ($siteSettings['site_name'] ?? 'TISTA INTERNATIONAL'))

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-10">
    <!-- Customer Profile & Purchased Card Header -->
    <div class="bg-gradient-to-r from-[#064e2b] to-[#0a5c2e] text-white rounded-2xl p-6 shadow-lg border-2 border-amber-400/60 flex flex-col lg:flex-row lg:items-center justify-between gap-5">
        <div class="flex items-center gap-4">
            <div class="relative flex-shrink-0">
                @if($user->profile_picture)
                    <img src="{{ asset($user->profile_picture) }}" alt="{{ $user->name }}" class="w-16 h-16 sm:w-20 sm:h-20 rounded-full object-cover border-2 border-amber-300 shadow-lg">
                @else
                    <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-full bg-amber-400 text-[#053b1f] font-extrabold text-2xl flex items-center justify-center border-2 border-white shadow-lg">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                @endif
            </div>
            <div>
                <span class="text-xs uppercase tracking-wider text-amber-300 font-bold">কাস্টমার ও মেম্বার ড্যাশবোর্ড</span>
                <h1 class="text-xl sm:text-2xl font-bold mt-0.5">স্বাগতম, {{ $user->name }}</h1>
                <p class="text-xs sm:text-sm text-emerald-200 mt-0.5">আইডি: <span class="font-mono font-semibold text-white">{{ $user->customer_uid }}</span> | ফোন: {{ $user->phone }}</p>
                <form method="POST" action="{{ route('customer.profile-picture.update') }}" enctype="multipart/form-data" class="mt-2 flex flex-wrap items-center gap-2">
                    @csrf
                    <label class="cursor-pointer px-3 py-1 rounded-lg bg-white/15 hover:bg-white/25 text-white text-xs font-semibold transition">
                        প্রোফাইল পিকচার পরিবর্তন
                        <input type="file" name="profile_picture" accept="image/*" required onchange="this.form.submit()" class="hidden">
                    </label>
                </form>
            </div>
        </div>
        @if($user->card)
            <div class="bg-white/10 border border-amber-400/60 rounded-xl px-5 py-3.5 text-left sm:text-right">
                <div class="text-xs text-amber-300 uppercase font-bold">{{ $user->card->card_type }} কার্ড</div>
                <div class="font-mono text-lg font-bold tracking-wider text-white">{{ $user->card->card_number }}</div>
                <div class="text-base font-extrabold text-amber-300 mt-0.5">কার্ড মূল্য: ৳{{ number_format($user->card->price > 0 ? $user->card->price : ($user->card->package?->price ?? 0), 0) }}</div>
                <div class="text-[11px] text-emerald-200">মেয়াদ: {{ $user->card->valid_until }} • <span class="text-amber-200 font-semibold">উইথড্রযোগ্য নয়</span></div>
            </div>
        @endif
    </div>

    <!-- Order Food Section (With Advance Payment Popup Modal) -->
    <div>
        <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
            <h2 class="text-2xl font-bold text-[#064e2b]">খাদ্যপণ্য অর্ডার করুন (এজেন্ট পয়েন্ট সিলেক্ট করে)</h2>
            <span class="px-3 py-1 rounded-full bg-amber-100 border border-amber-300 text-amber-900 text-xs font-bold">
                অর্ডার অ্যাডভান্স পেমেন্ট: {{ $advancePercentage }}%
            </span>
        </div>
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
                            <p class="text-xs text-amber-800 font-semibold mt-2">
                                অ্যাডভান্স ({{ $advancePercentage }}%): ৳{{ number_format($food->price * ($advancePercentage / 100), 0) }}
                            </p>
                        </div>

                        @php
                            $foodOrderPayload = ['id' => $food->id, 'name' => $food->name, 'price' => (float) $food->price];
                        @endphp
                        <button type="button"
                            onclick='openOrderModal(@json($foodOrderPayload))'
                            class="w-full mt-4 py-2.5 rounded-xl bg-[#064e2b] hover:bg-[#0a5c2e] text-white text-sm font-bold shadow transition">
                            অর্ডার করুন
                        </button>
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-white p-8 rounded-2xl text-center text-slate-500 border border-slate-200">
                    বর্তমানে কোনো খাদ্যপণ্য অর্ডারের জন্য উপলব্ধ নেই।
                </div>
            @endforelse
        </div>
    </div>

    <!-- Order & Advance Payment Popup Modal -->
    <div id="order-payment-modal" class="fixed inset-0 z-50 bg-black/70 hidden items-center justify-center p-4">
        <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl max-h-[92vh] overflow-y-auto border-2 border-amber-400">
            <div class="flex items-center justify-between border-b pb-3 mb-4">
                <div>
                    <h3 id="om-food-name" class="font-extrabold text-lg text-[#064e2b]">খাবার অর্ডার</h3>
                    <p class="text-xs text-slate-500">একক মূল্য: <span id="om-unit-price" class="font-bold text-[#064e2b]">৳0</span></p>
                </div>
                <button type="button" onclick="closeOrderModal()" class="text-slate-400 hover:text-slate-700 text-2xl">&times;</button>
            </div>

            <form method="POST" action="{{ route('customer.orders.store') }}" enctype="multipart/form-data" class="space-y-3.5">
                @csrf
                <input type="hidden" id="om-food-id" name="food_id">

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">পরিমাণ *</label>
                        <input type="number" id="om-qty" name="quantity" value="1" min="1" max="50" required oninput="recalcAdvance()"
                            class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm font-bold">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">এজেন্ট পয়েন্ট সিলেক্ট করুন *</label>
                        <select name="agent_point_id" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                            <option value="">-- এজেন্ট পয়েন্ট --</option>
                            @foreach($agentPoints as $point)
                                <option value="{{ $point->id }}">{{ $point->name }} ({{ $point->location }})</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Dynamic Advance Payment Breakdown -->
                <div class="bg-amber-50 border-2 border-amber-300 rounded-xl p-3.5 space-y-1 text-sm">
                    <div class="flex justify-between">
                        <span class="text-slate-600">মোট মূল্য:</span>
                        <span id="om-total" class="font-bold text-slate-900">৳0</span>
                    </div>
                    <div class="flex justify-between text-[#064e2b] font-extrabold">
                        <span>অ্যাডভান্স পেমেন্ট করতে হবে ({{ $advancePercentage }}%):</span>
                        <span id="om-advance">৳0</span>
                    </div>
                    <div class="flex justify-between text-xs text-slate-600 pt-1 border-t border-amber-200">
                        <span>বাকি টাকা (এজেন্ট পয়েন্টে দেবেন):</span>
                        <span id="om-remaining" class="font-bold">৳0</span>
                    </div>
                </div>

                <!-- Payment Method Dropdown (from Admin Settings) -->
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">পেমেন্ট মেথড সিলেক্ট করুন *</label>
                    <select id="om-payment-method" name="payment_method_id" required onchange="showPaymentNumber()"
                        class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                        <option value="">-- বিকাশ / নগদ / পেমেন্ট মেথড বাছাই করুন --</option>
                        @foreach($paymentMethods as $pm)
                            <option value="{{ $pm->id }}"
                                data-number="{{ $pm->account_number }}"
                                data-type="{{ $pm->account_type }}"
                                data-instruction="{{ $pm->instruction }}">
                                {{ $pm->name }} ({{ $pm->account_type }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Dynamic Payment Number Box -->
                <div id="om-number-box" class="hidden bg-emerald-50 border border-emerald-400 rounded-xl p-3 text-sm">
                    <div class="text-xs text-emerald-800 font-semibold">এই নাম্বারে অ্যাডভান্স টাকা পাঠান:</div>
                    <div class="text-lg font-mono font-extrabold text-[#064e2b] mt-0.5">
                        <span id="om-account-number"></span>
                        <span id="om-account-type" class="text-xs font-sans bg-emerald-200 px-2 py-0.5 rounded-full ml-1"></span>
                    </div>
                    <div id="om-instruction" class="text-xs text-slate-600 mt-1"></div>
                </div>

                <div class="grid sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">যে নাম্বার থেকে পাঠিয়েছেন *</label>
                        <input type="text" name="sender_number" required placeholder="017XXXXXXXX" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">ট্রানজ্যাকশন আইডি (TXN ID) *</label>
                        <input type="text" name="transaction_id" required placeholder="যেমন: 9K7A2B1C" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm font-mono">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">পেমেন্ট স্ক্রিনশট / ছবি (ঐচ্ছিক)</label>
                    <input type="file" name="payment_proof" accept="image/*" class="w-full rounded-xl border border-slate-300 px-3 py-1.5 text-xs">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">নোট (ঐচ্ছিক)</label>
                    <input type="text" name="customer_note" placeholder="কখন সংগ্রহ করবেন বা অন্য কোনো নোট" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="closeOrderModal()" class="px-4 py-2.5 rounded-xl bg-slate-100 text-sm font-semibold">বাতিল</button>
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#064e2b] hover:bg-[#0a5c2e] text-amber-300 text-sm font-extrabold shadow">
                        অর্ডার কনফার্ম করুন
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const ADVANCE_PCT = {{ $advancePercentage }};
        let selectedFoodPrice = 0;

        function openOrderModal(food) {
            selectedFoodPrice = Number(food.price || 0);
            document.getElementById('om-food-id').value = food.id;
            document.getElementById('om-food-name').textContent = food.name;
            document.getElementById('om-unit-price').textContent = '৳' + selectedFoodPrice.toLocaleString();
            document.getElementById('om-qty').value = 1;
            recalcAdvance();
            const m = document.getElementById('order-payment-modal');
            m.classList.remove('hidden'); m.classList.add('flex');
        }
        function closeOrderModal() {
            const m = document.getElementById('order-payment-modal');
            m.classList.add('hidden'); m.classList.remove('flex');
        }
        function recalcAdvance() {
            const qty = Math.max(1, parseInt(document.getElementById('om-qty').value || '1', 10));
            const total = selectedFoodPrice * qty;
            const adv = Math.round(total * (ADVANCE_PCT / 100));
            const rem = Math.max(0, total - adv);
            document.getElementById('om-total').textContent = '৳' + total.toLocaleString();
            document.getElementById('om-advance').textContent = '৳' + adv.toLocaleString();
            document.getElementById('om-remaining').textContent = '৳' + rem.toLocaleString();
        }
        function showPaymentNumber() {
            const sel = document.getElementById('om-payment-method');
            const opt = sel.options[sel.selectedIndex];
            const box = document.getElementById('om-number-box');
            if (opt && opt.dataset.number) {
                document.getElementById('om-account-number').textContent = opt.dataset.number;
                document.getElementById('om-account-type').textContent = opt.dataset.type || '';
                document.getElementById('om-instruction').textContent = opt.dataset.instruction || '';
                box.classList.remove('hidden');
            } else {
                box.classList.add('hidden');
            }
        }
    </script>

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

    <!-- Order History with Date & Status Filtering -->
    <div id="my-orders" class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 flex flex-wrap items-center justify-between gap-3">
            <h2 class="text-lg font-bold text-[#064e2b]">আমার অর্ডার হিস্ট্রি ({{ $orders->count() }})</h2>
            <form method="GET" action="{{ route('customer.dashboard') }}#my-orders" class="flex flex-wrap items-center gap-2 text-xs">
                <input type="date" name="from_date" value="{{ request('from_date') }}" class="rounded-lg border border-slate-300 px-2.5 py-1.5" title="শুরুর তারিখ">
                <input type="date" name="to_date" value="{{ request('to_date') }}" class="rounded-lg border border-slate-300 px-2.5 py-1.5" title="শেষ তারিখ">
                <select name="order_status" class="rounded-lg border border-slate-300 px-2.5 py-1.5">
                    <option value="">সব স্ট্যাটাস</option>
                    <option value="pending" @selected(request('order_status') === 'pending')>Pending</option>
                    <option value="approved_by_admin" @selected(request('order_status') === 'approved_by_admin')>Approved</option>
                    <option value="ready_at_agent" @selected(request('order_status') === 'ready_at_agent')>Ready at Agent</option>
                    <option value="completed" @selected(request('order_status') === 'completed')>Completed</option>
                    <option value="cancelled" @selected(request('order_status') === 'cancelled')>Cancelled</option>
                </select>
                <button type="submit" class="px-3.5 py-1.5 rounded-lg bg-[#064e2b] text-white font-semibold">ফিল্টার</button>
                @if(request()->hasAny(['from_date', 'to_date', 'order_status']))
                    <a href="{{ route('customer.dashboard') }}#my-orders" class="px-2.5 py-1.5 rounded-lg bg-slate-100 text-slate-700 font-semibold">রিসেট</a>
                @endif
            </form>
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
