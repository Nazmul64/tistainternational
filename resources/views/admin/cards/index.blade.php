@extends('layouts.admin')

@section('page_title', 'অটোমেটিক কার্ড নাম্বার জেনারেটর (এডিট ও ম্যানেজমেন্ট)')

@section('content')
<!-- Card Type Prices Configuration -->
<div class="bg-white p-6 rounded-2xl border-2 border-amber-300/70 shadow-sm">
    <h2 class="font-bold text-[#064e2b] mb-1">কার্ড টাইপ অনুযায়ী প্রাইস সেট করুন (৳)</h2>
    <p class="text-xs text-slate-500 mb-4">এখানে সেট করা প্রাইস অনুযায়ী নতুন কার্ড জেনারেট হবে এবং কাস্টমারের ড্যাশবোর্ডে তাদের কার্ডের মূল্য (উইথড্রযোগ্য নয়) শো করবে।</p>
    <form method="POST" action="{{ route('admin.cards.prices.save') }}" class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3 items-end">
        @csrf
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Golden Card (৳)</label>
            <input type="number" name="card_price_golden" value="{{ $cardPrices['golden'] ?? 5000 }}" min="0" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm font-bold">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Premium Card (৳)</label>
            <input type="number" name="card_price_premium" value="{{ $cardPrices['premium'] ?? 2000 }}" min="0" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm font-bold">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Property Card (৳)</label>
            <input type="number" name="card_price_property" value="{{ $cardPrices['property'] ?? 10000 }}" min="0" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm font-bold">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Share Card (৳)</label>
            <input type="number" name="card_price_share" value="{{ $cardPrices['share'] ?? 5000 }}" min="0" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm font-bold">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">SME Card (৳)</label>
            <input type="number" name="card_price_sme" value="{{ $cardPrices['sme'] ?? 3000 }}" min="0" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm font-bold">
        </div>
        <div>
            <button type="submit" class="w-full py-2.5 rounded-xl bg-[#064e2b] hover:bg-[#0a5c2e] text-white font-bold text-sm">প্রাইস সেভ করুন</button>
        </div>
    </form>
</div>

<div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
    <h2 class="font-bold text-[#064e2b] mb-4">নতুন কার্ড নাম্বার অটো জেনারেট করুন</h2>
    <form method="POST" action="{{ route('admin.cards.generate') }}" class="grid md:grid-cols-5 gap-4 items-end">
        @csrf
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">প্যাকেজ সিলেক্ট (ঐচ্ছিক)</label>
            <select name="package_id" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                <option value="">-- শুধু কার্ড টাইপ অনুযায়ী --</option>
                @foreach($packages as $pkg)
                    <option value="{{ $pkg->id }}">{{ $pkg->name }} ({{ $pkg->prefix_code }})</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">কার্ড টাইপ *</label>
            <select name="card_type" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                <option value="golden">Golden Card</option>
                <option value="premium">Premium / VIP Card</option>
                <option value="property">Property Card</option>
                <option value="share">Share Card</option>
                <option value="sme">SME Card</option>
            </select>
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">কতগুলো কার্ড? (১-১০০) *</label>
            <input type="number" name="quantity" value="5" min="1" max="100" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">মেয়াদ (Valid Until)</label>
            <input type="text" name="valid_until" value="12/30" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div>
            <button type="submit" class="w-full py-2.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-sm">কার্ড জেনারেট করুন</button>
        </div>
    </form>
</div>

