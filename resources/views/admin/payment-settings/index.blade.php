@extends('layouts.admin')

@section('page_title', 'অ্যাডভান্স পেমেন্ট (%) ও পেমেন্ট মেথড সেটিংস')

@section('content')
<!-- Global Advance Payment Percentage -->
<div class="bg-white p-6 rounded-2xl border-2 border-amber-300/70 shadow-sm max-w-2xl">
    <h2 class="text-lg font-bold text-[#064e2b] mb-1">অর্ডার অ্যাডভান্স পেমেন্ট পার্সেন্টেজ (%) সেট করুন</h2>
    <p class="text-xs text-slate-500 mb-4">কাস্টমাররা কোনো খাবার বা পণ্য অর্ডার করার সময় মোট মূল্যের কত শতাংশ (%) অ্যাডভান্স পেমেন্ট করতে হবে তা এখান থেকে নির্ধারণ করুন।</p>
    <form method="POST" action="{{ route('admin.payment-settings.advance') }}" class="flex flex-wrap items-end gap-4">
        @csrf
        <div class="flex-1 min-w-[200px]">
            <label class="block text-xs font-semibold text-slate-700 mb-1">অ্যাডভান্স পার্সেন্টেজ (%) *</label>
            <input type="number" step="0.5" min="0" max="100" name="advance_percentage" value="{{ old('advance_percentage', $advancePercentage) }}" required
                class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-lg font-bold text-[#064e2b]">
        </div>
        <button type="submit" class="px-6 py-3 rounded-xl bg-[#064e2b] hover:bg-[#0a5c2e] text-amber-300 font-bold text-sm transition">
            পার্সেন্টেজ সেভ করুন
        </button>
    </form>
</div>

<!-- Payment Methods CRUD -->
<div class="grid lg:grid-cols-3 gap-6">
    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
        <h2 class="font-bold text-[#064e2b] mb-1">নতুন পেমেন্ট মেথড যোগ করুন</h2>
        <p class="text-xs text-slate-500 mb-4">বিকাশ, নগদ, রকেট বা ব্যাংক নাম্বার যুক্ত করলে কাস্টমারের অর্ডার পপআপে ড্রপডাউনে ও নাম্বার হিসেবে শো করবে।</p>
        <form method="POST" action="{{ route('admin.payment-settings.methods.store') }}" class="space-y-3.5">
            @csrf
            <div>
                <label class="block text-xs font-semibold mb-1">পেমেন্ট মেথডের নাম *</label>
                <input type="text" name="name" required placeholder="যেমন: bKash / Nagad / Rocket / Bank" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">টাকা পাঠানোর নাম্বার *</label>
                <input type="text" name="account_number" required placeholder="017XXXXXXXX" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm font-mono">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">অ্যাকাউন্টের ধরন *</label>
                <select name="account_type" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    <option value="Personal">Personal (Send Money)</option>
                    <option value="Merchant">Merchant (Payment)</option>
                    <option value="Agent">Agent (Cash Out)</option>
                    <option value="Bank">Bank Account</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">নির্দেশনা (ঐচ্ছিক)</label>
                <input type="text" name="instruction" placeholder="যেমন: Send Money করে TXN ID দিন" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <button type="submit" class="w-full py-2.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-sm">পেমেন্ট মেথড সেভ করুন</button>
        </form>
    </div>

    <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200 font-bold text-[#064e2b]">সকল পেমেন্ট মেথড ({{ $methods->count() }})</div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-xs text-slate-600 uppercase">
                    <tr>
                        <th class="px-4 py-3">মেথড</th>
                        <th class="px-4 py-3">অ্যাকাউন্ট নাম্বার</th>
                        <th class="px-4 py-3">ধরন ও নির্দেশনা</th>
                        <th class="px-4 py-3">স্ট্যাটাস</th>
                        <th class="px-4 py-3">অ্যাকশন</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($methods as $method)
                        <tr>
                            <td class="px-4 py-3 font-bold text-[#064e2b]">{{ $method->name }}</td>
                            <td class="px-4 py-3 font-mono font-bold">{{ $method->account_number }}</td>
                            <td class="px-4 py-3 text-xs">
                                <span class="font-semibold">{{ $method->account_type }}</span>
                                @if($method->instruction)
                                    <div class="text-slate-500">{{ $method->instruction }}</div>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $method->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-600' }}">
                                    {{ $method->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 flex flex-wrap gap-1.5">
                                @php
                                    $mPayload = ['name' => $method->name, 'account_number' => $method->account_number, 'account_type' => $method->account_type, 'instruction' => $method->instruction];
                                    $mUpdateUrl = route('admin.payment-settings.methods.update', $method);
                                @endphp
                                <button type="button" onclick='openMethodEdit(@json($mPayload), @json($mUpdateUrl))' class="px-2.5 py-1 rounded bg-amber-100 hover:bg-amber-200 text-amber-900 text-xs font-semibold">এডিট</button>
                                <form method="POST" action="{{ route('admin.payment-settings.methods.toggle', $method) }}">
                                    @csrf @method('PATCH')
                                    <button class="px-2.5 py-1 rounded bg-slate-100 hover:bg-slate-200 text-xs font-semibold">টগল</button>
                                </form>
                                <form method="POST" action="{{ route('admin.payment-settings.methods.destroy', $method) }}" onsubmit="return confirm('মুছে ফেলবেন?')">
                                    @csrf @method('DELETE')
                                    <button class="px-2.5 py-1 rounded bg-red-100 hover:bg-red-200 text-red-700 text-xs font-semibold">মুছুন</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">কোনো পেমেন্ট মেথড নেই।</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Edit Payment Method Modal -->
<div id="method-edit-modal" class="fixed inset-0 z-50 bg-black/60 hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl">
        <div class="flex items-center justify-between border-b pb-3 mb-4">
            <h3 class="font-bold text-[#064e2b]">পেমেন্ট মেথড এডিট করুন</h3>
            <button type="button" onclick="closeMethodEdit()" class="text-slate-400 hover:text-slate-700 text-xl">&times;</button>
        </div>
        <form id="method-edit-form" method="POST" class="space-y-3">
            @csrf @method('PUT')
            <div>
                <label class="block text-xs font-semibold mb-1">মেথডের নাম *</label>
                <input type="text" id="em-name" name="name" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">অ্যাকাউন্ট নাম্বার *</label>
                <input type="text" id="em-num" name="account_number" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm font-mono">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">ধরন *</label>
                <select id="em-type" name="account_type" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    <option value="Personal">Personal</option>
                    <option value="Merchant">Merchant</option>
                    <option value="Agent">Agent</option>
                    <option value="Bank">Bank</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">নির্দেশনা</label>
                <input type="text" id="em-inst" name="instruction" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeMethodEdit()" class="px-4 py-2 rounded-xl bg-slate-100 text-sm font-semibold">বাতিল</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-[#064e2b] text-amber-300 text-sm font-bold">আপডেট করুন</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openMethodEdit(m, url) {
        document.getElementById('method-edit-form').action = url;
        document.getElementById('em-name').value = m.name || '';
        document.getElementById('em-num').value = m.account_number || '';
        document.getElementById('em-type').value = m.account_type || 'Personal';
        document.getElementById('em-inst').value = m.instruction || '';
        const modal = document.getElementById('method-edit-modal');
        modal.classList.remove('hidden'); modal.classList.add('flex');
    }
    function closeMethodEdit() {
        const modal = document.getElementById('method-edit-modal');
        modal.classList.add('hidden'); modal.classList.remove('flex');
    }
</script>
@endsection
