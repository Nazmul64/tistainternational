@extends('layouts.admin')

@section('page_title', 'মালের ক্যাটাগরি ম্যানেজমেন্ট')

@section('content')
<div class="grid lg:grid-cols-3 gap-6">
    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
        <h2 class="font-bold text-[#064e2b] mb-2">নতুন মালের ক্যাটাগরি যোগ করুন</h2>
        <p class="text-xs text-slate-500 mb-4">এখানে যুক্ত করা ক্যাটাগরিগুলো সাপ্লাইয়ার ড্যাশবোর্ডের ড্রপডাউনে অটোমেটিক শো করবে।</p>
        <form method="POST" action="{{ route('admin.categories.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium mb-1">ক্যাটাগরির বাংলা নাম *</label>
                <input type="text" name="name_bn" required placeholder="যেমন: চাল / আটা / ময়দা / সয়াবিন তেল / আদা" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">ইংরেজি নাম *</label>
                <input type="text" name="name" required placeholder="e.g. Rice / Flour / Soybean Oil / Ginger" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <button type="submit" class="w-full py-2.5 rounded-xl bg-[#064e2b] hover:bg-[#0a5c2e] text-amber-300 font-bold text-sm transition">
                ক্যাটাগরি সেভ করুন
            </button>
        </form>
    </div>

    <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200 font-bold text-[#064e2b]">সকল মালের ক্যাটাগরি ({{ $categories->count() }})</div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-xs text-slate-600 uppercase">
                    <tr>
                        <th class="px-4 py-3">বাংলা নাম</th>
                        <th class="px-4 py-3">ইংরেজি নাম</th>
                        <th class="px-4 py-3">স্ট্যাটাস</th>
                        <th class="px-4 py-3">অ্যাকশন</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($categories as $cat)
                        <tr>
                            <td class="px-4 py-3 font-bold text-slate-900">{{ $cat->name_bn ?: $cat->name }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $cat->name }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $cat->status === 'active' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-600' }}">
                                    {{ $cat->status }}
                                </span>
                            </td>
                            <td class="px-4 py-3 flex gap-1.5">
                                @php
                                    $catPayload = ['name' => $cat->name, 'name_bn' => $cat->name_bn, 'status' => $cat->status];
                                    $catUpdateUrl = route('admin.categories.update', $cat);
                                @endphp
                                <button type="button" onclick='openCatEdit(@json($catPayload), @json($catUpdateUrl))' class="px-2.5 py-1 rounded bg-amber-100 hover:bg-amber-200 text-amber-900 text-xs font-semibold">এডিট</button>
                                <form method="POST" action="{{ route('admin.categories.destroy', $cat) }}" onsubmit="return confirm('ক্যাটাগরি মুছবেন?')">
                                    @csrf @method('DELETE')
                                    <button class="px-2.5 py-1 rounded bg-red-100 hover:bg-red-200 text-red-700 text-xs font-semibold">মুছুন</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-4 py-8 text-center text-slate-500">কোনো ক্যাটাগরি নেই।</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Edit Category Modal -->
<div id="cat-edit-modal" class="fixed inset-0 z-50 bg-black/60 hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl">
        <div class="flex items-center justify-between border-b pb-3 mb-4">
            <h3 class="font-bold text-[#064e2b]">ক্যাটাগরি এডিট করুন</h3>
            <button type="button" onclick="closeCatEdit()" class="text-slate-400 hover:text-slate-700 text-xl">&times;</button>
        </div>
        <form id="cat-edit-form" method="POST" class="space-y-3">
            @csrf @method('PUT')
            <div>
                <label class="block text-xs font-semibold mb-1">বাংলা নাম *</label>
                <input type="text" id="ecat-bn" name="name_bn" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">ইংরেজি নাম *</label>
                <input type="text" id="ecat-en" name="name" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">স্ট্যাটাস</label>
                <select id="ecat-status" name="status" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeCatEdit()" class="px-4 py-2 rounded-xl bg-slate-100 text-sm font-semibold">বাতিল</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-[#064e2b] text-amber-300 text-sm font-bold">আপডেট করুন</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openCatEdit(cat, url) {
        document.getElementById('cat-edit-form').action = url;
        document.getElementById('ecat-bn').value = cat.name_bn || '';
        document.getElementById('ecat-en').value = cat.name || '';
        document.getElementById('ecat-status').value = cat.status || 'active';
        const m = document.getElementById('cat-edit-modal');
        m.classList.remove('hidden'); m.classList.add('flex');
    }
    function closeCatEdit() {
        const m = document.getElementById('cat-edit-modal');
        m.classList.add('hidden'); m.classList.remove('flex');
    }
</script>
@endsection
