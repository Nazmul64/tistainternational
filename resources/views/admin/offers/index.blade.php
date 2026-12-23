@extends('layouts.admin')

@section('page_title', 'স্পেশাল অফার ও মেম্বারশিপ সুবিধাসমূহ (ইমেজ ম্যানেজমেন্ট)')

@section('content')
<div class="grid lg:grid-cols-3 gap-6">
    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
        <h2 class="font-bold text-[#064e2b] mb-2">নতুন স্পেশাল অফার ইমেজ আপলোড করুন</h2>
        <p class="text-xs text-slate-500 mb-4">এখান থেকে আপলোড করা ইমেজগুলো হোমপেজের "স্পেশাল অফার ও মেম্বারশিপ সুবিধাসমূহ" সেকশনে শো করবে।</p>
        <form method="POST" action="{{ route('admin.offers.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium mb-1">অফারের নাম (ঐচ্ছিক)</label>
                <input type="text" name="title" placeholder="যেমন: গোল্ড কার্ড স্পেশাল অফার" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">অফার ইমেজ *</label>
                <input type="file" name="image" accept="image/*" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">সর্ট অর্ডার</label>
                <input type="number" name="sort_order" value="0" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <button type="submit" class="w-full py-2.5 rounded-xl bg-[#064e2b] hover:bg-[#0a5c2e] text-amber-300 font-bold text-sm transition">
                অফার ইমেজ সেভ করুন
            </button>
        </form>
    </div>

    <div class="lg:col-span-2 grid sm:grid-cols-2 gap-4 content-start">
        @forelse($offers as $offer)
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col">
                <div class="p-3 bg-slate-50">
                    <img src="{{ asset($offer->image) }}" alt="{{ $offer->title }}" class="w-full h-56 object-contain rounded-lg">
                </div>
                <div class="p-4 flex-1 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <h3 class="font-bold text-slate-900 text-sm">{{ $offer->title ?: 'Special Offer #' . $offer->id }}</h3>
                            <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $offer->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-600' }}">
                                {{ $offer->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </div>
                        <div class="text-xs text-slate-500 mt-1">অর্ডার: {{ $offer->sort_order }}</div>
                    </div>
                    <div class="flex items-center gap-2 mt-4 pt-3 border-t border-slate-100">
                        @php
                            $offerPayload = ['title' => $offer->title, 'sort_order' => $offer->sort_order];
                            $offerUpdateUrl = route('admin.offers.update', $offer);
                        @endphp
                        <button type="button"
                            onclick='openOfferEdit(@json($offerPayload), @json($offerUpdateUrl))'
                            class="px-3 py-1.5 rounded-lg bg-amber-100 hover:bg-amber-200 text-amber-900 text-xs font-semibold">
                            এডিট
                        </button>
                        <form method="POST" action="{{ route('admin.offers.toggle', $offer) }}" class="flex-1">
                            @csrf @method('PATCH')
                            <button class="w-full py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-xs font-semibold">{{ $offer->is_active ? 'বন্ধ করুন' : 'চালু করুন' }}</button>
                        </form>
                        <form method="POST" action="{{ route('admin.offers.destroy', $offer) }}" onsubmit="return confirm('অফার ইমেজ মুছে ফেলবেন?')">
                            @csrf @method('DELETE')
                            <button class="px-3 py-1.5 rounded-lg bg-red-100 hover:bg-red-200 text-red-700 text-xs font-semibold">মুছুন</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white p-8 rounded-2xl text-center text-slate-500">কোনো স্পেশাল অফার ইমেজ নেই।</div>
        @endforelse
    </div>
</div>

<!-- Edit Special Offer Modal -->
<div id="offer-edit-modal" class="fixed inset-0 z-50 bg-black/60 hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl">
        <div class="flex items-center justify-between border-b pb-3 mb-4">
            <h3 class="font-bold text-[#064e2b]">স্পেশাল অফার এডিট করুন</h3>
            <button type="button" onclick="closeOfferEdit()" class="text-slate-400 hover:text-slate-700 text-xl">&times;</button>
        </div>
        <form id="offer-edit-form" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="block text-sm font-medium mb-1">অফারের নাম</label>
                <input type="text" id="eo-title" name="title" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">নতুন ইমেজ (পরিবর্তন করতে চাইলে)</label>
                <input type="file" name="image" accept="image/*" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">সর্ট অর্ডার</label>
                <input type="number" id="eo-order" name="sort_order" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeOfferEdit()" class="px-4 py-2 rounded-xl bg-slate-100 text-sm font-semibold">বাতিল</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-[#064e2b] text-amber-300 text-sm font-bold">আপডেট করুন</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openOfferEdit(offer, url) {
        document.getElementById('offer-edit-form').action = url;
        document.getElementById('eo-title').value = offer.title || '';
        document.getElementById('eo-order').value = offer.sort_order || 0;
        const m = document.getElementById('offer-edit-modal');
        m.classList.remove('hidden'); m.classList.add('flex');
    }
    function closeOfferEdit() {
        const m = document.getElementById('offer-edit-modal');
        m.classList.add('hidden'); m.classList.remove('flex');
    }
</script>
@endsection
