@extends('layouts.supplier')

@section('page_title', 'সাপ্লাইয়ার ড্যাশবোর্ড — ' . ($user->business_name ?: $user->name))

@section('content')
<!-- Financial & Supply Summary -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
        <div class="text-xs text-slate-500">মোট সাপ্লাই মূল্য (অনুমোদিত)</div>
        <div class="text-2xl font-extrabold text-[#064e2b] mt-1">৳{{ number_format($totalSupplyValue, 0) }}</div>
    </div>
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
        <div class="text-xs text-slate-500">মোট প্রাপ্ত টাকা (Paid)</div>
        <div class="text-2xl font-extrabold text-emerald-700 mt-1">৳{{ number_format($totalPaid, 0) }}</div>
    </div>
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
        <div class="text-xs text-slate-500">বাকি টাকা (Due)</div>
        <div class="text-2xl font-extrabold text-red-600 mt-1">৳{{ number_format($remainingDue, 0) }}</div>
    </div>
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
        <div class="text-xs text-slate-500">অনুমোদিত / পেন্ডিং মাল</div>
        <div class="text-2xl font-extrabold text-amber-600 mt-1">{{ $foods->where('approval_status', 'approved')->count() }} / {{ $foods->where('approval_status', 'pending')->count() }}</div>
    </div>
</div>

