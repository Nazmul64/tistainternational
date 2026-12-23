@extends('layouts.admin')

@section('page_title', 'কাস্টমার ও ইউজার তালিকা (ব্লক / আনব্লক)')

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-200 flex flex-wrap items-center justify-between gap-3">
        <h2 class="font-bold text-[#064e2b]">সকল কাস্টমার / ইউজার ({{ $users->total() }})</h2>
        <form method="GET" class="flex flex-wrap gap-2 text-sm">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="নাম / ফোন / ইমেইল / আইডি..." class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs">
            <select name="status" class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs">
                <option value="">সব স্ট্যাটাস</option>
                <option value="active" @selected(request('status') === 'active')>Active</option>
                <option value="blocked" @selected(request('status') === 'blocked')>Blocked</option>
            </select>
            <button class="px-3 py-1.5 rounded-lg bg-[#064e2b] text-white text-xs font-semibold">সার্চ</button>
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-xs text-slate-600 uppercase">
                <tr>
                    <th class="px-4 py-3">ইউজার</th>
                    <th class="px-4 py-3">ইমেইল ও ফোন</th>
                    <th class="px-4 py-3">কার্ড ও মূল্য</th>
                    <th class="px-4 py-3">অর্ডার</th>
                    <th class="px-4 py-3">স্ট্যাটাস</th>
                    <th class="px-4 py-3">অ্যাকশন</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($users as $u)
                    <tr>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                @if($u->profile_picture)
                                    <img src="{{ asset($u->profile_picture) }}" alt="{{ $u->name }}" class="w-10 h-10 rounded-full object-cover border">
                                @else
                                    <div class="w-10 h-10 rounded-full bg-emerald-100 text-[#064e2b] font-bold flex items-center justify-center">
                                        {{ strtoupper(substr($u->name, 0, 1)) }}
                                    </div>
                                @endif
                                <div>
                                    <div class="font-bold text-slate-900">{{ $u->name }}</div>
                                    <div class="text-xs text-slate-500">ID: {{ $u->customer_uid ?: 'N/A' }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-xs">
                            <div>{{ $u->email ?: 'ইমেইল নেই' }}</div>
                            <div class="font-mono font-semibold text-slate-700">{{ $u->phone ?: 'ফোন নেই' }}</div>
                        </td>
                        <td class="px-4 py-3 text-xs">
                            @if($u->card)
                                <div class="font-mono font-bold text-[#064e2b]">{{ $u->card->card_number }}</div>
                                <div class="text-amber-700 font-semibold uppercase">{{ $u->card->card_type }} — ৳{{ number_format($u->card->price, 0) }}</div>
                            @else
                                <span class="text-slate-400">কার্ড নেই</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 font-bold">{{ $u->orders_count }} টি</td>
                        <td class="px-4 py-3">
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $u->status === 'active' ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800' }}">
                                {{ $u->status === 'active' ? 'Active' : 'Blocked' }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <form method="POST" action="{{ route('admin.users.toggle-block', $u) }}">
                                @csrf @method('PATCH')
                                @if($u->status === 'active')
                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-red-600 hover:bg-red-700 text-white text-xs font-semibold">ব্লক করুন</button>
                                @else
                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-semibold">আনব্লক করুন</button>
                                @endif
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-8 text-center text-slate-500">কোনো ইউজার পাওয়া যায়নি।</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4 border-t border-slate-100">
        {{ $users->links() }}
    </div>
</div>
@endsection
