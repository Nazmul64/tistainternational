@extends('layouts.admin')

@section('page_title', 'সাপ্লাইয়ার তৈরি, এডিট ও তালিকা')

@section('content')
<div class="grid lg:grid-cols-3 gap-6">
    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
        <h2 class="font-bold text-[#064e2b] mb-1">নতুন সাপ্লাইয়ার তৈরি করুন</h2>
        <p class="text-xs text-slate-500 mb-4">সাপ্লাইয়ার তৈরি করলে তারা <span class="font-mono text-[#064e2b]">/supplier/login</span> থেকে ইমেইল ও পাসওয়ার্ড দিয়ে ড্যাশবোর্ডে লগইন করতে পারবেন।</p>
        <form method="POST" action="{{ route('admin.suppliers.store') }}" class="space-y-3.5">
            @csrf
            <div>
                <label class="block text-sm font-medium mb-1">সাপ্লাইয়ারের নাম *</label>
                <input type="text" name="name" value="{{ old('name') }}" required placeholder="পূর্ণ নাম" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">প্রতিষ্ঠান / কোম্পানির নাম *</label>
                <input type="text" name="business_name" value="{{ old('business_name') }}" required placeholder="যেমন: তিস্তা ফুড সাপ্লাই" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">ফোন নাম্বার *</label>
                <input type="text" name="phone" value="{{ old('phone') }}" required placeholder="017XXXXXXXX" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">লগইন ইমেইল *</label>
                <input type="email" name="email" value="{{ old('email') }}" required placeholder="supplier@tistainternational.com" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">ঠিকানা</label>
                <input type="text" name="address" value="{{ old('address') }}" placeholder="ব্যবসার ঠিকানা" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">লগইন পাসওয়ার্ড *</label>
                <input type="password" name="password" required placeholder="কমপক্ষে ৬ অক্ষর" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <button type="submit" class="w-full py-2.5 rounded-xl bg-[#064e2b] hover:bg-[#0a5c2e] text-amber-300 font-bold text-sm transition">
                সাপ্লাইয়ার তৈরি করুন
            </button>
        </form>
    </div>

    <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200 font-bold text-[#064e2b]">সকল সাপ্লাইয়ার ({{ $suppliers->count() }})</div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-xs text-slate-600 uppercase">
                    <tr>
                        <th class="px-4 py-3">সাপ্লাইয়ার ও প্রতিষ্ঠান</th>
                        <th class="px-4 py-3">ইমেইল ও ফোন</th>
                        <th class="px-4 py-3">পণ্য</th>
                        <th class="px-4 py-3">স্ট্যাটাস</th>
                        <th class="px-4 py-3">অ্যাকশন</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($suppliers as $sup)
                        <tr>
                            <td class="px-4 py-3">
                                <div class="font-bold text-slate-900">{{ $sup->business_name ?: $sup->name }}</div>
                                <div class="text-xs text-slate-500">{{ $sup->name }} {{ $sup->address ? ' | ' . $sup->address : '' }}</div>
                            </td>
                            <td class="px-4 py-3 text-xs">
                                <div class="font-mono">{{ $sup->email }}</div>
                                <div class="text-slate-500">{{ $sup->phone }}</div>
                            </td>
                            <td class="px-4 py-3 text-xs font-semibold">{{ $sup->supplier_foods_count }} টি</td>
                            <td class="px-4 py-3">
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $sup->status === 'active' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-600' }}">
                                    {{ $sup->status === 'active' ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 flex flex-wrap gap-1.5">
                                @php
                                    $supPayload = [
                                        'name' => $sup->name,
                                        'business_name' => $sup->business_name,
                                        'phone' => $sup->phone,
                                        'email' => $sup->email,
                                        'address' => $sup->address,
                                    ];
                                    $supUpdateUrl = route('admin.suppliers.update', $sup);
                                @endphp
                                <button type="button"
                                    onclick='openSupEdit(@json($supPayload), @json($supUpdateUrl))'
                                    class="px-2.5 py-1 rounded bg-amber-100 hover:bg-amber-200 text-amber-900 text-xs font-semibold">
                                    এডিট
                                </button>
                                <form method="POST" action="{{ route('admin.suppliers.toggle', $sup) }}">
                                    @csrf @method('PATCH')
                                    <button class="px-2.5 py-1 rounded bg-slate-100 hover:bg-slate-200 text-xs font-semibold">টগল</button>
                                </form>
                                <form method="POST" action="{{ route('admin.suppliers.destroy', $sup) }}" onsubmit="return confirm('সাপ্লাইয়ার মুছবেন?')">
                                    @csrf @method('DELETE')
                                    <button class="px-2.5 py-1 rounded bg-red-100 hover:bg-red-200 text-red-700 text-xs font-semibold">মুছুন</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">কোনো সাপ্লাইয়ার নেই।</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Edit Supplier Modal -->
<div id="sup-edit-modal" class="fixed inset-0 z-50 bg-black/60 hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl">
        <div class="flex items-center justify-between border-b pb-3 mb-4">
            <h3 class="font-bold text-[#064e2b]">সাপ্লাইয়ার এডিট করুন</h3>
            <button type="button" onclick="closeSupEdit()" class="text-slate-400 hover:text-slate-700 text-xl">&times;</button>
        </div>
        <form id="sup-edit-form" method="POST" class="space-y-3">
            @csrf @method('PUT')
            <div>
                <label class="block text-xs font-semibold mb-1">সাপ্লাইয়ারের নাম *</label>
                <input type="text" id="es-name" name="name" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">প্রতিষ্ঠানের নাম *</label>
                <input type="text" id="es-biz" name="business_name" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold mb-1">ফোন *</label>
                    <input type="text" id="es-phone" name="phone" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1">ইমেইল *</label>
                    <input type="email" id="es-email" name="email" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">ঠিকানা</label>
                <input type="text" id="es-address" name="address" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">নতুন পাসওয়ার্ড (পরিবর্তন করতে চাইলে)</label>
                <input type="password" name="password" placeholder="ফাঁকা রাখলে আগের পাসওয়ার্ড থাকবে" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeSupEdit()" class="px-4 py-2 rounded-xl bg-slate-100 text-sm font-semibold">বাতিল</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-[#064e2b] text-amber-300 text-sm font-bold">আপডেট করুন</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openSupEdit(sup, url) {
        document.getElementById('sup-edit-form').action = url;
        document.getElementById('es-name').value = sup.name || '';
        document.getElementById('es-biz').value = sup.business_name || '';
        document.getElementById('es-phone').value = sup.phone || '';
        document.getElementById('es-email').value = sup.email || '';
        document.getElementById('es-address').value = sup.address || '';
        const m = document.getElementById('sup-edit-modal');
        m.classList.remove('hidden'); m.classList.add('flex');
    }
    function closeSupEdit() {
        const m = document.getElementById('sup-edit-modal');
        m.classList.add('hidden'); m.classList.remove('flex');
    }
</script>
@endsection
