@extends('layouts.admin')

@section('page_title', 'এজেন্ট পয়েন্ট তৈরি, এডিট ও ম্যানেজমেন্ট')

@section('content')
<div class="grid lg:grid-cols-3 gap-6">
    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
        <h2 class="font-bold text-[#064e2b] mb-1">নতুন এজেন্ট পয়েন্ট তৈরি করুন</h2>
        <p class="text-xs text-slate-500 mb-4">এজেন্টের নাম, লোকেশন, ইমেইল ও পাসওয়ার্ড দিয়ে সাবমিট করলে এজেন্টের ড্যাশবোর্ড লগইন তৈরি হয়ে যাবে।</p>
        <form method="POST" action="{{ route('admin.agents.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium mb-1">এজেন্ট / পয়েন্টের নাম *</label>
                <input type="text" name="name" value="{{ old('name') }}" required placeholder="যেমন: ধানমন্ডি এজেন্ট পয়েন্ট" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">লোকেশন / ঠিকানা *</label>
                <input type="text" name="location" value="{{ old('location') }}" required placeholder="যেমন: রোড ২৭, ধানমন্ডি, ঢাকা" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">ফোন নাম্বার</label>
                <input type="text" name="phone" value="{{ old('phone') }}" placeholder="017XXXXXXXX" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">এজেন্ট লগইন ইমেইল *</label>
                <input type="email" name="email" value="{{ old('email') }}" required placeholder="agent@tistainternational.com" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">এজেন্ট লগইন পাসওয়ার্ড *</label>
                <input type="password" name="password" required placeholder="কমপক্ষে ৬ অক্ষর" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <button type="submit" class="w-full py-2.5 rounded-xl bg-[#064e2b] hover:bg-[#0a5c2e] text-amber-300 font-bold text-sm">এজেন্ট পয়েন্ট তৈরি করুন</button>
        </form>
    </div>

    <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200 font-bold text-[#064e2b]">সকল এজেন্ট পয়েন্ট ({{ $agentPoints->count() }})</div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-xs text-slate-600 uppercase">
                    <tr>
                        <th class="px-4 py-3">এজেন্ট পয়েন্ট</th>
                        <th class="px-4 py-3">লগইন ইমেইল</th>
                        <th class="px-4 py-3">অর্ডার / ডিসপ্যাচ</th>
                        <th class="px-4 py-3">স্ট্যাটাস</th>
                        <th class="px-4 py-3">অ্যাকশন</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($agentPoints as $point)
                        <tr>
                            <td class="px-4 py-3">
                                <div class="font-bold text-slate-900">{{ $point->name }}</div>
                                <div class="text-xs text-slate-500">{{ $point->location }} {{ $point->phone ? ' | ' . $point->phone : '' }}</div>
                            </td>
                            <td class="px-4 py-3 font-mono text-xs">{{ $point->user?->email }}</td>
                            <td class="px-4 py-3 text-xs">{{ $point->orders_count }} অর্ডার / {{ $point->dispatches_count }} স্টক</td>
                            <td class="px-4 py-3">
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $point->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-600' }}">
                                    {{ $point->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 flex flex-wrap gap-1.5">
                                @php
                                    $agentPayload = [
                                        'name' => $point->name,
                                        'location' => $point->location,
                                        'phone' => $point->phone,
                                        'email' => $point->user?->email ?? $point->email,
                                    ];
                                    $agentUpdateUrl = route('admin.agents.update', $point);
                                @endphp
                                <button type="button"
                                    onclick='openAgentEdit(@json($agentPayload), @json($agentUpdateUrl))'
                                    class="px-2.5 py-1 rounded bg-amber-100 hover:bg-amber-200 text-amber-900 text-xs font-semibold">
                                    এডিট
                                </button>
                                <form method="POST" action="{{ route('admin.agents.toggle', $point) }}">
                                    @csrf @method('PATCH')
                                    <button class="px-2.5 py-1 rounded bg-slate-100 hover:bg-slate-200 text-xs font-semibold">টগল</button>
                                </form>
                                <form method="POST" action="{{ route('admin.agents.destroy', $point) }}" onsubmit="return confirm('এজেন্ট পয়েন্ট মুছবেন?')">
                                    @csrf @method('DELETE')
                                    <button class="px-2.5 py-1 rounded bg-red-100 hover:bg-red-200 text-red-700 text-xs font-semibold">মুছুন</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">কোনো এজেন্ট পয়েন্ট তৈরি করা হয়নি।</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Edit Agent Point Modal -->
<div id="agent-edit-modal" class="fixed inset-0 z-50 bg-black/60 hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl">
        <div class="flex items-center justify-between border-b pb-3 mb-4">
            <h3 class="font-bold text-[#064e2b]">এজেন্ট পয়েন্ট এডিট করুন</h3>
            <button type="button" onclick="closeAgentEdit()" class="text-slate-400 hover:text-slate-700 text-xl">&times;</button>
        </div>
        <form id="agent-edit-form" method="POST" class="space-y-3">
            @csrf @method('PUT')
            <div>
                <label class="block text-xs font-semibold mb-1">এজেন্ট / পয়েন্টের নাম *</label>
                <input type="text" id="ea-name" name="name" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">লোকেশন / ঠিকানা *</label>
                <input type="text" id="ea-location" name="location" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">ফোন নাম্বার</label>
                <input type="text" id="ea-phone" name="phone" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">লগইন ইমেইল *</label>
                <input type="email" id="ea-email" name="email" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">নতুন পাসওয়ার্ড (পরিবর্তন করতে চাইলে)</label>
                <input type="password" name="password" placeholder="ফাঁকা রাখলে আগের পাসওয়ার্ড থাকবে" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeAgentEdit()" class="px-4 py-2 rounded-xl bg-slate-100 text-sm font-semibold">বাতিল</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-[#064e2b] text-amber-300 text-sm font-bold">আপডেট করুন</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openAgentEdit(agent, url) {
        document.getElementById('agent-edit-form').action = url;
        document.getElementById('ea-name').value = agent.name || '';
        document.getElementById('ea-location').value = agent.location || '';
        document.getElementById('ea-phone').value = agent.phone || '';
        document.getElementById('ea-email').value = agent.email || '';
        const m = document.getElementById('agent-edit-modal');
        m.classList.remove('hidden'); m.classList.add('flex');
    }
    function closeAgentEdit() {
        const m = document.getElementById('agent-edit-modal');
        m.classList.add('hidden'); m.classList.remove('flex');
    }
</script>
@endsection
