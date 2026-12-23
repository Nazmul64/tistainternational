@extends('layouts.admin')

@section('page_title', 'হোমপেজ অটো স্লাইডার ম্যানেজমেন্ট (শুধু ইমেজ)')

@section('content')
<div class="grid lg:grid-cols-3 gap-6">
    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
        <h2 class="font-bold text-[#064e2b] mb-2">নতুন স্লাইডার ইমেজ আপলোড করুন</h2>
        <p class="text-xs text-slate-500 mb-4">স্লাইডারে কোনো লেখা শো করবে না, শুধুমাত্র আপনার আপলোড করা ইমেজটি অটো স্লাইড হবে।</p>
        <form method="POST" action="{{ route('admin.sliders.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium mb-1">স্লাইডার ছবি *</label>
                <input type="file" name="image" accept="image/*" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">সর্ট অর্ডার (ঐচ্ছিক)</label>
                <input type="number" name="sort_order" value="0" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <button type="submit" class="w-full py-2.5 rounded-xl bg-[#064e2b] hover:bg-[#0a5c2e] text-amber-300 font-bold text-sm transition">
                স্লাইডার ইমেজ সেভ করুন
            </button>
        </form>
    </div>

    <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200 font-bold text-[#064e2b]">সকল স্লাইডার ইমেজ ({{ $sliders->count() }})</div>
        <div class="divide-y divide-slate-100">
            @forelse($sliders as $slider)
                <div class="p-4 flex items-center justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <img src="{{ asset($slider->image) }}" class="w-36 h-20 rounded-xl object-cover border">
                        <div>
                            <div class="text-xs text-slate-500">অর্ডার: {{ $slider->sort_order }}</div>
                            <span class="inline-block mt-1 px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $slider->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-600' }}">
                                {{ $slider->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="button"
                            onclick="openSliderEdit({{ $slider->id }}, {{ $slider->sort_order }}, '{{ route('admin.sliders.update', $slider) }}')"
                            class="px-3 py-1.5 rounded-lg bg-amber-100 hover:bg-amber-200 text-amber-900 text-xs font-semibold">
                            এডিট
                        </button>
                        <form method="POST" action="{{ route('admin.sliders.toggle', $slider) }}">
                            @csrf @method('PATCH')
                            <button class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-xs font-semibold">{{ $slider->is_active ? 'বন্ধ করুন' : 'চালু করুন' }}</button>
                        </form>
                        <form method="POST" action="{{ route('admin.sliders.destroy', $slider) }}" onsubmit="return confirm('মুছে ফেলবেন?')">
                            @csrf @method('DELETE')
                            <button class="px-3 py-1.5 rounded-lg bg-red-100 hover:bg-red-200 text-red-700 text-xs font-semibold">মুছুন</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="p-6 text-center text-slate-500 text-sm">কোনো স্লাইডার নেই।</div>
            @endforelse
        </div>
    </div>
</div>

<!-- Edit Slider Modal -->
<div id="slider-edit-modal" class="fixed inset-0 z-50 bg-black/60 hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl">
        <div class="flex items-center justify-between border-b pb-3 mb-4">
            <h3 class="font-bold text-[#064e2b]">স্লাইডার এডিট করুন</h3>
            <button type="button" onclick="closeSliderEdit()" class="text-slate-400 hover:text-slate-700 text-xl">&times;</button>
        </div>
        <form id="slider-edit-form" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="block text-sm font-medium mb-1">নতুন স্লাইডার ছবি (পরিবর্তন করতে চাইলে)</label>
                <input type="file" name="image" accept="image/*" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">সর্ট অর্ডার</label>
                <input type="number" id="edit-slider-order" name="sort_order" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeSliderEdit()" class="px-4 py-2 rounded-xl bg-slate-100 text-sm font-semibold">বাতিল</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-[#064e2b] text-amber-300 text-sm font-bold">আপডেট করুন</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openSliderEdit(id, order, url) {
        document.getElementById('slider-edit-form').action = url;
        document.getElementById('edit-slider-order').value = order;
        const m = document.getElementById('slider-edit-modal');
        m.classList.remove('hidden'); m.classList.add('flex');
    }
    function closeSliderEdit() {
        const m = document.getElementById('slider-edit-modal');
        m.classList.add('hidden'); m.classList.remove('flex');
    }
</script>
@endsection