<div class="grid lg:grid-cols-3 gap-6">
    <!-- Submit Supply Form -->
    <div id="supply-form" class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
        <h2 class="text-lg font-bold text-[#064e2b] mb-1">অ্যাডমিনের কাছে নতুন মাল পাঠান</h2>
        <p class="text-xs text-slate-500 mb-4">ক্যাটাগরি, তারিখ, বার, পরিমাণ (মেট্রিক টন/কেজি/লিটার) এবং ছবি দিয়ে সাবমিট করুন।</p>

        <form method="POST" action="{{ route('supplier.foods.store') }}" enctype="multipart/form-data" class="space-y-3.5">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">মালের ক্যাটাগরি (আটা / ময়দা / তেল / চাল / আদা-মসলা) *</label>
                <select name="category_id" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    <option value="">-- ক্যাটাগরি সিলেক্ট করুন --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" @selected(old('category_id') == $cat->id)>{{ $cat->name_bn ?: $cat->name }} ({{ $cat->name }})</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">মালের নাম *</label>
                <input type="text" name="name" value="{{ old('name') }}" required placeholder="যেমন: তিস্তা মিনিকেট চাল / সয়াবিন তেল / আদা"
                    class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">সাপ্লাই তারিখ *</label>
                    <input type="date" id="create-supply-date" name="supply_date" value="{{ old('supply_date', date('Y-m-d')) }}" required
                        onchange="updateDayPreview(this.value, 'create-day-preview')"
                        class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">বার (অটোমেটিক)</label>
                    <input type="text" id="create-day-preview" readonly class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm font-semibold text-[#064e2b]">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">মালের পরিমাণ *</label>
                    <input type="number" step="0.01" name="stock_quantity" value="{{ old('stock_quantity', 10) }}" required min="1"
                        class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">ইউনিট *</label>
                    <select name="unit" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                        <option value="Metric Ton">মেট্রিক টন (Metric Ton)</option>
                        <option value="KG">কেজি (KG)</option>
                        <option value="Bag">বস্তা (Bag)</option>
                        <option value="Liter">লিটার (Liter)</option>
                        <option value="Drum">ড্রাম (Drum)</option>
                        <option value="Packet">প্যাকেট (Packet)</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">মূল্য / প্রাইস (৳) *</label>
                <input type="number" step="0.01" name="price" value="{{ old('price') }}" required min="1" placeholder="প্রতি ইউনিট বা মোট প্রাইস"
                    class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">মালের ছবি *</label>
                <input type="file" name="image" accept="image/*" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">বিবরণ / নোট</label>
                <textarea name="description" rows="2" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">{{ old('description') }}</textarea>
            </div>

            <button type="submit" class="w-full py-2.5 rounded-xl bg-[#064e2b] hover:bg-[#0a5c2e] text-amber-300 font-bold text-sm transition">
                অ্যাডমিনের কাছে সাবমিট করুন
            </button>
        </form>
    </div>

    <!-- Submitted Foods List & Dispatch History -->
    <div class="lg:col-span-2 space-y-6">
        <div id="submitted-list" class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
                <h2 class="text-lg font-bold text-[#064e2b]">আমার সাবমিটকৃত মালসমূহ</h2>
                <span class="text-xs text-slate-500">এডিট করলে পুনরায় অ্যাডমিনের কাছে যাবে</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 text-xs text-slate-600 uppercase">
                        <tr>
                            <th class="px-4 py-3">মাল ও ক্যাটাগরি</th>
                            <th class="px-4 py-3">তারিখ ও বার</th>
                            <th class="px-4 py-3">পরিমাণ ও প্রাইস</th>
                            <th class="px-4 py-3">স্ট্যাটাস</th>
                            <th class="px-4 py-3">অ্যাকশন</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($foods as $food)
                            <tr>
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-3">
                                        @if($food->image)
                                            <img src="{{ asset($food->image) }}" class="w-11 h-11 rounded-lg object-cover border flex-shrink-0">
                                        @endif
                                        <div>
                                            <div class="font-bold text-slate-900">{{ $food->name }}</div>
                                            @if($food->category)
                                                <span class="inline-block px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 text-[11px] font-semibold">{{ $food->category->name_bn ?: $food->category->name }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-xs">
                                    <div class="font-semibold">{{ $food->supply_date ? $food->supply_date->format('d M Y') : $food->created_at->format('d M Y') }}</div>
                                    <div class="text-slate-500">{{ $food->supply_day ?: '—' }}</div>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="font-bold text-[#064e2b]">{{ $food->stock_quantity }} {{ $food->unit ?: 'KG' }}</div>
                                    <div class="text-xs text-slate-600">৳{{ number_format($food->price, 0) }}</div>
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
                                    @php
                                        $foodPayload = [
                                            'category_id' => $food->category_id,
                                            'name' => $food->name,
                                            'price' => $food->price,
                                            'stock_quantity' => $food->stock_quantity,
                                            'unit' => $food->unit ?: 'Metric Ton',
                                            'supply_date' => $food->supply_date ? $food->supply_date->format('Y-m-d') : $food->created_at->format('Y-m-d'),
                                            'description' => $food->description,
                                        ];
                                        $foodUpdateUrl = route('supplier.foods.update', $food);
                                    @endphp
                                    <button type="button"
                                        onclick='openFoodEdit(@json($foodPayload), @json($foodUpdateUrl))'
                                        class="px-3 py-1.5 rounded-lg bg-amber-100 hover:bg-amber-200 text-amber-900 text-xs font-bold whitespace-nowrap">
                                        এডিট ও রিসাবমিট
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">এখনো কোনো মাল সাবমিট করা হয়নি।</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Dispatches to Agent Points & Agent Comments -->
        <div id="dispatch-history" class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200">
                <h2 class="text-lg font-bold text-[#064e2b]">এজেন্ট পয়েন্টে পাঠানো মাল ও এজেন্টের রিসিভিং মেসেজ</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 text-xs text-slate-600 uppercase">
                        <tr>
                            <th class="px-4 py-3">মাল ও গাড়ি</th>
                            <th class="px-4 py-3">এজেন্ট পয়েন্ট</th>
                            <th class="px-4 py-3">পাঠানো / প্রাপ্ত</th>
                            <th class="px-4 py-3">স্ট্যাটাস ও এজেন্টের কমেন্ট</th>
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
                                <td class="px-4 py-3 font-bold">{{ $dispatch->quantity }} / {{ $dispatch->received_quantity ?? 'পেন্ডিং' }} {{ $dispatch->food?->unit ?: '' }}</td>
                                <td class="px-4 py-3">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $dispatch->status === 'received_by_agent' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                        {{ $dispatch->status === 'received_by_agent' ? 'এজেন্ট বুঝে পেয়েছে' : 'পেন্ডিং' }}
                                    </span>
                                    @if($dispatch->agent_comment)
                                        <div class="text-xs text-emerald-800 font-semibold mt-1">💬 {{ $dispatch->agent_comment }}</div>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-4 py-6 text-center text-slate-500">এখনো কোনো মাল এজেন্ট পয়েন্টে পাঠানো হয়নি।</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Payment History -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200 font-bold text-[#064e2b]">আমার পেমেন্ট হিস্ট্রি (অ্যাডমিন থেকে প্রাপ্ত)</div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 text-xs text-slate-600 uppercase">
                        <tr>
                            <th class="px-4 py-3">তারিখ</th>
                            <th class="px-4 py-3">মাধ্যম</th>
                            <th class="px-4 py-3">রেফারেন্স</th>
                            <th class="px-4 py-3">প্রাপ্ত টাকা</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($payments as $pay)
                            <tr>
                                <td class="px-4 py-3 text-xs">{{ $pay->payment_date }}</td>
                                <td class="px-4 py-3 text-xs">{{ $pay->payment_method }}</td>
                                <td class="px-4 py-3 font-mono text-xs">{{ $pay->transaction_reference }}</td>
                                <td class="px-4 py-3 font-bold text-emerald-700">৳{{ number_format($pay->paid_amount, 0) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-4 py-6 text-center text-slate-500">এখনো কোনো পেমেন্ট এন্ট্রি হয়নি।</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Edit & Resubmit Modal -->
<div id="food-edit-modal" class="fixed inset-0 z-50 bg-black/60 hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between border-b pb-3 mb-4">
            <h3 class="font-bold text-[#064e2b]">মাল এডিট ও পুনরায় অ্যাডমিনের কাছে সাবমিট</h3>
            <button type="button" onclick="closeFoodEdit()" class="text-slate-400 hover:text-slate-700 text-xl">&times;</button>
        </div>
        <form id="food-edit-form" method="POST" enctype="multipart/form-data" class="space-y-3">
            @csrf @method('PUT')
            <div>
                <label class="block text-xs font-semibold mb-1">ক্যাটাগরি *</label>
                <select id="ef-cat" name="category_id" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    <option value="">-- ক্যাটাগরি সিলেক্ট করুন --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name_bn ?: $cat->name }} ({{ $cat->name }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">মালের নাম *</label>
                <input type="text" id="ef-name" name="name" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold mb-1">সাপ্লাই তারিখ *</label>
                    <input type="date" id="ef-date" name="supply_date" required onchange="updateDayPreview(this.value, 'ef-day')" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1">বার</label>
                    <input type="text" id="ef-day" readonly class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm font-semibold text-[#064e2b]">
                </div>
            </div>
            <div class="grid grid-cols-3 gap-3">
                <div>
                    <label class="block text-xs font-semibold mb-1">পরিমাণ *</label>
                    <input type="number" step="0.01" id="ef-qty" name="stock_quantity" min="1" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1">ইউনিট *</label>
                    <select id="ef-unit" name="unit" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                        <option value="Metric Ton">Metric Ton</option>
                        <option value="KG">KG</option>
                        <option value="Bag">Bag</option>
                        <option value="Liter">Liter</option>
                        <option value="Drum">Drum</option>
                        <option value="Packet">Packet</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1">প্রাইস (৳) *</label>
                    <input type="number" step="0.01" id="ef-price" name="price" min="1" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">নতুন ছবি (পরিবর্তন করতে চাইলে)</label>
                <input type="file" name="image" accept="image/*" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">বিবরণ</label>
                <textarea id="ef-desc" name="description" rows="2" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"></textarea>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeFoodEdit()" class="px-4 py-2 rounded-xl bg-slate-100 text-sm font-semibold">বাতিল</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-[#064e2b] text-amber-300 text-sm font-bold">আপডেট ও রিসাবমিট করুন</button>
            </div>
        </form>
    </div>
</div>

<script>
    const bnDays = ['রবিবার', 'সোমবার', 'মঙ্গলবার', 'বুধবার', 'বৃহস্পতিবার', 'শুক্রবার', 'শনিবার'];
    function updateDayPreview(dateStr, targetId) {
        if (!dateStr) return;
        const d = new Date(dateStr + 'T00:00:00');
        if (!isNaN(d.getTime())) {
            document.getElementById(targetId).value = bnDays[d.getDay()];
        }
    }
    updateDayPreview(document.getElementById('create-supply-date').value, 'create-day-preview');

    function openFoodEdit(food, url) {
        document.getElementById('food-edit-form').action = url;
        document.getElementById('ef-cat').value = food.category_id || '';
        document.getElementById('ef-name').value = food.name || '';
        document.getElementById('ef-date').value = food.supply_date || '';
        updateDayPreview(food.supply_date, 'ef-day');
        document.getElementById('ef-qty').value = food.stock_quantity || 1;
        document.getElementById('ef-unit').value = food.unit || 'Metric Ton';
        document.getElementById('ef-price').value = food.price || 1;
        document.getElementById('ef-desc').value = food.description || '';
        const m = document.getElementById('food-edit-modal');
        m.classList.remove('hidden'); m.classList.add('flex');
    }
    function closeFoodEdit() {
        const m = document.getElementById('food-edit-modal');
        m.classList.add('hidden'); m.classList.remove('flex');
    }
</script>
@endsection
