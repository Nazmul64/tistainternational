@extends('layouts.admin')

@section('page_title', 'আমাদের প্যাকেজসমূহ (কার্ড আপলোড, এডিট ও অ্যাক্টিভেশন)')

@section('content')
<div class="grid lg:grid-cols-3 gap-6">
    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
        <h2 class="font-bold text-[#064e2b] mb-4">নতুন প্যাকেজ কার্ড আপলোড করুন</h2>
        <form method="POST" action="{{ route('admin.packages.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium mb-1">প্যাকেজ / কার্ডের নাম *</label>
                <input type="text" name="name" required placeholder="যেমন: Tista Gold Card" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-sm font-medium mb-1">কার্ড টাইপ *</label>
                    <select name="card_type" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                        <option value="golden">Golden</option>
                        <option value="premium">Premium / VIP</option>
                        <option value="property">Property</option>
                        <option value="share">Share</option>
                        <option value="sme">SME</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">কার্ড প্রিফিক্স কোড *</label>
                    <input type="text" name="prefix_code" value="2026205" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm font-mono">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-sm font-medium mb-1">প্যাকেজ মূল্য (৳)</label>
                    <input type="number" name="price" value="5000" min="0" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">মেয়াদ</label>
                    <input type="text" name="validity_text" value="12/30" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">বিবরণ</label>
                <textarea name="description" rows="2" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"></textarea>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">কার্ডের ছবি আপলোড করুন *</label>
                <input type="file" name="image" accept="image/*" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <button type="submit" class="w-full py-2.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-sm">কার্ড আপলোড ও অ্যাক্টিভ করুন</button>
        </form>
    </div>

    <div class="lg:col-span-2 grid sm:grid-cols-2 gap-4 content-start">
        @forelse($packages as $package)
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col">
                <div class="p-3 bg-[#053b1f]">
                    <img src="{{ asset($package->image) }}" alt="{{ $package->name }}" class="w-full h-44 object-contain rounded-lg">
                </div>
                <div class="p-4 flex-1 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <h3 class="font-bold text-slate-900">{{ $package->name }}</h3>
                            <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $package->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-600' }}">
                                {{ $package->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </div>
                        <div class="text-xs text-slate-500 mt-1">টাইপ: {{ strtoupper($package->card_type) }} | প্রিফিক্স: <span class="font-mono">{{ $package->prefix_code }}</span> | ইস্যুকৃত কার্ড: {{ $package->cards_count }}</div>
                    </div>
                    <div class="flex items-center gap-2 mt-4 pt-3 border-t border-slate-100">
                        @php($pkgUpdateUrl = route('admin.packages.update', $package))
                        <button type="button"
                            onclick='openPkgEdit(@json($package), @json($pkgUpdateUrl))'
                            class="px-3 py-1.5 rounded-lg bg-amber-100 hover:bg-amber-200 text-amber-900 text-xs font-semibold">
                            এডিট
                        </button>
                        <form method="POST" action="{{ route('admin.packages.toggle', $package) }}" class="flex-1">
                            @csrf @method('PATCH')
                            <button class="w-full py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-xs font-semibold">{{ $package->is_active ? 'নিষ্ক্রিয়' : 'সক্রিয়' }}</button>
                        </form>
                        <form method="POST" action="{{ route('admin.packages.destroy', $package) }}" onsubmit="return confirm('এই প্যাকেজ মুছে ফেলবেন?')">
                            @csrf @method('DELETE')
                            <button class="px-3 py-1.5 rounded-lg bg-red-100 hover:bg-red-200 text-red-700 text-xs font-semibold">মুছুন</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white p-8 rounded-2xl text-center text-slate-500">কোনো প্যাকেজ কার্ড আপলোড করা হয়নি।</div>
        @endforelse
    </div>
</div>

<!-- Edit Package Modal -->
<div id="pkg-edit-modal" class="fixed inset-0 z-50 bg-black/60 hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between border-b pb-3 mb-4">
            <h3 class="font-bold text-[#064e2b]">প্যাকেজ কার্ড এডিট করুন</h3>
            <button type="button" onclick="closePkgEdit()" class="text-slate-400 hover:text-slate-700 text-xl">&times;</button>
        </div>
        <form id="pkg-edit-form" method="POST" enctype="multipart/form-data" class="space-y-3">
            @csrf @method('PUT')
            <div>
                <label class="block text-xs font-semibold mb-1">প্যাকেজের নাম *</label>
                <input type="text" id="ep-name" name="name" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold mb-1">কার্ড টাইপ *</label>
                    <select id="ep-type" name="card_type" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                        <option value="golden">Golden</option>
                        <option value="premium">Premium / VIP</option>
                        <option value="property">Property</option>
                        <option value="share">Share</option>
                        <option value="sme">SME</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1">প্রিফিক্স কোড *</label>
                    <input type="text" id="ep-prefix" name="prefix_code" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm font-mono">
                </div>
            </div>
            <div class="grid grid-cols-3 gap-3">
                <div>
                    <label class="block text-xs font-semibold mb-1">মূল্য (৳)</label>
                    <input type="number" id="ep-price" name="price" min="0" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1">মেয়াদ</label>
                    <input type="text" id="ep-validity" name="validity_text" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1">সর্ট অর্ডার</label>
                    <input type="number" id="ep-order" name="sort_order" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">বিবরণ</label>
                <textarea id="ep-desc" name="description" rows="2" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"></textarea>
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">নতুন কার্ডের ছবি (পরিবর্তন করতে চাইলে)</label>
                <input type="file" name="image" accept="image/*" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closePkgEdit()" class="px-4 py-2 rounded-xl bg-slate-100 text-sm font-semibold">বাতিল</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-[#064e2b] text-amber-300 text-sm font-bold">আপডেট করুন</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openPkgEdit(pkg, url) {
        document.getElementById('pkg-edit-form').action = url;
        document.getElementById('ep-name').value = pkg.name || '';
        document.getElementById('ep-type').value = pkg.card_type || 'golden';
        document.getElementById('ep-prefix').value = pkg.prefix_code || '2026205';
        document.getElementById('ep-price').value = pkg.price || 0;
        document.getElementById('ep-validity').value = pkg.validity_text || '12/30';
        document.getElementById('ep-order').value = pkg.sort_order || 0;
        document.getElementById('ep-desc').value = pkg.description || '';
        const m = document.getElementById('pkg-edit-modal');
        m.classList.remove('hidden'); m.classList.add('flex');
    }
    function closePkgEdit() {
        const m = document.getElementById('pkg-edit-modal');
        m.classList.add('hidden'); m.classList.remove('flex');
    }
</script>
@endsection