<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-200 flex flex-wrap items-center justify-between gap-3">
        <h2 class="font-bold text-[#064e2b]">জেনারেটেড কার্ডের তালিকা</h2>
        <form method="GET" class="flex gap-2 text-sm">
            <select name="status" class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs">
                <option value="">সব স্ট্যাটাস</option>
                <option value="available" @selected(request('status') === 'available')>Available</option>
                <option value="used" @selected(request('status') === 'used')>Used</option>
                <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
            </select>
            <button class="px-3 py-1.5 rounded-lg bg-[#064e2b] text-amber-300 text-xs font-semibold">ফিল্টার</button>
        </form>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-xs text-slate-600 uppercase">
                <tr>
                    <th class="px-4 py-3">কার্ড নাম্বার</th>
                    <th class="px-4 py-3">টাইপ / প্যাকেজ</th>
                    <th class="px-4 py-3">মেয়াদ</th>
                    <th class="px-4 py-3">স্ট্যাটাস</th>
                    <th class="px-4 py-3">ব্যবহারকারী কাস্টমার</th>
                    <th class="px-4 py-3">অ্যাকশন</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($cards as $card)
                    <tr>
                        <td class="px-4 py-3 font-mono font-bold text-slate-900">{{ $card->card_number }}</td>
                        <td class="px-4 py-3">
                            <span class="uppercase font-semibold text-xs text-amber-700">{{ $card->card_type }}</span>
                            <span class="text-xs font-bold text-[#064e2b] ml-1">(৳{{ number_format($card->price, 0) }})</span>
                            @if($card->package)
                                <div class="text-xs text-slate-500">{{ $card->package->name }}</div>
                            @endif
                        </td>
                        <td class="px-4 py-3">{{ $card->valid_until }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold
                                @if($card->status === 'available') bg-emerald-100 text-emerald-800
                                @elseif($card->status === 'used') bg-blue-100 text-blue-800
                                @else bg-slate-200 text-slate-600 @endif">
                                {{ $card->status }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            @if($card->user)
                                <div class="font-medium">{{ $card->user->name }}</div>
                                <div class="text-xs text-slate-500">{{ $card->user->phone }} ({{ $card->user->customer_uid }})</div>
                            @else
                                <span class="text-xs text-slate-400">ব্যবহৃত হয়নি</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 flex flex-wrap gap-1.5">
                            @php($cardUpdateUrl = route('admin.cards.update', $card))
                            <button type="button"
                                onclick='openCardEdit(@json($card), @json($cardUpdateUrl))'
                                class="px-2.5 py-1 rounded bg-amber-100 hover:bg-amber-200 text-amber-900 text-xs font-semibold">
                                এডিট
                            </button>
                            @if($card->status !== 'used')
                                <form method="POST" action="{{ route('admin.cards.toggle', $card) }}">
                                    @csrf @method('PATCH')
                                    <button class="px-2.5 py-1 rounded bg-slate-100 hover:bg-slate-200 text-xs font-semibold">টগল</button>
                                </form>
                                <form method="POST" action="{{ route('admin.cards.destroy', $card) }}" onsubmit="return confirm('কার্ড মুছবেন?')">
                                    @csrf @method('DELETE')
                                    <button class="px-2.5 py-1 rounded bg-red-100 hover:bg-red-200 text-red-700 text-xs font-semibold">মুছুন</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-8 text-center text-slate-500">কোনো কার্ড নেই।</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4 border-t border-slate-100">
        {{ $cards->links() }}
    </div>
</div>

<!-- Edit Card Modal -->
<div id="card-edit-modal" class="fixed inset-0 z-50 bg-black/60 hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl">
        <div class="flex items-center justify-between border-b pb-3 mb-4">
            <h3 class="font-bold text-[#064e2b]">কার্ড তথ্য এডিট করুন</h3>
            <button type="button" onclick="closeCardEdit()" class="text-slate-400 hover:text-slate-700 text-xl">&times;</button>
        </div>
        <form id="card-edit-form" method="POST" class="space-y-3">
            @csrf @method('PUT')
            <div>
                <label class="block text-xs font-semibold mb-1">কার্ড নাম্বার *</label>
                <input type="text" id="ec-number" name="card_number" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm font-mono">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">প্যাকেজ</label>
                <select id="ec-pkg" name="package_id" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    <option value="">-- কোনোটি নয় --</option>
                    @foreach($packages as $pkg)
                        <option value="{{ $pkg->id }}">{{ $pkg->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold mb-1">কার্ড টাইপ *</label>
                    <select id="ec-type" name="card_type" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                        <option value="golden">Golden</option>
                        <option value="premium">Premium / VIP</option>
                        <option value="property">Property</option>
                        <option value="share">Share</option>
                        <option value="sme">SME</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1">মেয়াদ *</label>
                    <input type="text" id="ec-valid" name="valid_until" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">স্ট্যাটাস *</label>
                <select id="ec-status" name="status" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    <option value="available">Available</option>
                    <option value="inactive">Inactive</option>
                    <option value="used">Used</option>
                </select>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeCardEdit()" class="px-4 py-2 rounded-xl bg-slate-100 text-sm font-semibold">বাতিল</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-[#064e2b] text-amber-300 text-sm font-bold">আপডেট করুন</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openCardEdit(card, url) {
        document.getElementById('card-edit-form').action = url;
        document.getElementById('ec-number').value = card.card_number || '';
        document.getElementById('ec-pkg').value = card.package_id || '';
        document.getElementById('ec-type').value = card.card_type || 'golden';
        document.getElementById('ec-valid').value = card.valid_until || '12/30';
        document.getElementById('ec-status').value = card.status || 'available';
        const m = document.getElementById('card-edit-modal');
        m.classList.remove('hidden'); m.classList.add('flex');
    }
    function closeCardEdit() {
        const m = document.getElementById('card-edit-modal');
        m.classList.add('hidden'); m.classList.remove('flex');
    }
</script>
@endsection
